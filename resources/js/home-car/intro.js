// The blurred intro preview plus the main vehicle entrance share one 3-second timeline.
export const INTRO = Object.freeze({ revealMs:300, holdMs:300, handoffMs:400 });
export const smooth = value => {
 const t=Math.min(1,Math.max(0,value));
 return t*t*(3-2*t);
};
export function introFrame(elapsed) {
 return {
  reveal:smooth(elapsed/INTRO.revealMs),
  handoff:smooth((elapsed-INTRO.holdMs)/INTRO.handoffMs),
  complete:elapsed>=INTRO.holdMs+INTRO.handoffMs,
 };
}
