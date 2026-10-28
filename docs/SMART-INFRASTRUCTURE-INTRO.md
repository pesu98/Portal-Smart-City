# Smart Infrastructure server-rack intro

A single procedural Three.js server rack replaces the previous folding-building intro. The canvas is transparent and remains above the existing shared blurred Domains preview. It does not replace the portal background or add a data-centre scene. The previous building assets and script are preserved, but are no longer loaded by this page.

## Shared behaviour

Uses the existing native dialog, domain-intro-background partial/module, lazy import, caption below the object, focus restoration and cleanup pattern. Playback is one-shot, approximately 5 seconds after setup, matching the standard domain intros. Reduced motion bypasses the intro. Escape, module/WebGL failure, context loss, navigation and DOM removal release the page safely. No changes to routes, page content, filters or database.

## Visuals and controls

- resources/js/infrastructure-intro/scene.js: actual 3D geometry, metallic cabinet, perforated side panels, network switch, eight server trays, drive carriers, mounting screws and status lights. Lighting reflections use Three.js RoomEnvironment without displaying the environment. Materials and ventilation texture are procedural; no GLB, image, HDR or remote downloads are needed.
- INFRASTRUCTURE_INTRO controls revealMs (650), lightsStartMs (900), lightStepMs (220), exitStartMs (4700), durationMs (5000).
- Scale eases from .93 to 1 with a .025-unit float. Status lights illuminate row by row; three short cyan connection traces appear after 1500 ms.
- public/css/smart-infrastructure.css: stage centred at top 40%, width min(560px,92vw), height clamp(260px,58dvh,500px); caption at 72%, consistent with the other object intros.
- resources/views/pages/smart-infrastructure.blade.php: transparent canvas mount, existing caption and lazy-loaded initialization.
- vite.infrastructure-intro.config.js and package.json: build command and bundle output.
- public/js/infrastructure-intro/infrastructure-intro.js: built production module, approximately 125 KB gzipped including Three.js.

Renderer pixel ratio is capped at 1.25 on mobile and 1.5 on desktop; anti-aliasing smooths the fine rack detail. The canvas resizes with its container. Completion disposes geometry, materials, textures, environment, renderer, animation frame and ResizeObserver.

## Build and preview

The bundle is already built. After changing the scene source, run:

    npm.cmd run build:infrastructure-intro

Open Domains > Smart Infrastructure, or /smart-infrastructure directly. No migration is needed.

Browser checks: Domains navigation, sequential lights, title and canvas rendering, automatic completion and disposal, focus restoration, indicator search, re-entry, 390px/320px layouts, Escape, reduced motion, no JavaScript, failed module and WebGL context loss.
