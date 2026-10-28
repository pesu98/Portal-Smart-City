import { defineConfig } from 'vite';
export default defineConfig({
 publicDir:false,
 build:{outDir:'public/js/infrastructure-intro',emptyOutDir:true,
  rollupOptions:{preserveEntrySignatures:'strict',input:'resources/js/infrastructure-intro/scene.js',
   output:{entryFileNames:'infrastructure-intro.js',chunkFileNames:'[name]-[hash].js'}}}
});
