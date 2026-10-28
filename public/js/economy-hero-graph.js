const initialized = new WeakSet();
export function initializeEconomyGraph(graph, { signal, onComplete } = {}) {
 if (!graph?.isConnected || initialized.has(graph)) return;
 initialized.add(graph);
 const durationMs = 3400;
 const startDelayMs = 100;
 const settleMs = 1200;
 const motion = matchMedia('(prefers-reduced-motion: reduce)');
 const lines = [...graph.querySelectorAll('[data-economy-segment]')];
 const points = [...graph.querySelectorAll('[data-economy-point]')];
 const stacks = [...graph.querySelectorAll('[data-economy-stack]')].map(stack=>[...stack.querySelectorAll('[data-economy-coin]')]);
 let frame = 0, stopped = false;
 function finish(notify = false) {
  if(stopped)return;
  stopped=true;cancelAnimationFrame(frame);
  graph.dataset.state='complete';
  lines.forEach(line=>line.style.strokeDashoffset='0');
  points.forEach(point=>point.classList.add('is-reached'));
  stacks.flat().forEach(coin=>{coin.style.opacity='1';coin.style.transform='none';});
  motion.removeEventListener('change',changed);
  signal?.removeEventListener('abort',cancel);
  if(notify && !signal?.aborted) onComplete?.();
 }
 function cancel(){finish();}
 function changed(){if(motion.matches)finish();}
 if(motion.matches || signal?.aborted){finish();return;}
 motion.addEventListener('change',changed);
 signal?.addEventListener('abort',cancel,{once:true});
 const lengths=lines.map(line=>line.getTotalLength());
 const total=lengths.reduce((sum,length)=>sum+length,0);
 const firstDuration=durationMs*lengths[0]/total;
 const stackStarts=[0,350,700];
 const stackEnds=[900,firstDuration+300,durationMs];
 const started=performance.now();
 lines.forEach(line=>line.style.strokeDashoffset='1');
 graph.dataset.state='running';
 function tick(now){
  if(stopped)return;
  if(!graph.isConnected){finish();return;}
  const elapsed=now-started-startDelayMs;
  const clamp=value=>Math.min(1,Math.max(0,value));
  lines[0].style.strokeDashoffset=String(1-clamp(elapsed/firstDuration));
  lines[1].style.strokeDashoffset=String(1-clamp((elapsed-firstDuration)/(durationMs-firstDuration)));
  // Coins settle into place bottom-to-top while the original line draws.
  stacks.forEach((coins,stackIndex)=>{
   const span=stackEnds[stackIndex]-stackStarts[stackIndex];
   coins.forEach((coin,index)=>{
    const arrival=stackStarts[stackIndex]+index*(span-180)/Math.max(1,coins.length-1);
    const progress=clamp((elapsed-arrival)/180);
    const rise=1-Math.pow(1-progress,3);
    coin.style.opacity=String(progress);
    coin.style.transform='translateY('+(6*(1-rise))+'px)';
   });
  });
  [0,firstDuration,durationMs].forEach((arrival,index)=>{if(elapsed>=arrival)points[index].classList.add('is-reached');});
  if(elapsed>=durationMs+settleMs){finish(true);return;}
  frame=requestAnimationFrame(tick);
 }
 frame=requestAnimationFrame(tick);
}
