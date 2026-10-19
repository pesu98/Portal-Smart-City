# Smart Mobility 3D car (moved from homepage)

The 3D car now replaces the previous 2D car on Smart Mobility only. The homepage no longer includes car markup, styles or scripts. Source/bundle paths and the `build:home-car` command retain their original names to reuse the existing build setup.

The transparent scene has no road, lane markings or ground plane. Body paint uses Smart Mobility's `--domain-accent` CSS variable (#b10b41). The wheels rotate as the car travels across the complete hero width, below View Related Initiatives. A full-screen native dialog first reveals the large centered car over a navy/maroon backdrop (0.9-second reveal, 2.2 seconds total display). It then fades the backdrop and transfers the same canvas/car into the hero over 0.9 seconds. The entrance runs once per page instance: the car starts at 135% size on the left, pulls the existing hero wording into place, shrinks to normal, then exits fully right. After the 3.1-second intro/handoff, text settles at 1.8 seconds of hero movement; the car finishes at 4.6 seconds of hero movement. Total visible sequence is approximately 7.7 seconds after model loading. Resizing or scrolling back does not replay it. Reloading or opening a new Smart Mobility page instance starts a new sequence.

## Local commands

```powershell
C:\xampp\php\php.exe artisan serve
```

Open http://127.0.0.1:8000/smart-mobility (or use the Domains card).
Built assets are already included. After editing `resources/js/home-car/`:

```powershell
npm.cmd ci
npm.cmd run build:home-car
C:\xampp\php\php.exe artisan view:clear
```

## Relevant files

- `resources/views/pages/smart-mobility.blade.php`: scene and inline initializer; compatible with dynamic Domains navigation.
- `public/css/smart-mobility.css`: existing hero layout, full-width 78px scene, theme color and attribution.
- `resources/js/home-car/entry.js`: idempotent initializer, reduced-motion gating and lazy imports.
- `resources/js/home-car/scene.js`: model, lights, one-shot travel, rotating wheels, sizing and disposal.
- `public/js/home-car/`: generated bundle.
- `public/models/home-car/car.glb`: existing detailed model. Attribution and license in CREDITS.md.
- `public/vendor/draco/`: local decoder/license files.
- `scripts/build-home-car.mjs`, `vite.home-car.config.js`: build setup.

Reduced motion skips the intro and scene and shows the words immediately. Skip intro or Escape immediately closes the modal, disposes the scene and restores the page. The native dialog traps focus while open; scrolling is restored when it closes. A failed import/model or an eight-second loading timeout also restores the words to their original position. The original per-word wave animation is skipped only for the Smart Mobility wording group. Changing that preference during playback disposes it. Offscreen/background-tab rendering pauses. Removing the dynamically loaded domain page disposes its renderer, model and observers. Re-entering initializes a fresh scene. Mobile pixel ratio is capped at 1.25, desktop at 1.5. Model/WebGL failure leaves the portal unchanged.

No routes, database tables or admin functionality are changed.

## Entrance controls

- `resources/js/home-car/entrance.js`: `ENTRANCE.startScale` (1.35), `finalScale` (1), `durationMs` (4600), `textStopMs` (1800), `exitPadding` (0.6 world units). `entranceFrame()` holds smooth travel/shrink/text interpolation. Exit is camera right edge + model half length at final scale + padding.
- `public/css/smart-mobility.css`: `--mobility-text-from` sets the responsive left offset. The pending/running selectors transform and fade the entire existing `[data-mobility-wording]` group without changing document flow. Settled/complete states remove those transforms.
- `resources/js/home-car/scene.js`: applies the shared clock to the DOM group and 3D model; cleans up after the car exits. Text becomes static at textStopMs and receives no further movement updates.
- `public/js/page-heroes.js`: excludes this marked wording group from individual wave/reveal effects. Other page animations are unchanged.
- `resources/views/pages/smart-mobility.blade.php`: marked hero/group, import fallback and no-JavaScript fallback.
- `tests/Frontend/mobility-entrance.test.mjs`: timing, exact settled position, monotonic movement/scale, and full exit/no looping. Run `node --test tests/Frontend/mobility-entrance.test.mjs`.

## Centered intro controls

- `resources/js/home-car/intro.js`: `revealMs: 900`, `holdMs: 2200` (includes reveal), `handoffMs: 900`.
- `scene.js` `previewRect` and `introHalfHeight`: responsive centered car stage and framing; `placeStage()` moves/scales that stage to the hero without changing the document layout.
- `smart-mobility.css` `.mobility-car-intro`, `.mobility-intro-backdrop`, `.mobility-intro-stage`: full-screen overlay, background and canvas. Existing hero/pills/CTA layout is unchanged.
- `smart-mobility.blade.php`: intro dialog, Skip/Escape handlers, reduced-motion bypass, eight-second loading deadline and no-JavaScript fallback.

Browser checks cover desktop/mobile intro, continuous canvas handoff, grouped wording entrance, completion, skip, model failure, disabled JavaScript, dynamic Domains navigation and reduced motion. Existing external portal CDN styles are blocked in the test browser; check the final full-page typography in the normal browser.
