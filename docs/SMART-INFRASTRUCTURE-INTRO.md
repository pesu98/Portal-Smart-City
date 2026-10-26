# Smart Infrastructure building intro

Uses public/images/building-cutout.png, a transparent photographic cutout derived from the supplied public/images/building.avif. The original is preserved. This is a layered photograph animation, not a reconstructed 3D building. Nine image panels open from the centre like box flaps: centre, sides, top/bottom, then corners. The whole building grows from 38% to full size around a fixed centre, then switches to the seamless image before the page reveal.

## Files and controls

- resources/views/pages/smart-infrastructure.blade.php: native dialog, nine image panels, heading below the building, automatic completion and lifecycle.
- public/css/smart-infrastructure.css: responsive stage width/position, image aspect ratio, caption and modal styling.
- public/js/infrastructure-building-intro.js: panelMs (640), staggerMs (170), holdMs (700), exitMs (300). Total sequence approximately 3 seconds. Panels hinge along their inner edges from 88 degrees to flat; the growth keyframes control overall size.
- public/images/building-cutout.png: transparent project asset, produced using the built-in image_gen tool.

Reuses the existing blurred Domains preview, keyboard handling and reduced-motion behaviour. No build or migration required. Preview from Domains > Smart Infrastructure or a direct visit to /smart-infrastructure.

Browser checks covered centre-first opening and growth, final image, auto close, focus restoration, existing indicator search, re-entry, Escape, 390px and 320px widths, reduced motion, no JavaScript and failed image fallback.

## Asset prompt

Use case: background-extraction. Input image is the edit target, a photograph of a blue glass modern building. Make a clean photographic cutout of this SAME entire building, preserving exact architecture, perspective, glass blue reflections, lower white columns and entrance, left canopy and side wings. Remove the sky, asphalt road/parking area, surrounding trees, distant objects, and all outside surroundings. Preserve the building's integral foundation edge only. Actual transparent alpha background, no backdrop, no floor, no baked checkerboard, no added shadow. Do not invent, redesign or turn the building into an illustration. Wide composition matching the reference, with a small transparent margin around the entire building, no cropping. Retain sky reflections WITHIN the glass facade. This is a transparent website animation asset that will be revealed from foundation to rooftop.

The intro has no visible Skip button. It completes automatically; Escape, reduced motion and loading-failure recovery remain available.
