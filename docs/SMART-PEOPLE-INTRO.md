# Smart People robot introduction

The intro uses a transparent cutout of public/images/robot.jpg, articulated with clipped image layers and the browser Web Animations API. It is a 2D puppet, not a 3D model. The original JPG is preserved.

## Files and controls

- resources/views/pages/smart-people.blade.php: dialog, image layers and initialization/cleanup.
- public/css/smart-people.css: responsive size (.people-robot-anchor), placement, joint masks and labels below the robot.
- public/js/people-robot-intro.js: timing in milliseconds (peek 600, walk 1200, fly 2900, exit 300), travel positions, leg rotation, drone flight and two eye blinks after walking.
- public/images/robot-cutout.png: transparent image generated with the built-in image_gen tool.

Reuses domain-intro-background.js and its blurred, inert Domains preview. Escape, reduced motion, missing asset/module and removal all release the page. No build or migration is required.

Preview: open Domains and select Smart People. Direct visits to /smart-people also play the intro. Animation plays once per entry.

## Asset generation prompt

Use case: background-extraction. Edit target: provided robot.jpg. Create a clean transparent-background cutout of this EXACT full-body friendly glossy 3D robot. Preserve its front-facing pose and proportions, happy cyan curved eyes on black round screen, white shell, gold rings, blue metal joints and hands and blue shoes. Preserve every limb, fingers and feet, no cropping. Remove ONLY the white/gray background, floor and any ground shadow. Actual alpha transparency, no checkerboard baked in. Keep the robot upright with both arms down and slightly away from torso as in input, both feet visible separated. Center the complete robot with small clear transparent padding around it. No new props, no text, no redesign. This cutout will be articulated with CSS for walking and waving.

The intro has no visible Skip button. It completes automatically; Escape, reduced motion and loading-failure recovery remain available.

## Controller and drone update

The robot now holds a two-stick remote throughout its entrance. Only its legs articulate during walking. After it reaches the centre, the separate drone makes one clockwise rounded lap along the screen perimeter, starting and ending at the top centre. It stays outside the central robot area, with subtle banking, while the robot blinks. The page is revealed immediately after the lap. Total motion is approximately 5 seconds (peek 600 + walk 1200 + flight 2900 + exit 300 ms). All images decode before the animation begins; failure uses the existing fallback. Original robot assets are preserved.

New assets generated with the built-in imagegen tool and optimized as transparent WebP:
- public/images/robot-controller.webp (900 px wide, approximately 95 KB)
- public/images/people-drone.webp (640 x 292, approximately 40 KB)

Drone boundary/size: .people-drone-flight-area and .people-drone-position in public/css/smart-people.css. Flight keyframes and timing.fly: public/js/people-robot-intro.js.

### Drone final edit prompt

Edit the attached drone photo only: remove the white background and all ground shadow completely to genuine transparent alpha. Preserve the exact dark grey quadcopter, front camera gimbal, four unfolded arms, landing legs, subtle gold arm stripes and original forward-facing slightly overhead camera perspective. Preserve realistic photographed materials and original silhouette. Keep the whole drone in frame. No redesign, no additional props, no backdrop, no text added. This is a transparent drone sprite for an existing website animation.

### Robot final edit prompt

Edit this robot cutout. Change ONLY the arms and hands so this same friendly white, metallic blue and gold robot is naturally holding a small dark graphite two-stick drone remote controller with BOTH hands in front of its upper waist, below the glowing circular chest light. Bend elbows inward naturally. Add two small antennae and a subtle cyan status light to the remote. Preserve the robot's exact original head, cyan smiling eyes, circular chest, feet, standing position, front-facing orientation, proportions, size in canvas and blue/gold/white materials. Feet and legs must stay in exactly the same positions because the image will be used as an articulated walking sprite. Hands visibly wrap around remote sides. Do not put any object near the face. No drone in this image. Keep genuine transparent background, no ground shadow, no text, entire robot in frame, same framing and aspect ratio as input.

Browser verification: Domains navigation, peek/walk/fly/blink phases, automatic exit, working indicator search, re-entry, Escape, 320/390 px mobile layouts, reduced motion, no-JavaScript rendering and missing-drone fallback.

The perimeter is calculated from the full-screen flight area and drone dimensions; ResizeObserver updates the route if the viewport changes and is disconnected during cleanup.
