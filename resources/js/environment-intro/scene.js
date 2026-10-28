import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';

export const ENVIRONMENT_INTRO = { revealMs:600, exitStartMs:4600, durationMs:5000, windStrength:.045 };
const ease = value => { const t=THREE.MathUtils.clamp(value,0,1); return t*t*(3-2*t); };

/** Small local 3D scene; no model, image or font downloads. */
export function startEnvironmentIntro(dialog, { signal, onComplete }) {
 if(signal.aborted || !dialog.open || !dialog.isConnected)return;
 const stage=dialog.querySelector('[data-environment-stage]');
 const copy=dialog.querySelector('.environment-intro-copy');
 const scene=new THREE.Scene();
 const geometries=new Set(), materials=new Set(), textures=new Set();
 let renderer, observer, frame=0, stopped=false, previous=0, elapsed=0;
 const material=(color,extra={})=>{const m=new THREE.MeshStandardMaterial({color,roughness:.65,...extra});materials.add(m);return m;};
 const mesh=(geometry,mat,parent,x=0,y=0,z=0)=>{
  geometries.add(geometry);const object=new THREE.Mesh(geometry,mat);object.position.set(x,y,z);
  object.castShadow=true;object.receiveShadow=true;parent.add(object);return object;
 };
 const box=(w,h,d,mat,parent,x,y,z)=>mesh(new RoundedBoxGeometry(w,h,d,2,.055),mat,parent,x,y,z);
 const wood=material('#785333'), branchMat=material('#8d6844');
 const leaves=['#34865b','#4c9967','#62aa71','#287651'].map(color=>material(color));
 const turf=material('#8eac8a'), edgeMat=material('#d6dfd6');
 const rim=material('#174d47',{roughness:.4}), wheelMat=material('#263c3e');
 const assembly=new THREE.Group();scene.add(assembly);
 // A restrained planted island anchors the trees and recycling station.
 const base=mesh(new THREE.CylinderGeometry(4.15,4.25,.16,64),edgeMat,assembly,0,-.12,0);base.scale.z=.57;
 const grass=mesh(new THREE.CylinderGeometry(4.1,4.1,.06,64),turf,assembly,0,-.015,0);grass.scale.z=.57;
 const trees=[];
 function tree(x,z,height,index){
  const root=new THREE.Group();root.position.set(x,0,z);assembly.add(root);
  const bending=new THREE.Group();root.add(bending);
  mesh(new THREE.CylinderGeometry(.075,.15,height*.71,10),wood,bending,0,height*.355,0);
  // Multiple leafy clusters give the crown real depth, with individual branch movement.
  const crown=new THREE.Group();crown.position.y=height*.64;bending.add(crown);
  const clusters=[[-.43,.06,0,.57],[.4,.14,.05,.6],[0,.49,-.05,.68],[.03,-.02,.32,.55],[-.1,.28,-.35,.53]];
  clusters.forEach(([cx,cy,cz,radius],i)=>{
   const twig=mesh(new THREE.CylinderGeometry(.035,.065,.7,7),branchMat,bending,cx*.5,height*.59,cz*.5);twig.rotation.z=-cx*.9;
   const foliage=mesh(new THREE.SphereGeometry(radius*(height/3.2),16,12),leaves[(index+i)%leaves.length],crown,cx,cy,cz);
   foliage.scale.set(1,1.06,.92);
  });
  trees.push({bending,crown,phase:index*1.4});
 }
 tree(-2.85,.0,3.2,0);tree(-1.55,-1.12,3.8,1);tree(1.5,-1.18,3.65,2);tree(2.9,.05,3.15,3);
 function labelTexture(word){
  const canvas=document.createElement('canvas');canvas.width=256;canvas.height=320;
  const ctx=canvas.getContext('2d');ctx.fillStyle='#ffffff';
  // Three chasing arrows, drawn as geometry rather than a platform-dependent glyph.
  ctx.save();ctx.translate(128,93);
  for(let i=0;i<3;i++){
   ctx.save();ctx.rotate(i*Math.PI*2/3);
   ctx.beginPath();ctx.moveTo(-48,-40);ctx.lineTo(5,-40);ctx.lineTo(5,-57);ctx.lineTo(40,-28);ctx.lineTo(5,1);ctx.lineTo(5,-16);ctx.lineTo(-35,-16);ctx.closePath();ctx.fill();ctx.restore();
  }
  ctx.restore();ctx.textAlign='center';ctx.font='bold 68px Arial';ctx.fillText('3R',128,230);ctx.font='bold 24px Arial';ctx.fillText(word,128,278);
  const texture=new THREE.CanvasTexture(canvas);texture.colorSpace=THREE.SRGBColorSpace;textures.add(texture);return texture;
 }
 const binColours=['#1975a4','#15947c','#397d60'];
 ['REDUCE','REUSE','RECYCLE'].forEach((word,i)=>{
  const bin=new THREE.Group();bin.position.set((i-1)*.94,0,i===1?.85:.66);assembly.add(bin);
  const plastic=material(binColours[i],{roughness:.32,metalness:.12});
  box(.79,1.25,.78,plastic,bin,0,.7,0);
  box(.86,.14,.86,rim,bin,0,1.38,0);
  box(.71,.1,.7,plastic,bin,0,1.46,-.015);
  box(.46,.10,.022,wheelMat,bin,0,1.24,.402);
  box(.44,.05,.1,rim,bin,0,1.4,-.49);
  [-.31,.31].forEach(x=>{
   const wheel=mesh(new THREE.CylinderGeometry(.11,.11,.09,12),wheelMat,bin,x,.12,-.28);wheel.rotation.z=Math.PI/2;
  });
  const label=new THREE.MeshBasicMaterial({map:labelTexture(word),transparent:true,depthWrite:false});materials.add(label);
  const face=mesh(new THREE.PlaneGeometry(.5,.66),label,bin,0,.74,.396);face.castShadow=false;
 });
 const camera=new THREE.PerspectiveCamera(34,1,.1,50);
 camera.position.set(2.7,3.25,11.8);camera.lookAt(0,1.5,0);
 scene.add(new THREE.HemisphereLight('#f2fbff','#7b8e75',2.5));
 const sun=new THREE.DirectionalLight('#fff4de',3.2);sun.position.set(-3,7,5);sun.castShadow=true;
 sun.shadow.mapSize.set(512,512);Object.assign(sun.shadow.camera,{left:-6,right:6,top:6,bottom:-4,near:.5,far:22});sun.shadow.normalBias=.035;scene.add(sun);
 const fill=new THREE.DirectionalLight('#b6dfec',1.2);fill.position.set(5,3,-4);scene.add(fill);
 function stop(){
  if(stopped)return;stopped=true;cancelAnimationFrame(frame);observer?.disconnect();
  signal.removeEventListener('abort',stop);dialog.removeEventListener('close',stop);
  if(renderer){renderer.domElement.removeEventListener('webglcontextlost',contextLost);renderer.dispose();renderer.forceContextLoss();renderer.domElement.remove();}
  geometries.forEach(g=>g.dispose());materials.forEach(m=>m.dispose());textures.forEach(t=>t.dispose());sun.shadow.dispose();
 }
 function contextLost(event){event.preventDefault();stop();onComplete('fallback');}
 signal.addEventListener('abort',stop,{once:true});dialog.addEventListener('close',stop,{once:true});
 try{
  renderer=new THREE.WebGLRenderer({alpha:true,antialias:innerWidth>600,powerPreference:'low-power'});
  renderer.setPixelRatio(Math.min(devicePixelRatio||1,innerWidth<600?1.25:1.5));renderer.setClearColor(0,0);
  renderer.shadowMap.enabled=true;renderer.shadowMap.type=THREE.PCFSoftShadowMap;
  renderer.toneMapping=THREE.ACESFilmicToneMapping;renderer.toneMappingExposure=1.06;
  renderer.domElement.setAttribute('aria-hidden','true');renderer.domElement.addEventListener('webglcontextlost',contextLost);stage.append(renderer.domElement);
  function resize(){
   const width=stage.clientWidth,height=stage.clientHeight;if(!width||!height)return;
   renderer.setSize(width,height,false);camera.aspect=width/height;
   // Fit the entire island with breathing room, including narrow mobile screens.
   camera.zoom=Math.min(1.1,camera.aspect*.78);camera.updateProjectionMatrix();
  }
  observer=new ResizeObserver(resize);observer.observe(stage);resize();
  function tick(now){
   if(stopped)return;if(!dialog.open||!dialog.isConnected){stop();return;}
   if(document.hidden){previous=0;frame=requestAnimationFrame(tick);return;}
   if(previous)elapsed+=Math.min(now-previous,100);previous=now;
   const reveal=ease(elapsed/ENVIRONMENT_INTRO.revealMs);
   const exit=ease((elapsed-ENVIRONMENT_INTRO.exitStartMs)/(ENVIRONMENT_INTRO.durationMs-ENVIRONMENT_INTRO.exitStartMs));
   stage.style.opacity=reveal;copy.style.opacity=reveal;dialog.style.opacity=1-exit;
   assembly.position.y=-.2*(1-reveal);assembly.scale.setScalar(.94+.06*reveal);
   const wind=elapsed/1000;
   trees.forEach(({bending,crown,phase})=>{
    bending.rotation.z=ENVIRONMENT_INTRO.windStrength*(Math.sin(wind*1.9+phase)*.65+Math.sin(wind*.8)*.35);
    bending.rotation.x=Math.sin(wind*1.4+phase)*.018;
    crown.rotation.z=Math.sin(wind*2.2+phase)*.035;
    crown.rotation.y=Math.sin(wind*1.25+phase)*.025;
   });
   dialog.dataset.phase=exit>0?'exit':reveal<1?'enter':'breeze';
   renderer.render(scene,camera);
   if(elapsed>=ENVIRONMENT_INTRO.durationMs){stop();onComplete();return;}
   frame=requestAnimationFrame(tick);
  }
  frame=requestAnimationFrame(tick);
 }catch{stop();onComplete('fallback');}
}
