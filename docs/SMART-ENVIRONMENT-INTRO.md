# Smart Environment introduction

Four procedural 3D trees sway around three 3R recycling bins. Uses the existing Three.js dependency and the shared blurred Domains background; no external models, textures or fonts are downloaded. The visual plays once on entry, then reveals the existing page.

## Files

- resources/views/pages/smart-environment.blade.php: accessible native dialog, caption, automatic completion and initialization.
- public/css/smart-environment.css: stage size/position, responsive caption placement and modal styles.
- resources/js/environment-intro/scene.js: tree/bin geometry, materials, lighting, wind, camera and disposal.
- vite.environment-intro.config.js: dedicated Vite build.
- public/js/environment-intro/environment-intro.js: generated browser bundle.
- package.json: build:environment-intro command.

## Controls

ENVIRONMENT_INTRO in scene.js sets revealMs (450), exitStartMs (2600), durationMs (3000) and windStrength (.045 radians). Tree calls set four tree locations/heights; tree crown phases vary their wind motion. The resize function fits the scene to the screen. The CSS stage and copy rules control visual/text positioning.

After source changes, run npm.cmd run build:environment-intro. The bundle is already built; no migration is needed.

Preview through Domains > Smart Environment, or /smart-environment directly. Reduced motion bypasses the intro and 3D download. Escape, failed loading, context loss and removed panels clean up timers, animation frames, geometry, materials, textures and the WebGL renderer.

Verified in desktop and 390px/320px mobile browser viewports: rendering and automatic completion, Domains background/navigation, re-entry, indicator search, focus and Escape, reduced motion, no JavaScript, failed module and WebGL context loss. Laravel Smart Environment feature checks passed (2 tests, 36 assertions).

The intro has no visible Skip button. It completes automatically; Escape, reduced motion and loading-failure recovery remain available.
