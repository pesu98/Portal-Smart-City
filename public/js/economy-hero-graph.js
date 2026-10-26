const initialized = new WeakSet();
export function initializeEconomyGraph(graph) {
 if (!graph?.isConnected || initialized.has(graph)) return;
 initialized.add(graph);
 const durationMs = 2600;
 const startDelayMs = 200;
 const settleMs = 750;
 const motion = matchMedia('(prefers-reduced-motion: reduce)');
 const lines = [...graph.querySelectorAll('[data-economy-segment]')];
 const points = [...graph.querySelectorAll('[data-economy-point]')];
 let frame = 0, stopped = false;
 function finish() {
  if(stopped)return;
  stopped=true;cancelAnimationFrame(frame);
  graph.dataset.state='complete';
  lines.forEach(line=>line.style.strokeDashoffset='0');
  points.forEach(point=>point.classList.add('is-reached'));
  motion.removeEventListener('change',changed);
  window.removeEventListener('pagehide',finish);
 }
 function changed(){if(motion.matches)finish();}
 if(motion.matches){finish();return;}
 motion.addEventListener('change',changed);
 window.addEventListener('pagehide',finish,{once:true});
 const lengths=lines.map(line=>line.getTotalLength());
 const total=lengths.reduce((sum,length)=>sum+length,0);
 const firstDuration=durationMs*lengths[0]/total;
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
  [0,firstDuration,durationMs].forEach((arrival,index)=>{if(elapsed>=arrival)points[index].classList.add('is-reached');});
  if(elapsed>=durationMs+settleMs){finish();return;}
  frame=requestAnimationFrame(tick);
 }
 frame=requestAnimationFrame(tick);
}
