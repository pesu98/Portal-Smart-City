import * as THREE from 'three';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { logoFrame } from './timeline.js';

// Trace the supplied PNG at runtime. The source image stays untouched, including its lettering.
function logoContours(image) {
 const canvas=document.createElement('canvas');canvas.width=image.width;canvas.height=image.height;
 const ctx=canvas.getContext('2d',{willReadFrequently:true});ctx.drawImage(image,0,0);
 const {data}=ctx.getImageData(0,0,canvas.width,canvas.height),columns=[];
 for(let x=0;x<canvas.width;x++) {
  let top=-1,bottom=-1,red=-1,blue=-1;
  for(let y=0;y<canvas.height;y++) {
   const i=(y*canvas.width+x)*4,[r,g,b,a]=data.subarray(i,i+4);
   if(a<48)continue;
   if(top<0)top=y;bottom=y;
   if(r>b*1.5&&r>g*1.5&&r>70)red=y;
   if(b>r*1.5&&b>g*1.3&&b>55&&blue<0)blue=y;
  }
  if(top>=0)columns.push({x,top,bottom,seam:red>=0&&blue>red?(red+blue)/2:null});
 }
 const coloured=columns.filter(c=>c.seam!==null);
 if(coloured.length<20)throw new Error('The logo needs distinct red and blue regions.');
 columns.forEach(c=>{
  if(c.seam===null)c.seam=coloured.reduce((best,v)=>Math.abs(v.x-c.x)<Math.abs(best.x-c.x)?v:best).seam;
 });
 const scale=75;
 const point=(c,key)=>new THREE.Vector2((c.x-canvas.width/2)/scale,(canvas.height/2-c[key])/scale);
 const shape=keys=>new THREE.Shape([
  ...columns.map(c=>point(c,keys[0])),
  ...[...columns].reverse().map(c=>point(c,keys[1])),
 ]);
 const uvGenerator={
  generateTopUV(geometry,vertices,a,b,c){return [a,b,c].map(i=>new THREE.Vector2((vertices[i*3]*scale+canvas.width/2)/canvas.width,(vertices[i*3+1]*scale+canvas.height/2)/canvas.height));},
  generateSideWallUV(){return [new THREE.Vector2(0,0),new THREE.Vector2(1,0),new THREE.Vector2(1,1),new THREE.Vector2(0,1)];},
 };
 return {red:shape(['top','seam']),blue:shape(['seam','bottom']),uvGenerator};
}

export async function startGovernanceLogo(dialog,finish) {
 if(!dialog.open||!dialog.isConnected)return;
 const stage=dialog.querySelector('[data-governance-logo-stage]');
 const hero=dialog.closest('[data-governance-entrance]');
 let renderer,environment,texture,frame=0,observer,stopped=false,elapsed=0,previous=0;
 const geometries=new Set(),materials=new Set();
 function stop() {
  if(stopped)return;stopped=true;cancelAnimationFrame(frame);observer?.disconnect();
  dialog.removeEventListener('close',stop);
  if(renderer){renderer.domElement.removeEventListener('webglcontextlost',lost);renderer.dispose();renderer.forceContextLoss();renderer.domElement.remove();}
  geometries.forEach(g=>g.dispose());materials.forEach(m=>m.dispose());texture?.dispose();environment?.dispose();
 }
 function lost(event){event.preventDefault();stop();finish('fallback');}
 dialog.addEventListener('close',stop,{once:true});
 try {
  texture=await new THREE.TextureLoader().loadAsync(dialog.dataset.logo);
  if(stopped||!dialog.open||!dialog.isConnected){texture.dispose();stop();return;}
  texture.colorSpace=THREE.SRGBColorSpace;
  const contours=logoContours(texture.image);
  renderer=new THREE.WebGLRenderer({alpha:true,antialias:true,powerPreference:'low-power'});
  renderer.setPixelRatio(Math.min(devicePixelRatio||1,innerWidth<600?1.25:1.5));renderer.setClearColor(0,0);
  renderer.toneMapping=THREE.ACESFilmicToneMapping;renderer.toneMappingExposure=.9;
  renderer.domElement.setAttribute('aria-hidden','true');renderer.domElement.addEventListener('webglcontextlost',lost);stage.append(renderer.domElement);
  texture.anisotropy=Math.min(4,renderer.capabilities.getMaxAnisotropy());
  const scene=new THREE.Scene(),room=new RoomEnvironment(),pmrem=new THREE.PMREMGenerator(renderer);
  environment=pmrem.fromScene(room,.04);scene.environment=environment.texture;room.dispose();pmrem.dispose();
  scene.add(new THREE.HemisphereLight('#e4f7ff','#334366',1.2));
  const key=new THREE.DirectionalLight('#ffffff',1.8);key.position.set(-3,5,6);scene.add(key);
  const rim=new THREE.DirectionalLight('#b6eaff',2);rim.position.set(5,1,-2);scene.add(rim);
  const camera=new THREE.OrthographicCamera(-7,7,4.7,-4.7,.1,60);camera.position.set(0,0,12);
  const face=new THREE.MeshPhysicalMaterial({map:texture,roughness:.12,metalness:.12,clearcoat:1,clearcoatRoughness:.06,transparent:true,alphaTest:.1,side:THREE.DoubleSide});materials.add(face);
  const sheen={value:-.5};
  face.onBeforeCompile=shader=>{
   shader.uniforms.uLogoSheen=sheen;
   shader.fragmentShader='uniform float uLogoSheen;\n'+shader.fragmentShader;
   shader.fragmentShader=shader.fragmentShader.replace('#include <emissivemap_fragment>',`#include <emissivemap_fragment>
    float glassBeam = pow(max(0.0, 1.0 - abs(vMapUv.x + vMapUv.y * .35 - uLogoSheen) * 8.0), 3.0);
    totalEmissiveRadiance += vec3(.22, .28, .35) * glassBeam;
   `);
  };
  const pieces=[];
  for(const [name,color] of [['red','#b9152e'],['blue','#243997']]) {
   const edge=new THREE.MeshPhysicalMaterial({color,roughness:.12,metalness:.3,clearcoat:1,clearcoatRoughness:.025,ior:1.45});materials.add(edge);
   const geometry=new THREE.ExtrudeGeometry(contours[name],{depth:.2,bevelEnabled:true,bevelThickness:.035,bevelSize:.018,bevelSegments:3,steps:1,UVGenerator:contours.uvGenerator});geometries.add(geometry);
   const group=new THREE.Group();group.add(new THREE.Mesh(geometry,[face,edge]));scene.add(group);pieces.push(group);
   // A clear, slightly enlarged beveled rim gives the badge a polished glass edge.
   const shellMat=new THREE.MeshPhysicalMaterial({color:'#d5efff',transparent:true,opacity:.2,roughness:.08,metalness:.15,clearcoat:1,depthWrite:false,side:THREE.BackSide});materials.add(shellMat);
   const shell=new THREE.Mesh(geometry,shellMat);shell.scale.set(1.018,1.018,1.12);shell.position.z=-.035;group.add(shell);
  }
  let travel=10;
  function resize(){const width=stage.clientWidth,height=stage.clientHeight;if(!width||!height)return;const aspect=width/height,halfHeight=Math.max(4.7,2.15/aspect);camera.top=halfHeight;camera.bottom=-halfHeight;camera.right=halfHeight*aspect;camera.left=-camera.right;camera.updateProjectionMatrix();travel=camera.right+3.5;renderer.setSize(width,height,false);}
  observer=new ResizeObserver(resize);observer.observe(stage);resize();
  function tick(now){
   if(stopped)return;
   if(!dialog.isConnected||!dialog.open){stop();return;}
   if(document.hidden){previous=0;frame=requestAnimationFrame(tick);return;}
   if(previous)elapsed+=Math.min(100,now-previous);previous=now;
   const state=logoFrame(elapsed);
   pieces.forEach((piece,i)=>{
    const direction=i===0?-1:1;
    piece.position.set(direction*travel*state.split,.65-direction*.65*state.split,.1*state.reveal);
    piece.rotation.set(.1*(1-state.reveal),-.32*(1-state.reveal)+.1+direction*.38*state.split,-direction*.055*state.split);
    piece.scale.setScalar(.84+.16*state.reveal);
   });
   key.position.x=-3+state.reveal*5;
   sheen.value=(elapsed-700)/1300*1.8-.4;
   stage.style.opacity=state.reveal;
   dialog.querySelector('.governance-intro-backdrop').style.opacity=1-state.exit;
   dialog.querySelector('.governance-intro-copy').style.opacity=1-Math.min(1,state.split*3);
   dialog.dataset.phase=state.split>0?'opening':'assembled';
   hero.dataset.governanceEntrance=state.split>0?'opening':'intro';
   renderer.render(scene,camera);
   if(state.done){stop();finish('complete');return;}
   frame=requestAnimationFrame(tick);
  }
  frame=requestAnimationFrame(tick);
 } catch {stop();finish('fallback');}
}
