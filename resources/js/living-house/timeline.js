export const HOUSE_INTRO = Object.freeze({
    revealMs:450, doorStartMs:650, doorMs:900,
    zoomStartMs:1650, zoomMs:1000,
    exitStartMs:2650, durationMs:3000,
});
const ease = t => { const p = Math.max(0, Math.min(1, t)); return p * p * (3 - 2 * p); };
export function houseFrame(ms) {
    return {
        reveal: ease(ms / HOUSE_INTRO.revealMs),
        door: ease((ms - HOUSE_INTRO.doorStartMs) / HOUSE_INTRO.doorMs),
        zoom: ease((ms - HOUSE_INTRO.zoomStartMs) / HOUSE_INTRO.zoomMs),
        exit: ease((ms - HOUSE_INTRO.exitStartMs) / (HOUSE_INTRO.durationMs - HOUSE_INTRO.exitStartMs)),
        done: ms >= HOUSE_INTRO.durationMs,
    };
}
