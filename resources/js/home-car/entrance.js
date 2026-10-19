// One clock drives both the 3D car and the existing DOM content group.
export const ENTRANCE = Object.freeze({
 durationMs: 4600,
 textStopMs: 1800,
 startScale: 1.35,
 finalScale: 1,
 exitPadding: .6,
 wheelRadius: .34,
});
const clamp = value => Math.min(1, Math.max(0, value));
export function entranceFrame(elapsed, halfWidth, carHalfLength, textFrom) {
 const progress = clamp(elapsed / ENTRANCE.durationMs);
 const textProgress = clamp(elapsed / ENTRANCE.textStopMs);
 const carEase = progress * progress * (3 - 2 * progress);
 const textEase = 1 - Math.pow(1 - textProgress, 3);
 const start = -halfWidth - carHalfLength * ENTRANCE.startScale * .65;
 const exit = halfWidth + carHalfLength * ENTRANCE.finalScale + ENTRANCE.exitPadding;
 const scale = ENTRANCE.startScale + (ENTRANCE.finalScale - ENTRANCE.startScale) * textEase;
 return {
  x: start + (exit - start) * carEase,
  scale,
  textX: textProgress === 1 ? 0 : textFrom * (1 - textEase),
  textOpacity: clamp(elapsed / 300),
  textSettled: textProgress === 1,
  done: progress === 1,
 };
}
