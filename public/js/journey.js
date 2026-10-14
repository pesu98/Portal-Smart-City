(() => {
 const page=document.querySelector('.journey-page');if(!page)return;
 const timeline=page.querySelector('.jy-timeline');
 const motion=matchMedia('(prefers-reduced-motion: reduce)');
 const items=[...page.querySelectorAll('[data-jy-reveal]')];
 let pending=false;
 function draw(){pending=false;const rect=timeline.getBoundingClientRect();const progress=Math.max(0,Math.min(1,(innerHeight*.78-rect.top)/rect.height));timeline.style.setProperty('--timeline-progress',motion.matches?1:progress);}
 function schedule(){if(!pending){pending=true;requestAnimationFrame(draw);}}
 if('IntersectionObserver' in window){
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>entry.target.classList.toggle('jy-visible',entry.isIntersecting)),{threshold:0,rootMargin:'0px 0px -30px 0px'});
  items.forEach(item=>observer.observe(item));page.classList.add('jy-motion');
 }
 addEventListener('scroll',schedule,{passive:true});addEventListener('resize',schedule,{passive:true});motion.addEventListener('change',schedule);draw();
})();
