export const LOGO_INTRO = Object.freeze({ revealMs:700, exitStartMs:4500, durationMs:5000 });
const ease = n => { const t=Math.max(0,Math.min(1,n)); return t*t*(3-2*t); };
export function logoFrame(ms) {
 return { reveal:ease(ms/LOGO_INTRO.revealMs), exit:ease((ms-LOGO_INTRO.exitStartMs)/(LOGO_INTRO.durationMs-LOGO_INTRO.exitStartMs)), done:ms>=LOGO_INTRO.durationMs };
}
