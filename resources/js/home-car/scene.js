import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

export async function startCar(host, motion) {
 if (host.dataset.state || motion.matches) return;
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
  host.replaceChildren(); host.dataset.state = state;
 }
 function listen(target, name, handler) {
  target.addEventListener(name, handler);
  cleanups.push(() => target.removeEventListener(name, handler));
 }
 listen(motion, 'change', () => { if (motion.matches) stop('reduced-motion'); });
 listen(window, 'pagehide', () => stop());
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
  if (stopped || motion.matches) {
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
  let halfWidth=10;
  function resize() {
   const width=host.clientWidth,height=host.clientHeight;
   const halfHeight=1.1;
   camera.top=halfHeight;camera.bottom=-halfHeight;
   halfWidth=halfHeight*width/Math.max(1,height);
   camera.left=-halfWidth;camera.right=halfWidth;camera.updateProjectionMatrix();renderer.setSize(width,height,false);
  }
  resize();resizeObserver=new ResizeObserver(resize);resizeObserver.observe(host.parentElement);
  const duration=8000;
  function tick(now) {
   if(stopped)return;
   if(!visible||document.hidden){previous=0;return;}
   if(previous)elapsed+=Math.min(now-previous,100);
   previous=now;
   const progress=(elapsed % duration)/duration;
   const distance=(halfWidth+3)*2*progress;
   vehicle.position.x=-halfWidth-3+distance;
   wheels.forEach(w=>{w.rotation.x=-distance/.34;});
   renderer.render(scene,camera);
   frame=requestAnimationFrame(tick);
  }
  function resume(){cancelAnimationFrame(frame);previous=0;if(!stopped&&visible&&!document.hidden)frame=requestAnimationFrame(tick);}
  listen(document,'visibilitychange',resume);
  if('IntersectionObserver' in window){visibilityObserver=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;resume();});visibilityObserver.observe(host);}
  // Domain pages can be inserted/removed by the existing Domains transition.
  removalObserver=new MutationObserver(()=>{if(!host.isConnected)stop();});
  removalObserver.observe(document.body,{childList:true,subtree:true});
  host.dataset.state='running';resume();
 } catch(error) {
  stop('unavailable');
  console.warn('Smart Mobility car animation unavailable; portal content is unchanged.', error);
 }
}
