# Domain intro duration

All seven domain introductions target 5,000 ms of playback, including their exit transition, starting after their assets/background are ready. Network and initial renderer setup can add loading time. Reduced motion still bypasses the introduction, and failure recovery remains in place.

| Domain | Timing control | Sequence (milliseconds) |
| --- | --- | --- |
| Mobility | resources/js/home-car/intro.js | Hold 4,200 + handoff 800; reveal overlaps the hold |
| Living | resources/js/living-house/timeline.js | durationMs 5,000; door opens before the camera approaches |
| Governance | resources/js/governance-logo/timeline.js | durationMs 5,000; joined logo reveal, glass sheen, fade |
| Economy | public/js/economy-hero-graph.js and smart-economy.blade.php | Delay 100 + draw 3,400 + settle 1,200 + fade 300 |
| People | public/js/people-robot-intro.js | Peek 600 + walk 1,200 + perimeter flight 2,900 + exit 300 = 5,000 |
| Environment | resources/js/environment-intro/scene.js | durationMs 5,000; wind continues through the fade |
| Infrastructure | resources/js/infrastructure-intro/scene.js | durationMs 5,000; reveal, staggered component separation from 650, fade from 4,200 while components remain separated; sequential lights and caption overlap |

The bus's subsequent movement inside the visible Smart Mobility hero uses its existing separate entrance timeline; it does not keep the intro dialog open.

Rebuild compiled 3D modules after editing source: npm.cmd run build:home-car, build:living-house, build:governance-logo, build:environment-intro and build:infrastructure-intro (each as its own npm command). Bundles are already regenerated for this change.
