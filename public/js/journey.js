(() => {
 const page=document.querySelector('.journey-page');if(!page)return;
 const timeline=page.querySelector('.jy-timeline');if(!timeline)return;
 const milestones=[...timeline.querySelectorAll('.jy-milestone')];
 const header=document.querySelector('#top');
 const motion=matchMedia('(prefers-reduced-motion: reduce)');
 const items=[...page.querySelectorAll('[data-jy-reveal]')];
 let pending=false,focused=null;
 function draw(){
  pending=false;
  const rect=timeline.getBoundingClientRect();
  const progress=Math.max(0,Math.min(1,(innerHeight*.78-rect.top)/rect.height));
  timeline.style.setProperty('--timeline-progress',motion.matches?1:progress);
  const visibleTop=Math.max(0,Math.min(innerHeight*.3,header?.getBoundingClientRect().bottom||0));
  const visibleBottom=innerHeight*.9;
  const focusLine=visibleTop+(visibleBottom-visibleTop)*.5;
  let next=null,distance=Infinity;
  milestones.forEach(item=>{
   // Measure the stable row, so a card's hover/reveal transform cannot move focus.
   const bounds=item.getBoundingClientRect();
   if(bounds.bottom<=visibleTop||bounds.top>=visibleBottom)return;
   const delta=Math.abs(bounds.top+bounds.height/2-focusLine);
   if(delta<distance){distance=delta;next=item;}
  });
  if(next!==focused){
   focused?.classList.remove('is-scroll-focused');
   next?.classList.add('is-scroll-focused');
   focused=next;
  }
 }
 function schedule(){if(!pending){pending=true;requestAnimationFrame(draw);}}
 if('IntersectionObserver' in window){
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>entry.target.classList.toggle('jy-visible',entry.isIntersecting)),{threshold:0,rootMargin:'0px 0px -30px 0px'});
  items.forEach(item=>observer.observe(item));page.classList.add('jy-motion');
 }
 addEventListener('scroll',schedule,{passive:true});addEventListener('resize',schedule,{passive:true});motion.addEventListener('change',schedule);draw();
})();
