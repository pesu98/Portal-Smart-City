import { build } from 'vite';
import { mkdir, copyFile } from 'node:fs/promises';
await mkdir('public/vendor/draco', { recursive: true });
for (const file of ['draco_wasm_wrapper.js', 'draco_decoder.wasm', 'draco_decoder.js']) {
 await copyFile(`node_modules/three/examples/jsm/libs/draco/gltf/${file}`, `public/vendor/draco/${file}`);
}
await copyFile('node_modules/three/LICENSE', 'public/vendor/draco/THREE-LICENSE.txt');
await build({ configFile: 'vite.home-car.config.js' });
