import { defineConfig } from 'vite';
export default defineConfig({
 publicDir:false,
 build:{outDir:'public/js/environment-intro',emptyOutDir:true,
  rollupOptions:{preserveEntrySignatures:'strict',input:'resources/js/environment-intro/scene.js',
   output:{entryFileNames:'environment-intro.js',chunkFileNames:'[name]-[hash].js'}}}
});
