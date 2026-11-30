/** One-shot cutout puppet: peek, walk with a controller, bring in a hovering drone, blink, then reveal the page. */
export async function startPeopleRobot(dialog, { signal, onComplete }) {
 const mover=dialog.querySelector('.people-robot-position');
 const rig=dialog.querySelector('.people-robot-rig');
 const copy=dialog.querySelector('.people-intro-copy');
 const part=name=>dialog.querySelector('.people-robot-'+name);
 const animations=new Set();
 const timing={peek:360,walk:720,droneEnter:390,droneFloat:1350,exit:180};
 function animate(element,frames,options) {
  const animation=element.animate(frames,{fill:'forwards',...options});
  animations.add(animation);
  return animation;
 }
 function cleanup(){animations.forEach(animation=>animation.cancel());animations.clear();}
 signal.addEventListener('abort',cleanup,{once:true});
 if(signal.aborted)return;
 try {
  const width=mover.getBoundingClientRect().width;
  const off=-innerWidth/2-width*.7;
  const edge=-innerWidth/2+width*.1;
  dialog.dataset.phase='peek';
  animate(rig,[{transform:'rotate(0deg)'},{transform:'rotate(9deg)',offset:.5},{transform:'rotate(9deg)'}],{duration:timing.peek});
  await animate(mover,[
   {transform:'translateX('+off+'px)',opacity:0},
   {transform:'translateX('+edge+'px)',opacity:1,offset:.55},
   {transform:'translateX('+edge+'px)',opacity:1}
  ],{duration:timing.peek,easing:'cubic-bezier(.22,.75,.25,1)'}).finished;
  if(signal.aborted)return;
  dialog.dataset.phase='walk';
  animate(copy,[{opacity:0,transform:'translateY(10px)'},{opacity:1,transform:'translateY(0)'}],{duration:200,delay:450});
  animate(rig,[{transform:'rotate(9deg)'},{transform:'rotate(0deg)'}],{duration:350});
  const steps=[];
  for(const [name,direction] of [['leg-left',1],['leg-right',-1]]) {
   steps.push(animate(part(name),[
    {transform:'rotate(0deg)'},
    {transform:'rotate('+(direction*8)+'deg) translateY(-2px)',offset:.25},
    {transform:'rotate(0deg)',offset:.5},
    {transform:'rotate('+(-direction*8)+'deg)',offset:.75},
    {transform:'rotate(0deg)'}
   ],{duration:timing.walk/4,iterations:4,easing:'ease-in-out'}));
  }
  await animate(mover,[
   {transform:'translateX('+edge+'px)',opacity:1},
   {transform:'translateX(0px)',opacity:1}
  ],{duration:timing.walk,easing:'cubic-bezier(.4,0,.2,1)'}).finished;
  steps.forEach(animation=>animation.cancel());
  if(signal.aborted)return;
  // Bring the drone in from outside the viewport and settle it beside the centred robot.
  const drone=dialog.querySelector('.people-drone-position');
  const flightArea=dialog.querySelector('.people-drone-flight-area');
  const robotBounds=dialog.querySelector('.people-robot-anchor').getBoundingClientRect();
  const flightBounds=flightArea.getBoundingClientRect();
  const maxX=Math.max(0,flightArea.clientWidth-drone.offsetWidth);
  const maxY=Math.max(0,flightArea.clientHeight-drone.offsetHeight);
  const targetX=Math.min(maxX,Math.max(0,robotBounds.right-flightBounds.left+14));
  const targetY=Math.min(maxY,Math.max(0,robotBounds.top+robotBounds.height*.32-flightBounds.top));
  const outsideX=flightArea.clientWidth+drone.offsetWidth;
  dialog.dataset.phase='drone-arrive';
  const droneArrival=animate(drone,[
   {transform:'translate3d('+outsideX+'px, '+targetY+'px, 0)',opacity:0},
   {transform:'translate3d('+targetX+'px, '+targetY+'px, 0)',opacity:1}
  ],{duration:timing.droneEnter,easing:'cubic-bezier(.2,.75,.25,1)'});
  await droneArrival.finished;
  if(signal.aborted)return;
  drone.style.left=targetX+'px';
  drone.style.top=targetY+'px';
  drone.style.opacity='1';
  droneArrival.cancel();
  dialog.dataset.phase='fly';
  // Keep the drone beside the robot with a restrained hover instead of orbiting.
  const droneFloat=animate(drone,[
   {transform:'translateY(0)'},
   {transform:'translateY(-8px)'},
   {transform:'translateY(0)'}
  ],{duration:timing.droneFloat/2,iterations:2,easing:'ease-in-out'});
  // Preserve the two eye blinks while the drone hovers beside the robot.
  animate(dialog.querySelector('.people-robot-blink'),[
   {opacity:0},
   {opacity:0,offset:.12},
   {opacity:1,offset:.20},
   {opacity:1,offset:.25},
   {opacity:0,offset:.34},
   {opacity:0,offset:.62},
   {opacity:1,offset:.70},
   {opacity:1,offset:.75},
   {opacity:0,offset:.84},
   {opacity:0}
  ],{duration:900,delay:250,easing:'ease-in-out'});
  await droneFloat.finished;
  if(signal.aborted)return;
  dialog.dataset.phase='exit';
  await animate(dialog,[{opacity:1},{opacity:0}],{duration:timing.exit,easing:'ease-out'}).finished;
  if(!signal.aborted)onComplete();
 } catch(error) {
  if(!signal.aborted)onComplete('fallback');
 } finally {
  cleanup();signal.removeEventListener('abort',cleanup);
 }
}
