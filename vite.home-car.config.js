import { defineConfig } from 'vite';
// Independent static bundle: the existing portal does not require a Vite dev server.
export default defineConfig({
 publicDir: false,
 build: {
  outDir: 'public/js/home-car',
  emptyOutDir: true,
  rollupOptions: {
   preserveEntrySignatures: 'strict',
   input: 'resources/js/home-car/entry.js',
   output: { entryFileNames: 'home-car.js', chunkFileNames: '[name]-[hash].js' },
  },
 },
});
