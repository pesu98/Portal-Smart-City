export const HOUSE_INTRO = Object.freeze({
    revealMs:800, doorStartMs:1250, doorMs:1500,
    zoomStartMs:2900, zoomMs:1700,
    exitStartMs:4100, durationMs:4900,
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
