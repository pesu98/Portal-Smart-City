/** One-shot cutout puppet: peek, walk to centre, blink, then reveal the page. */
export async function startPeopleRobot(dialog, { signal, onComplete }) {
 const mover=dialog.querySelector('.people-robot-position');
 const rig=dialog.querySelector('.people-robot-rig');
 const copy=dialog.querySelector('.people-intro-copy');
 const part=name=>dialog.querySelector('.people-robot-'+name);
 const animations=new Set();
 const timing={peek:600,walk:1200,blink:900,exit:300};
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
  for(const [name,direction] of [['leg-left',1],['leg-right',-1],['arm-left',-1],['arm-right',1]]) {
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
  dialog.dataset.phase='blink';
  // Two short eye blinks; arms rest in their original position.
  await animate(dialog.querySelector('.people-robot-blink'),[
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
  ],{duration:timing.blink,easing:'ease-in-out'}).finished;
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
