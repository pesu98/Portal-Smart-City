import * as THREE from 'three';
import { houseFrame } from './timeline.js';

// A small architectural model built locally: no model download or external asset dependency.
export function startLivingHouse(dialog, finish) {
    if (!dialog.open || !dialog.isConnected) return;
    const stage = dialog.querySelector('[data-living-house-stage]');
    const hero = dialog.closest('[data-living-entrance]');
    let renderer, frame = 0, stopped = false, resizeObserver;
    let elapsed = 0, previous = 0;
    const scene = new THREE.Scene();
    const meshes = new Set(), materials = new Set();
    const material = (color, extra = {}) => {
        const m = new THREE.MeshStandardMaterial({ color, roughness:.65, ...extra });
        materials.add(m); return m;
    };
    const wall = material('#f3f0e6'), trim = material('#fefbf4');
    const roof = material('#294455', { metalness:.25, roughness:.45 });
    const wood = material('#a97135'), woodLine = material('#815029');
    const frameMat = material('#163b4a', { metalness:.45, roughness:.3 });
    const glass = material('#427d8e', { metalness:.55, roughness:.2 });
    const concrete = material('#b9c5c6'), interior = material('#dfc7a0');
    const warm = material('#ffdea0', { emissive:'#ffc269', emissiveIntensity:.6 });
    const green = material('#5e825f'), planter = material('#d4c8ae');
    function mesh(geometry, mat, parent, x=0, y=0, z=0) {
        meshes.add(geometry);
        const object = new THREE.Mesh(geometry, mat);
        object.position.set(x,y,z); object.castShadow=true; object.receiveShadow=true;
        parent.add(object); return object;
    }
    const box = (w,h,d,mat,parent,x,y,z) => mesh(new THREE.BoxGeometry(w,h,d),mat,parent,x,y,z);
    const house = new THREE.Group(); scene.add(house);
    // Open doorway is an actual gap between the facade walls.
    box(5.35,.18,3.8,concrete,house,0,-.09,.1);
    box(4.5,.1,2.8,interior,house,0,.05,0);
    box(.16,2.65,2.8,wall,house,-2.2,1.325,0);
    box(.16,2.65,2.8,wall,house,2.2,1.325,0);
    box(4.5,2.65,.16,wall,house,0,1.325,-1.32);
    box(2.35,2.65,.18,wall,house,-1.075,1.325,1.32);
    box(1.15,2.65,.18,wall,house,1.675,1.325,1.32);
    box(1, .55,.18,wall,house,.6,2.375,1.32);
    box(.11,2.12,.28,trim,house,.065,1.06,1.39);
    box(.11,2.12,.28,trim,house,1.135,1.06,1.39);
    box(1.18,.12,.28,trim,house,.6,2.16,1.39);
    box(1.45,.12,.72,concrete,house,.6,.06,1.78);
    box(1.7,.06,.4,concrete,house,.6,.03,2.3);
    box(.9,1.85,.03,warm,house,.6,1.02,-1.22);
    const insideLight = new THREE.PointLight('#ffd69b',0,4,2);
    insideLight.position.set(.6,1.4,.7); house.add(insideLight);
    const hinge = new THREE.Group(); hinge.position.set(.13,1.08,1.46); house.add(hinge);
    box(.94,2,.1,wood,hinge,.47,0,0);
    for (let y=-.82;y<.95;y+=.2) box(.88,.012,.012,woodLine,hinge,.47,y,.058);
    box(.035,.32,.06,frameMat,hinge,.79,0,.09);
    box(.2,.035,.02,frameMat,hinge,.47,.57,.06);
    // Front and side glazing, with real frame depth and a warm inner reflection.
    function windowUnit(parent,x,y,z,rotation=0) {
        const unit = new THREE.Group(); unit.position.set(x,y,z); unit.rotation.y=rotation; parent.add(unit);
        box(1.28,1.26,.14,frameMat,unit,0,0,0);
        box(1.12,1.1,.02,glass,unit,0,0,.082);
        box(.035,1.12,.035,trim,unit,0,0,.106);
        box(1.12,.035,.035,trim,unit,0,0,.106);
        box(1.48,.09,.26,trim,unit,0,-.66,.04);
        box(.055,.95,.006,material('#a8c5c7'),unit,-.4,.03,.099);
    }
    windowUnit(house,-1.15,1.45,1.45);
    windowUnit(house,2.3,1.45,-.15,Math.PI/2);
    const gable = new THREE.Shape(); gable.moveTo(-2.25,2.65); gable.lineTo(0,3.9); gable.lineTo(2.25,2.65); gable.closePath();
    mesh(new THREE.ShapeGeometry(gable),wall,house,0,0,1.42);
    const slope=Math.atan2(1.4,2.55), length=Math.hypot(2.55,1.4);
    const leftRoof=box(length,.14,3.3,roof,house,-1.275,3.32,0); leftRoof.rotation.z=slope;
    const rightRoof=box(length,.14,3.3,roof,house,1.275,3.32,0); rightRoof.rotation.z=-slope;
    box(.15,.15,3.35,roof,house,0,4.02,0);
    // Solar panels sit on the visible roof slope.
    const solar = new THREE.Group(); solar.position.set(1.27,3.43,-.1); solar.rotation.z=-slope; house.add(solar);
    box(1.85,.045,1.95,frameMat,solar,0,0,0);
    const cell = material('#123f63', {metalness:.45,roughness:.25});
    for(let x=0;x<3;x++) for(let z=0;z<4;z++) box(.56,.016,.44,cell,solar,-.59+x*.59,.032,-.69+z*.46);
    // Small planted borders ground the stationary house without a road.
    [-1.9,1.95].forEach(x=>{
        box(.55,.42,.55,planter,house,x,.21,1.75);
        mesh(new THREE.SphereGeometry(.36,16,12),green,house,x,.66,1.75);
    });
    box(.26,.3,.12,frameMat,house,1.5,2.05,1.47);
    box(.19,.17,.02,warm,house,1.5,2.05,1.54);
    const camera = new THREE.PerspectiveCamera(35,1,.1,50);
    const cameraStart = new THREE.Vector3(6,4.3,9);
    const doorwayView = new THREE.Vector3(.6,1.15,1.8);
    const lookStart = new THREE.Vector3(0,.75,0);
    const doorFocus = new THREE.Vector3(.6,1.15,1.42);
    const lookTarget = new THREE.Vector3();
    camera.position.copy(cameraStart); camera.lookAt(lookStart);
    scene.add(new THREE.HemisphereLight('#e8f8ff','#647575',2));
    const sun = new THREE.DirectionalLight('#fff3df',3.3); sun.position.set(-3,8,6); sun.castShadow=true;
    sun.shadow.mapSize.set(innerWidth<600?512:1024,innerWidth<600?512:1024);
    Object.assign(sun.shadow.camera,{left:-5,right:5,top:6,bottom:-4,near:.5,far:25});
    sun.shadow.normalBias=.03; sun.shadow.bias=-.0002; scene.add(sun);
    const fill = new THREE.DirectionalLight('#b9e6fa',1.2); fill.position.set(5,3,-3); scene.add(fill);
    const shadowMat = new THREE.ShadowMaterial({opacity:.18}); materials.add(shadowMat);
    const shadow=mesh(new THREE.PlaneGeometry(12,10),shadowMat,scene,0,-.19,0); shadow.rotation.x=-Math.PI/2; shadow.castShadow=false;
    function stop() {
        if(stopped)return; stopped=true; cancelAnimationFrame(frame);
        resizeObserver?.disconnect(); dialog.removeEventListener('close',stop);
        if(renderer) { renderer.domElement.removeEventListener('webglcontextlost',contextLost); renderer.dispose(); renderer.forceContextLoss(); renderer.domElement.remove(); }
        meshes.forEach(g=>g.dispose()); materials.forEach(m=>m.dispose()); sun.shadow.dispose();
    }
    function contextLost(event) { event.preventDefault(); stop(); finish('fallback'); }
    dialog.addEventListener('close',stop,{once:true});
    try {
        renderer = new THREE.WebGLRenderer({alpha:true,antialias:innerWidth>600,powerPreference:'low-power'});
        renderer.setPixelRatio(Math.min(devicePixelRatio||1,innerWidth<600?1.25:1.5));
        renderer.setClearColor(0,0); renderer.shadowMap.enabled=true; renderer.shadowMap.type=THREE.PCFSoftShadowMap;
        renderer.toneMapping=THREE.ACESFilmicToneMapping; renderer.toneMappingExposure=1.05;
        renderer.domElement.setAttribute('aria-hidden','true');
        renderer.domElement.addEventListener('webglcontextlost',contextLost);
        stage.append(renderer.domElement);
        let initialZoom=.5;
        function resize() {
            const width=stage.clientWidth, height=stage.clientHeight;
            if(!width||!height)return;
            // Full-viewport rendering avoids clipping the roof/walls during the approach.
            const previewHeight=innerWidth<600?Math.min(400,innerHeight*.54):Math.min(480,innerHeight*.55);
            initialZoom=previewHeight/height;
            renderer.setSize(width,height,false); camera.aspect=width/height;
            camera.fov=innerWidth<600?43:35; camera.zoom=initialZoom; camera.updateProjectionMatrix();
        }
        resizeObserver=new ResizeObserver(resize); resizeObserver.observe(stage); resize();
        hero.dataset.livingEntrance='intro';
        function tick(now) {
            if(stopped)return;
            if(!dialog.open||!dialog.isConnected){stop();return;}
            if(document.hidden){previous=0;frame=requestAnimationFrame(tick);return;}
            if(previous)elapsed+=Math.min(now-previous,100); previous=now;
            const state=houseFrame(elapsed);
            // Open the door fully, then move the camera toward the doorway as the page reveals.
            hinge.rotation.y=-Math.PI*.57*state.door;
            insideLight.intensity=state.door*2;
            stage.style.opacity=state.reveal*(1-state.exit);
            camera.position.lerpVectors(cameraStart,doorwayView,state.zoom);
            lookTarget.lerpVectors(lookStart,doorFocus,1-(1-state.zoom)**2);
            camera.lookAt(lookTarget);
            camera.zoom=THREE.MathUtils.lerp(initialZoom,1,state.zoom)*(.94+.06*state.reveal);
            camera.updateProjectionMatrix();
            dialog.querySelector('.living-intro-backdrop').style.opacity=1-state.exit;
            dialog.querySelector('.living-intro-copy').style.opacity=1-Math.min(1,state.zoom*2);
            dialog.dataset.door=state.door===1?'open':state.door>0?'opening':'closed';
            hero.dataset.livingEntrance=state.exit>0?'revealing':'intro';
            renderer.render(scene,camera);
            if(state.done){stop();finish('complete');return;}
            frame=requestAnimationFrame(tick);
        }
        frame=requestAnimationFrame(tick);
    } catch { stop(); finish('fallback'); }
}
