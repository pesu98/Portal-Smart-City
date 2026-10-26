# Domain intro duration

All seven pre-page animations target 3,000 ms of playback, starting after their assets/background are ready. Network and initial renderer setup can add loading time. Reduced motion still bypasses the introduction, and failure recovery remains in place.

| Domain | Timing control | 3-second sequence |
| --- | --- | --- |
| Mobility | resources/js/home-car/intro.js | Hold 2,200 + handoff 800; reveal overlaps the hold |
| Living | resources/js/living-house/timeline.js | durationMs 3,000; door opens before the camera approaches |
| Governance | resources/js/governance-logo/timeline.js | durationMs 3,000; logo reveal, split, fade |
| Economy | public/js/economy-hero-graph.js and smart-economy.blade.php | Delay 100 + draw 1,900 + settle 700 + fade 300 |
| People | public/js/people-robot-intro.js | Peek 600 + walk 1,200 + blink 900 + exit 300 |
| Environment | resources/js/environment-intro/scene.js | durationMs 3,000; wind continues through the fade |
| Infrastructure | public/js/infrastructure-building-intro.js | 8 stagger intervals x 170 + panel 640 + hold 700 + exit 300 |

The bus's subsequent movement inside the visible Smart Mobility hero uses its existing separate entrance timeline; it does not keep the intro dialog open.

Rebuild compiled 3D modules after editing source: npm.cmd run build:home-car, build:living-house, build:governance-logo and build:environment-intro (each as its own npm command). Bundles are already regenerated for this change.
