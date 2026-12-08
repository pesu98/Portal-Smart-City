import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

export const INFRASTRUCTURE_INTRO = { revealMs:390, lightsStartMs:540, lightStepMs:132, separateStartMs:390, separateMs:1800, componentStaggerMs:21, exitStartMs:2520, durationMs:3000 };
const ease = value => { const t=THREE.MathUtils.clamp(value,0,1); return t*t*(3-2*t); };

/** One compact rack on a transparent canvas, using the existing domain-intro lifecycle. */
export function startInfrastructureIntro(dialog, { signal, onComplete }) {
 if(signal.aborted || !dialog.open || !dialog.isConnected)return;
 const stage=dialog.querySelector('[data-infrastructure-stage]');
 const copy=dialog.querySelector('.infrastructure-intro-copy');
 const scene=new THREE.Scene(), rack=new THREE.Group();scene.add(rack);
 const geometries=new Set(),materials=new Set(),textures=new Set();
 const components=[];
 // Each assembly retains its own detail meshes and LEDs while moving apart.
 const component=(name,offset,order,parent=rack)=>{
  const group=new THREE.Group();group.name=name;parent.add(group);
  components.push({group,offset:new THREE.Vector3(...offset),order});return group;
 };
 let renderer,observer,environment,frame=0,stopped=false,started;
 const material=(color,extra={})=>{const m=new THREE.MeshStandardMaterial({color,roughness:.38,metalness:.65,...extra});materials.add(m);return m;};
 const mesh=(geometry,mat,parent,x=0,y=0,z=0)=>{
  geometries.add(geometry);const object=new THREE.Mesh(geometry,mat);object.position.set(x,y,z);parent.add(object);return object;
 };
 const box=(w,h,d,mat,parent,x,y,z)=>mesh(new RoundedBoxGeometry(w,h,d,2,.012),mat,parent,x,y,z);
 const steel=material('#4c5863'),black=material('#151e27',{roughness:.5}),silver=material('#9aa8b4',{roughness:.27,metalness:.85});
 const dark=material('#080e14',{metalness:.15,roughness:.8});
 // Procedural perforation and fine brushed finish; no external model or texture requests.
 const surface=document.createElement('canvas');surface.width=surface.height=128;
 const ctx=surface.getContext('2d');ctx.fillStyle='#67717a';ctx.fillRect(0,0,128,128);
 for(let y=0;y<128;y+=8)for(let x=0;x<128;x+=8){ctx.fillStyle='#161e26';ctx.beginPath();ctx.arc(x+4,y+4,2.2,0,Math.PI*2);ctx.fill();}
 const grille=new THREE.CanvasTexture(surface);grille.colorSpace=THREE.SRGBColorSpace;grille.wrapS=grille.wrapT=THREE.RepeatWrapping;grille.repeat.set(2,4);textures.add(grille);
 const perforated=material('#63727e',{map:grille,bumpMap:grille,bumpScale:.009,roughness:.55});
 const back=component('rear-panel',[0,0,-.42],0);
 box(1.62,3.5,.08,black,back,0,1.84,-.62);
 // Slim upright rails, solid side panels and bevelled cap give the cabinet depth.
 for(const x of [-.86,.86]){
  const side=component(x<0?'left-side':'right-side',[Math.sign(x)*.6,0,-.1],1);
  box(.09,3.65,1.48,steel,side,x,1.86,0);
  box(.025,3.28,1.15,perforated,side,x*1.055,1.86,0);
  const rail=component(x<0?'left-rail':'right-rail',[Math.sign(x)*.32,0,.48],2);
  box(.07,3.36,.06,silver,rail,x*.91,1.86,.76);
 }
 const cap=component('top-cover',[0,.48,-.1],0);
 box(1.84,.12,1.52,steel,cap,0,3.72,0);
 const base=component('base',[0,-.32,0],0);
 box(1.84,.16,1.52,black,base,0,.08,0);
 for(const x of [-.68,.68])for(const z of [-.51,.51])box(.18,.1,.2,dark,base,x,-.035,z);
 const lights=[];
 const led=(x,y,z,row,parent)=>{
  const mat=material('#173a3b',{emissive:'#43ddc6',emissiveIntensity:0,metalness:.1,roughness:.25});
  mesh(new THREE.SphereGeometry(.018,8,6),mat,parent,x,y,z);lights.push({mat,row});
 };
 // Network switch: recessed RJ45 sockets, status pairs and a metal nameplate.
 const network=component('network-switch',[0,.28,.72],3);
 box(1.45,.28,1.25,steel,network,0,3.39,.18);
 for(let i=0;i<12;i++){
  const x=-.61+i*.11;box(.085,.085,.025,dark,network,x,3.38,.82);
  box(.055,.008,.012,silver,network,x,3.35,.836);led(x,3.48,.833,0,network);
 }
 // Eight servers, each with drive carriers, ventilation slots, handles and mounting screws.
 for(let row=0;row<8;row++){
  const y=3.07-row*.33;
  const server=component('server-'+(row+1),[0,(3.5-row)*.055,.85+(row%2)*.18],4+row);
  box(1.45,.29,1.25,row%2?steel:black,server,0,y,.185);
  for(let drive=0;drive<4;drive++){
   const x=-.49+drive*.29;
   const carrier=component('drive-'+row+'-'+drive,[0,0,.16+drive*.035],6+row,server);
   box(.26,.19,.025,dark,carrier,x,y,.825);
   box(.026,.15,.025,silver,carrier,x-.1,y,.844);
   for(let slot=0;slot<5;slot++)box(.13,.008,.014,steel,carrier,x+.015,y-.055+slot*.027,.843);
  }
  box(.055,.14,.06,silver,server,-.68,y,.86);
  box(.055,.14,.06,silver,server,.68,y,.86);
  led(.57,y+.048,.85,row+1,server);led(.57,y-.025,.85,row+1,server);
  for(const x of [-.785,.785]){
   const screw=mesh(new THREE.CylinderGeometry(.018,.018,.015,8),silver,server,x,y,.8);screw.rotation.x=Math.PI/2;
   box(.021,.004,.01,dark,server,x,y,.812);
  }
 }
 const power=component('power-unit',[0,-.2,.78],12);
 box(1.45,.34,1.25,perforated,power,0,.35,.185);
 box(.27,.09,.02,dark,power,.4,.35,.827);led(.4,.35,.851,9,power);
 // Three short, quiet connection traces, outside the cabinet only.
 const traces=[];
 [[[-.95,2.6,.1],[-1.35,2.6,.1],[-1.55,2.85,.1],[-1.9,2.85,.1]],[[.95,2,.1],[1.35,2,.1],[1.55,2.25,.1],[1.95,2.25,.1]],[[-.95,1.1,.1],[-1.4,1.1,.1],[-1.65,.85,.1]]].forEach((points,index)=>{
  const geometry=new THREE.BufferGeometry().setFromPoints(points.map(p=>new THREE.Vector3(...p)));geometries.add(geometry);
  const mat=new THREE.LineBasicMaterial({color:'#57c9d5',transparent:true,opacity:0});materials.add(mat);
  const line=new THREE.Line(geometry,mat);scene.add(line);traces.push({geometry,mat,index,count:points.length});
 });
 const camera=new THREE.PerspectiveCamera(32,1,.1,30);camera.position.set(4,3,8);camera.lookAt(0,1.85,0);
 scene.add(new THREE.HemisphereLight('#e4f5ff','#53667a',2.1));
 const key=new THREE.DirectionalLight('#fff7e8',3.6);key.position.set(-3,6,5);scene.add(key);
 const rim=new THREE.DirectionalLight('#a1dce9',2.5);rim.position.set(3,4,-3);scene.add(rim);
 function stop(){
  if(stopped)return;stopped=true;cancelAnimationFrame(frame);observer?.disconnect();
  signal.removeEventListener('abort',stop);dialog.removeEventListener('close',stop);
  if(renderer){renderer.domElement.removeEventListener('webglcontextlost',contextLost);renderer.dispose();renderer.forceContextLoss();renderer.domElement.remove();}
  environment?.dispose();geometries.forEach(g=>g.dispose());materials.forEach(m=>m.dispose());textures.forEach(t=>t.dispose());
 }
 function contextLost(event){event.preventDefault();stop();onComplete('fallback');}
 signal.addEventListener('abort',stop,{once:true});dialog.addEventListener('close',stop,{once:true});
 try{
  renderer=new THREE.WebGLRenderer({alpha:true,antialias:true,powerPreference:'low-power'});
  renderer.setPixelRatio(Math.min(devicePixelRatio||1,innerWidth<600?1.25:1.5));renderer.setClearColor(0,0);
  renderer.toneMapping=THREE.ACESFilmicToneMapping;renderer.toneMappingExposure=1;
  const room=new RoomEnvironment(),pmrem=new THREE.PMREMGenerator(renderer);
  try{environment=pmrem.fromScene(room,.04);scene.environment=environment.texture;scene.environmentIntensity=.7;}finally{room.dispose();pmrem.dispose();}
  renderer.domElement.setAttribute('aria-hidden','true');renderer.domElement.addEventListener('webglcontextlost',contextLost);stage.append(renderer.domElement);
  function resize(){const w=stage.clientWidth,h=stage.clientHeight;if(!w||!h)return;renderer.setSize(w,h,false);camera.aspect=w/h;camera.zoom=Math.min(1.15,camera.aspect*1.5);camera.updateProjectionMatrix();}
  observer=new ResizeObserver(resize);observer.observe(stage);resize();
  function tick(now){
   if(stopped)return;if(!dialog.open||!dialog.isConnected){stop();return;}
   started??=now;const elapsed=now-started;
   const reveal=ease(elapsed/INFRASTRUCTURE_INTRO.revealMs);
   const exit=ease((elapsed-INFRASTRUCTURE_INTRO.exitStartMs)/(INFRASTRUCTURE_INTRO.durationMs-INFRASTRUCTURE_INTRO.exitStartMs));
   stage.style.opacity=reveal;copy.style.opacity=ease((elapsed-1000)/450);copy.style.transform='translateY('+(8*(1-ease((elapsed-1000)/450)))+'px)';dialog.style.opacity=1-exit;
   rack.scale.setScalar(.93+.07*ease(elapsed/2200));rack.position.y=.025*Math.sin(elapsed/650);rack.rotation.y=.025*Math.sin(elapsed/1300);
   let separation=0;
   components.forEach(({group,offset,order})=>{
    const delay=order*INFRASTRUCTURE_INTRO.componentStaggerMs;
    const amount=ease((elapsed-INFRASTRUCTURE_INTRO.separateStartMs-delay)/INFRASTRUCTURE_INTRO.separateMs);
    group.position.copy(offset).multiplyScalar(amount);
    separation=Math.max(separation,amount);
   });
   // Compensate for the exploded view without changing the shared canvas layout.
   rack.scale.multiplyScalar(1-.14*separation);
   rack.position.z=-.2*separation;
   let powered=0;
   lights.forEach(({mat,row})=>{const power=ease((elapsed-INFRASTRUCTURE_INTRO.lightsStartMs-row*INFRASTRUCTURE_INTRO.lightStepMs)/180);mat.emissiveIntensity=power*(1.5+.12*Math.sin(elapsed/160+row));if(power>.95)powered++;});
   traces.forEach(({geometry,mat,index,count})=>{const progress=THREE.MathUtils.clamp((elapsed-1500-index*130)/450,0,1);geometry.setDrawRange(0,Math.ceil(progress*count));mat.opacity=progress*.35*(.8+.2*Math.sin(elapsed/240+index));});
   dialog.dataset.lightsOn=String(powered);dialog.dataset.separation=separation.toFixed(3);
   dialog.dataset.phase=exit>0?'exit':elapsed<INFRASTRUCTURE_INTRO.separateStartMs?'enter':'disassembling';
   renderer.render(scene,camera);
   if(elapsed>=INFRASTRUCTURE_INTRO.durationMs){stop();onComplete();return;}
   frame=requestAnimationFrame(tick);
  }
  frame=requestAnimationFrame(tick);
 }catch{stop();onComplete('fallback');}
}
