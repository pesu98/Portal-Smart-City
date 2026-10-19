export const INTRO = Object.freeze({ revealMs:900, holdMs:2200, handoffMs:900 });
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
