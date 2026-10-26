import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';

// Lightweight, genuine 3D city bus. Livery follows the supplied Bas Muafakat Johor photo.
// No photograph plane, background, road or external model download is used.
export function createBus() {
 const bus=new THREE.Group(),wheels=[];
 const paint=color=>new THREE.MeshPhysicalMaterial({color,roughness:.24,metalness:.18,clearcoat:1,clearcoatRoughness:.1,envMapIntensity:.6});
 const blue=paint('#0643c4'),red=paint('#cd1020'),white=paint('#f2f5f5');
 const black=new THREE.MeshStandardMaterial({color:'#101820',roughness:.5});
 const rubber=new THREE.MeshStandardMaterial({color:'#191c20',roughness:.88});
 const chrome=new THREE.MeshStandardMaterial({color:'#bfcbd0',metalness:.8,roughness:.28});
 const windowCanvas=document.createElement('canvas');windowCanvas.width=128;windowCanvas.height=256;
 const windowContext=windowCanvas.getContext('2d'),reflection=windowContext.createLinearGradient(0,0,0,256);
 reflection.addColorStop(0,'#416b80');reflection.addColorStop(.35,'#152c39');reflection.addColorStop(.7,'#0b1925');reflection.addColorStop(1,'#244352');
 windowContext.fillStyle=reflection;windowContext.fillRect(0,0,128,256);
 const windowTexture=new THREE.CanvasTexture(windowCanvas);windowTexture.colorSpace=THREE.SRGBColorSpace;
 const glass=new THREE.MeshPhysicalMaterial({map:windowTexture,color:'#ffffff',roughness:.14,metalness:.28,clearcoat:1,clearcoatRoughness:.035});
 const headlight=new THREE.MeshStandardMaterial({color:'#fff8df',emissive:'#fff1bb',emissiveIntensity:.35,metalness:.3,roughness:.2});
 const tail=new THREE.MeshStandardMaterial({color:'#a4131a',emissive:'#ff2338',emissiveIntensity:.25});
 const amber=new THREE.MeshStandardMaterial({color:'#ffac36',emissive:'#ff851b',emissiveIntensity:.25});
 const geometries=new Map();
 function box(w,h,d,material,x,y,z,r=.015,parent=bus){
  const key=[w,h,d,r].join(',');
  if(!geometries.has(key))geometries.set(key,r?new RoundedBoxGeometry(w,h,d,2,r):new THREE.BoxGeometry(w,h,d));
  const mesh=new THREE.Mesh(geometries.get(key),material);mesh.position.set(x,y,z);parent.add(mesh);return mesh;
 }
 function rod(a,b,r,material,parent=bus){
  const start=new THREE.Vector3(...a),end=new THREE.Vector3(...b),delta=end.clone().sub(start);
  const mesh=new THREE.Mesh(new THREE.CylinderGeometry(r,r,delta.length(),8),material);
  mesh.position.copy(start.add(end).multiplyScalar(.5));mesh.quaternion.setFromUnitVectors(new THREE.Vector3(0,1,0),delta.normalize());parent.add(mesh);return mesh;
 }
 function textTexture(lines,{width=1024,height=256,bg='#f2f5f5'}={}){
  const canvas=document.createElement('canvas');canvas.width=width;canvas.height=height;
  const ctx=canvas.getContext('2d');ctx.fillStyle=bg;ctx.fillRect(0,0,width,height);
  for(const {text,y,size,color,weight=700} of lines){ctx.fillStyle=color;ctx.font=`${weight} ${size}px Arial, sans-serif`;ctx.textAlign='center';ctx.textBaseline='middle';ctx.fillText(text,width/2,y,width-36);}
  const texture=new THREE.CanvasTexture(canvas);texture.colorSpace=THREE.SRGBColorSpace;
  return new THREE.MeshBasicMaterial({map:texture,toneMapped:false});
 }
 function label(w,h,material,x,y,z,rotation=0){const m=new THREE.Mesh(new THREE.PlaneGeometry(w,h),material);m.position.set(x,y,z);m.rotation.y=rotation;bus.add(m);return m;}
 // Chassis and lower centre. Wheel openings are actual contours in both side panels.
 box(4.64,.16,.82,black,0,.29,0,.025);
 box(4.7,.48,.96,white,0,.64,0,.045);
 const side=new THREE.Shape();side.moveTo(-2.4,.29);
 for(const axle of [-1.52,1.4]){side.lineTo(axle-.3,.29);side.absarc(axle,.29,.3,Math.PI,0,true);}
 side.lineTo(2.4,.29);side.lineTo(2.4,.89);side.lineTo(-2.4,.89);side.closePath();
 const sideGeometry=new THREE.ExtrudeGeometry(side,{depth:.025,bevelEnabled:false,steps:1});
 const stripeCanvas=document.createElement('canvas');stripeCanvas.width=1024;stripeCanvas.height=256;
 const sc=stripeCanvas.getContext('2d');sc.fillStyle='#f2f5f5';sc.fillRect(0,0,1024,256);
 sc.fillStyle='#1257d9';sc.beginPath();sc.moveTo(0,0);sc.lineTo(170,0);sc.lineTo(220,256);sc.lineTo(0,256);sc.fill();
 sc.fillStyle='#df1b2a';sc.beginPath();sc.moveTo(190,0);sc.lineTo(350,0);sc.lineTo(400,256);sc.lineTo(240,256);sc.fill();
 const stripeTexture=new THREE.CanvasTexture(stripeCanvas);stripeTexture.colorSpace=THREE.SRGBColorSpace;
 const sidePaint=paint('#ffffff');sidePaint.map=stripeTexture;
 const uv=sideGeometry.attributes.uv,pos=sideGeometry.attributes.position;
 for(let i=0;i<uv.count;i++)uv.setXY(i,(pos.getX(i)+2.4)/4.8,(pos.getY(i)-.29)/.6);
 for(const sign of [-1,1]){const panel=new THREE.Mesh(sideGeometry,sidePaint);panel.position.z=sign>0?.52:-.545;bus.add(panel);}
 // Continuous dark window band with blue roof and slim black dividers.
 box(4.79,.68,1.075,black,0,1.2,0,.065);
 box(4.82,.13,1.09,blue,0,1.59,0,.05);
 box(2.35,.11,.79,blue,-.35,1.7,0,.05);
 box(.66,.075,.55,blue,-1.77,1.69,0,.03);
 for(const sign of [-1,1]){
  for(let i=0;i<7;i++){
   const x=-2.04+i*.57;
   box(.525,.51,.025,glass,x,1.22,sign*.547,.022);
   box(.49,.012,.012,chrome,x,1.31,sign*.563,.003);
  }
  // Front passenger door with two glazed leaves and a lower frame.
  box(.53,1.15,.035,black,1.98,.93,sign*.547,.02);
  for(const x of [1.85,2.11])box(.225,.87,.018,glass,x,1.02,sign*.569,.012);
  box(.017,1.1,.025,chrome,1.98,.93,sign*.583,.002);
  box(.12,.018,.022,chrome,1.87,.72,sign*.592,.004);
  for(const x of [-2.24,-.76,.48,2.25])box(.06,.035,.02,amber,x,.59,sign*.555,.007);
  for(const x of [-.62,.25]){
   box(.008,.34,.008,chrome,x,.57,sign*.555,.001);
   box(.07,.018,.02,chrome,x+.16,.72,sign*.558,.003);
  }
  // Rear ventilation grille.
  for(let i=0;i<8;i++)box(.012,.23,.013,black,-2.25+i*.031,.57,sign*.559,.001);
 }
 const brand=textTexture([{text:'BAS MUAFAKAT',y:67,size:46,color:'#c71a2e'},{text:'JOHOR',y:151,size:96,color:'#16457d'},{text:'MAJU BERSAMA JOHOR',y:225,size:21,color:'#4c5965'}]);
 label(.79,.4,brand,-.25,.62,.55);label(.79,.4,brand,-.25,.62,-.55,Math.PI);
 const slogan=textTexture([{text:'Keselesaan Untuk Rakyat',y:64,size:45,color:'#ffffff',weight:600}],{height:128,bg:'#1257d9'});
 label(1.58,.11,slogan,-.15,1.59,.55);label(1.58,.11,slogan,-.15,1.59,-.55,Math.PI);
 // Red front fascia, panoramic windshield, destination sign, lamps and mirrors.
 box(.08,.57,1.055,red,2.405,.59,0,.025);
 box(.045,.57,.96,glass,2.416,1.19,0,.025);
 box(.035,.17,1.01,black,2.439,1.49,0,.013);
 const destination=textTexture([{text:'P203  TAMAN JOHOR',y:64,size:70,color:'#ff6245'}],{height:128,bg:'#101820'});
 label(.93,.13,destination,2.46,1.49,0,Math.PI/2);
 box(.08,.075,1.065,red,2.43,.32,0,.02);
 for(const z of [-.37,.37]){
  box(.035,.12,.27,black,2.455,.63,z,.025);
  for(const zz of [z-.065,z+.065]){const lamp=new THREE.Mesh(new THREE.CylinderGeometry(.043,.043,.018,16),headlight);lamp.rotation.z=Math.PI/2;lamp.position.set(2.482,.63,zz);bus.add(lamp);}
  box(.02,.03,.23,chrome,2.48,.72,z,.007);
  rod([2.46,.94,z],[2.47,1.28,z+.13],.009,black);
  rod([2.28,1.45,z*1.45],[2.48,1.48,z*1.8],.016,black);
  box(.075,.24,.115,black,2.49,1.35,z*1.8,.025);
  box(.012,.19,.08,chrome,2.535,1.35,z*1.8,.01);
 }
 const plate=textTexture([{text:'JRL 2707',y:64,size:76,color:'#ffffff'}],{width:512,height:128,bg:'#101820'});
 label(.36,.09,plate,2.452,.4,0,Math.PI/2);
 box(.035,.62,1.025,blue,-2.41,.6,0,.02);
 for(const z of [-.42,.42])box(.03,.2,.08,tail,-2.44,.65,z,.015);
 // Four independent wheel groups: tyres, metallic rims, hub and visible lug nuts.
 const tyreGeometry=new THREE.CylinderGeometry(.255,.255,.145,28,1);
 const rimGeometry=new THREE.CylinderGeometry(.178,.178,.15,24,1);
 const hubGeometry=new THREE.CylinderGeometry(.073,.073,.17,16,1);
 for(const x of [-1.52,1.4])for(const sign of [-1,1]){
  const wheel=new THREE.Group();wheel.position.set(x,.255,sign*.51);bus.add(wheel);wheels.push(wheel);
  for(const [geometry,material] of [[tyreGeometry,rubber],[rimGeometry,chrome],[hubGeometry,chrome]]){const m=new THREE.Mesh(geometry,material);m.rotation.x=Math.PI/2;wheel.add(m);}
  for(let i=0;i<8;i++){
   const angle=i*Math.PI/4;
   box(.022,.022,.012,black,Math.cos(angle)*.126,Math.sin(angle)*.126,sign*.079,.006,wheel);
  }
 }
 bus.rotation.y=-.34;bus.scale.setScalar(.84);bus.position.y=-.12;
 const bounds=new THREE.Box3().setFromObject(bus);
 return {bus,halfLength:Math.max(Math.abs(bounds.min.x),Math.abs(bounds.max.x)),
  update(angle){for(const wheel of wheels)wheel.rotation.z=angle*.34/(.255*.84);}};
}
