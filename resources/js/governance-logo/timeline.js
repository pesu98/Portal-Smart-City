export const LOGO_INTRO = Object.freeze({ revealMs:500, splitStartMs:1200, splitMs:1400, exitStartMs:2600, durationMs:3000 });
const ease = n => { const t=Math.max(0,Math.min(1,n)); return t*t*(3-2*t); };
export function logoFrame(ms) {
 return { reveal:ease(ms/LOGO_INTRO.revealMs), split:ease((ms-LOGO_INTRO.splitStartMs)/LOGO_INTRO.splitMs), exit:ease((ms-LOGO_INTRO.exitStartMs)/(LOGO_INTRO.durationMs-LOGO_INTRO.exitStartMs)), done:ms>=LOGO_INTRO.durationMs };
}
