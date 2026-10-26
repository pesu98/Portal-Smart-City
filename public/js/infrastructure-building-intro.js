/** The building opens from its centre like box flaps, growing into the full image. */
export async function startInfrastructureBuilding(dialog, { signal, onComplete }) {
 if(signal.aborted || !dialog.open || !dialog.isConnected)return;
 const stage=dialog.querySelector('.infrastructure-intro-stage');
 const building=dialog.querySelector('.infrastructure-building');
 const copy=dialog.querySelector('.infrastructure-intro-copy');
 const panels=[...dialog.querySelectorAll('[data-building-panel]')];
 const complete=dialog.querySelector('.infrastructure-building-complete');
 const timing={panelMs:640,staggerMs:170,holdMs:700,exitMs:300};
 const order=[4,3,5,7,1,6,8,0,2];
 const openMs=(order.length-1)*timing.staggerMs+timing.panelMs;
 const animations=new Set();
 function animate(element,keyframes,options){
  const animation=element.animate(keyframes,{fill:'forwards',...options});
  animations.add(animation);return animation;
 }
 function cleanup(){animations.forEach(animation=>animation.cancel());animations.clear();}
 signal.addEventListener('abort',cleanup,{once:true});
 try{
  dialog.dataset.phase='opening';
  animate(stage,[{opacity:0},{opacity:1}],{duration:200});
  animate(copy,[{opacity:0,transform:'translateY(8px)'},{opacity:1,transform:'translateY(0)'}],{duration:450,delay:600});
  const growth=animate(building,[
   {transform:'scale(.38)'},
   {transform:'scale(.48)',offset:.22},
   {transform:'scale(.68)',offset:.48},
   {transform:'scale(.88)',offset:.74},
   {transform:'scale(1)'}
  ],{duration:openMs,easing:'ease-in-out'});
  // The centre is the box face. Sides, top/bottom and corners unfold in stages.
  await Promise.all(order.map((panelIndex,index)=>{
   const panel=panels[panelIndex],row=Math.floor(panelIndex/3),col=panelIndex%3;
   const x=col===0?-88:col===2?88:0;
   const y=row===0?88:row===2?-88:0;
   panel.style.transformOrigin=(col===0?100/3:col===2?200/3:50)+'% '+(row===0?100/3:row===2?200/3:50)+'%';
   return animate(panel,[
    {opacity:0,transform:'perspective(1100px) rotateX('+y+'deg) rotateY('+x+'deg)',filter:'brightness(.6)'},
    {opacity:1,transform:'perspective(1100px) rotateX('+(y*.72)+'deg) rotateY('+(x*.72)+'deg)',filter:'brightness(.78)',offset:.23},
    {opacity:1,transform:'perspective(1100px) rotateX(0deg) rotateY(0deg)',filter:'brightness(1)'}
   ],{duration:timing.panelMs,delay:index*timing.staggerMs,easing:'cubic-bezier(.22,.65,.3,1)'}).finished;
  }).concat(growth.finished));
  if(signal.aborted)return;
  dialog.dataset.phase='complete';
  complete.style.opacity='1';
  panels.forEach(panel=>panel.style.visibility='hidden');
  await animate(stage,[{opacity:1},{opacity:1}],{duration:timing.holdMs}).finished;
  if(signal.aborted)return;
  dialog.dataset.phase='exit';
  await animate(dialog,[{opacity:1},{opacity:0}],{duration:timing.exitMs,easing:'ease-out'}).finished;
  if(!signal.aborted)onComplete();
 }catch{
  if(!signal.aborted)onComplete('fallback');
 }finally{
  cleanup();signal.removeEventListener('abort',cleanup);
 }
}
