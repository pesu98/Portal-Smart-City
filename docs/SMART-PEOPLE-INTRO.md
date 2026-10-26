# Smart People robot introduction

The intro uses a transparent cutout of public/images/robot.jpg, articulated with clipped image layers and the browser Web Animations API. It is a 2D puppet, not a 3D model. The original JPG is preserved.

## Files and controls

- resources/views/pages/smart-people.blade.php: dialog, image layers and initialization/cleanup.
- public/css/smart-people.css: responsive size (.people-robot-anchor), placement, joint masks and labels below the robot.
- public/js/people-robot-intro.js: timing in milliseconds (peek 600, walk 1200, blink 900, exit 300), travel positions, joint rotation and two eye blinks after walking.
- public/images/robot-cutout.png: transparent image generated with the built-in image_gen tool.

Reuses domain-intro-background.js and its blurred, inert Domains preview. Escape, reduced motion, missing asset/module and removal all release the page. No build or migration is required.

Preview: open Domains and select Smart People. Direct visits to /smart-people also play the intro. Animation plays once per entry.

## Asset generation prompt

Use case: background-extraction. Edit target: provided robot.jpg. Create a clean transparent-background cutout of this EXACT full-body friendly glossy 3D robot. Preserve its front-facing pose and proportions, happy cyan curved eyes on black round screen, white shell, gold rings, blue metal joints and hands and blue shoes. Preserve every limb, fingers and feet, no cropping. Remove ONLY the white/gray background, floor and any ground shadow. Actual alpha transparency, no checkerboard baked in. Keep the robot upright with both arms down and slightly away from torso as in input, both feet visible separated. Center the complete robot with small clear transparent padding around it. No new props, no text, no redesign. This cutout will be articulated with CSS for walking and waving.

The intro has no visible Skip button. It completes automatically; Escape, reduced motion and loading-failure recovery remain available.
