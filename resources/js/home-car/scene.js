import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { ENTRANCE, entranceFrame } from './entrance.js';
import { INTRO, introFrame } from './intro.js';

export async function startCar(host, motion) {
 const hero = host.closest('[data-mobility-entrance]');
 const wording = hero?.querySelector('[data-mobility-wording]');
 const intro = hero?.querySelector('[data-mobility-intro]');
 const introStage = intro?.querySelector('[data-mobility-intro-stage]');
 let phase = 'intro';
 if (host.dataset.state || motion.matches || !wording || hero.dataset.mobilityEntrance !== 'pending') return;
 const textFrom = new DOMMatrixReadOnly(getComputedStyle(wording).transform).m41;
 const revealWording = state => {
  hero.dataset.mobilityEntrance = state;
  wording.style.removeProperty('--mobility-text-x');
  wording.style.removeProperty('--mobility-text-opacity');
 };
 host.dataset.state = 'loading';
 let renderer, environment, scene, decoder, frame = 0, stopped = false;
 let resizeObserver, visibilityObserver, removalObserver, elapsed = 0, previous = 0, visible = true;
 const cleanups = [];
 const textures = new Set(), materials = new Set(), geometries = new Set();
 function track(root) {
  root.traverse(object => {
   if (object.geometry) geometries.add(object.geometry);
   const list = Array.isArray(object.material) ? object.material : [object.material];
   list.filter(Boolean).forEach(material => {
    materials.add(material);
    Object.values(material).forEach(value => { if (value?.isTexture) textures.add(value); });
   });
  });
 }
 function stop(state = 'finished') {
  if (stopped) return;
  stopped = true;
  cancelAnimationFrame(frame);
  resizeObserver?.disconnect(); visibilityObserver?.disconnect(); removalObserver?.disconnect();
  cleanups.forEach(fn => fn());
  decoder?.dispose();
  if (scene) track(scene);
  textures.forEach(t => t.dispose()); materials.forEach(m => m.dispose()); geometries.forEach(g => g.dispose());
  environment?.dispose();
  renderer?.dispose(); renderer?.forceContextLoss();
  renderer?.domElement.remove();
  intro?.close();
  host.replaceChildren(); host.dataset.state = state;
  revealWording(state === 'finished' ? 'complete' : 'fallback');
 }
 function listen(target, name, handler) {
  target.addEventListener(name, handler);
  cleanups.push(() => target.removeEventListener(name, handler));
 }
 listen(motion, 'change', () => { if (motion.matches) stop('reduced-motion'); });
 listen(window, 'pagehide', () => stop());
 listen(hero, 'mobility-entrance-fallback', () => stop('unavailable'));
 // Also clean up if navigation removes the page while its model is still loading.
 removalObserver=new MutationObserver(()=>{if(!host.isConnected)stop();});
 removalObserver.observe(document.body,{childList:true,subtree:true});
 try {
  renderer = new THREE.WebGLRenderer({ alpha:true, antialias:innerWidth > 600, powerPreference:'low-power' });
  renderer.setPixelRatio(Math.min(devicePixelRatio || 1, innerWidth < 600 ? 1.25 : 1.5));
  renderer.setClearColor(0x000000, 0);
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = .95;
  renderer.domElement.setAttribute('aria-hidden', 'true');
  listen(renderer.domElement, 'webglcontextlost', event => { event.preventDefault(); stop('unavailable'); });
  host.append(renderer.domElement);
  scene = new THREE.Scene();
  const pmrem = new THREE.PMREMGenerator(renderer);
  const room = new RoomEnvironment();
  environment = pmrem.fromScene(room, .04);
  room.dispose(); pmrem.dispose(); scene.environment = environment.texture;
  scene.add(new THREE.HemisphereLight(0xdff7ff,0x193957,1.2));
  const sun = new THREE.DirectionalLight(0xffffff,2); sun.position.set(3,5,4); scene.add(sun);
  const camera = new THREE.OrthographicCamera(-10,10,1.75,-1.75,.1,100);
  camera.position.set(0,3,8); camera.lookAt(0,.5,0);
  decoder = new DRACOLoader().setDecoderPath(host.dataset.decoder).setWorkerLimit(1);
  const loader = new GLTFLoader().setDRACOLoader(decoder);
  const gltf = await loader.loadAsync(host.dataset.model);
  track(gltf.scene);
  if (stopped || motion.matches || hero.dataset.mobilityEntrance !== 'pending') {
   textures.forEach(t=>t.dispose()); materials.forEach(m=>m.dispose()); geometries.forEach(g=>g.dispose());
   return;
  }
  const car = gltf.scene.children[0];
  const body = new THREE.MeshPhysicalMaterial({color:new THREE.Color(getComputedStyle(host).getPropertyValue('--domain-accent').trim() || '#b10b41'),metalness:.7,roughness:.28,clearcoat:1,clearcoatRoughness:.15});
  const white = new THREE.MeshStandardMaterial({color:0xf2f8ff,metalness:.75,roughness:.25});
  const glass = new THREE.MeshPhysicalMaterial({color:0x163b53,metalness:.2,roughness:.1,clearcoat:1});
  car.getObjectByName('body').material = body;
  ['rim_fl','rim_fr','rim_rl','rim_rr','trim'].forEach(name=>{car.getObjectByName(name).material=white;});
  car.getObjectByName('glass').material = glass;
  const wheels = ['wheel_fl','wheel_fr','wheel_rl','wheel_rr'].map(name=>car.getObjectByName(name));
  car.rotation.y = -Math.PI/2;
  const bounds = new THREE.Box3().setFromObject(car);
  car.position.y -= bounds.min.y;
  const vehicle = new THREE.Group(); vehicle.add(car); scene.add(vehicle);
  const carHalfLength=Math.max(Math.abs(bounds.min.x),Math.abs(bounds.max.x));
  let halfWidth=10, previewRect, introHalfHeight=1.6;
  function setView(width,height,halfHeight,allocate=false) {
   camera.top=halfHeight;camera.bottom=-halfHeight;
   halfWidth=halfHeight*width/Math.max(1,height);
   camera.left=-halfWidth;camera.right=halfWidth;camera.updateProjectionMatrix();
   if(allocate)renderer.setSize(width,height,false);
  }
  function placeStage(rect) {
   introStage.style.width=previewRect.width+'px';
   introStage.style.height=previewRect.height+'px';
   introStage.style.transform=`translate3d(${rect.x}px,${rect.y}px,0) scale(${rect.width/previewRect.width},${rect.height/previewRect.height})`;
  }
  function resize() {
   if(phase==='hero') { setView(host.clientWidth,host.clientHeight,1.1,true); return; }
   const width=Math.min(innerWidth*.94,880),height=Math.min(innerHeight*.38,320);
   previewRect={x:(innerWidth-width)/2,y:(innerHeight-height)/2-25,width,height};
   introHalfHeight=Math.max(1.6,carHalfLength*1.2*height/width);
   placeStage(previewRect);setView(width,height,introHalfHeight,true);
  }
  resize();resizeObserver=new ResizeObserver(resize);resizeObserver.observe(host.parentElement);
  listen(window,'resize',resize);
  introStage.append(renderer.domElement);
  intro.querySelector('.mobility-intro-copy p').textContent='Your journey starts here.';
  let lastX=null, wheelAngle=0;
  function applyFrame(sample) {
   vehicle.position.x=sample.x;
   vehicle.scale.setScalar(sample.scale);
   if(lastX!==null)wheelAngle-=(sample.x-lastX)/(ENTRANCE.wheelRadius*sample.scale);
   lastX=sample.x;
   wheels.forEach(w=>{w.rotation.x=wheelAngle;});
   if(sample.textSettled) {
    if(hero.dataset.mobilityEntrance==='running')revealWording('settled');
   } else {
    wording.style.setProperty('--mobility-text-x',sample.textX+'px');
    wording.style.setProperty('--mobility-text-opacity',sample.textOpacity);
   }
  }
  function tick(now) {
   if(stopped)return;
   if((phase==='hero'&&!visible)||document.hidden){previous=0;return;}
   if(previous)elapsed+=Math.min(now-previous,100);
   previous=now;
   const opening=introFrame(elapsed);
   if(!opening.complete) {
    const t=opening.handoff;
    const target=host.getBoundingClientRect();
    const blend=(a,b)=>a+(b-a)*t;
    const rect={x:blend(previewRect.x,target.x),y:blend(previewRect.y,target.y),width:blend(previewRect.width,target.width),height:blend(previewRect.height,target.height)};
    placeStage(rect);
    setView(rect.width,rect.height,blend(introHalfHeight,1.1));
    introStage.style.opacity=opening.reveal;
    const destination=entranceFrame(0,halfWidth,carHalfLength,textFrom);
    vehicle.position.x=destination.x*t;
    vehicle.position.y=-.12*(1-opening.reveal);
    vehicle.rotation.y=-.18*(1-opening.reveal);
    vehicle.scale.setScalar(t>0 ? 1+(ENTRANCE.startScale-1)*t : .82+.18*opening.reveal);
    intro.querySelector('.mobility-intro-backdrop').style.opacity=1-t;
    intro.querySelector('.mobility-intro-copy').style.opacity=1-t;
    intro.querySelector('.mobility-intro-credit').style.opacity=1-t;
    hero.dataset.mobilityEntrance=t>0?'handoff':'intro';
    renderer.render(scene,camera);
   } else {
    if(phase!=='hero') {
     phase='hero';
     host.append(renderer.domElement);
     intro.close();
     resize();
     hero.dataset.mobilityEntrance='running';
    }
    const sample=entranceFrame(elapsed-INTRO.holdMs-INTRO.handoffMs,halfWidth,carHalfLength,textFrom);
    applyFrame(sample);
    renderer.render(scene,camera);
    if(sample.done){stop();return;}
   }
   frame=requestAnimationFrame(tick);
  }
  function resume(){cancelAnimationFrame(frame);previous=0;if(!stopped&&(phase!=='hero'||visible)&&!document.hidden)frame=requestAnimationFrame(tick);}
  listen(document,'visibilitychange',resume);
  if('IntersectionObserver' in window){visibilityObserver=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;resume();});visibilityObserver.observe(hero);}
  introStage.style.opacity='0';
  hero.dataset.mobilityEntrance='intro';
  host.dataset.state='running';resume();
 } catch(error) {
  stop('unavailable');
  console.warn('Smart Mobility car animation unavailable; portal content is unchanged.', error);
 }
}
