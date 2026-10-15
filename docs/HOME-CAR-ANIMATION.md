# Smart Mobility 3D car (moved from homepage)

The 3D car now replaces the previous 2D car on Smart Mobility only. The homepage no longer includes car markup, styles or scripts. Source/bundle paths and the `build:home-car` command retain their original names to reuse the existing build setup.

The transparent scene has no road, lane markings or ground plane. Body paint uses Smart Mobility's `--domain-accent` CSS variable (#b10b41). The wheels rotate as the car travels across the complete hero width, below View Related Initiatives. Each pass takes eight seconds of visible time, exits fully at the right, and restarts off-screen at the left.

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
- `resources/js/home-car/scene.js`: model, lights, looping travel, rotating wheels, sizing and disposal.
- `public/js/home-car/`: generated bundle.
- `public/models/home-car/car.glb`: existing detailed model. Attribution and license in CREDITS.md.
- `public/vendor/draco/`: local decoder/license files.
- `scripts/build-home-car.mjs`, `vite.home-car.config.js`: build setup.

Reduced motion skips the scene. Changing that preference during playback disposes it. Offscreen/background-tab rendering pauses. Removing the dynamically loaded domain page disposes its renderer, model and observers. Re-entering initializes a fresh scene. Mobile pixel ratio is capped at 1.25, desktop at 1.5. Model/WebGL failure leaves the portal unchanged.

No routes, database tables or admin functionality are changed.
