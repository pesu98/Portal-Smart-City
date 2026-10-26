import { defineConfig } from 'vite';
export default defineConfig({
 publicDir:false,
 build:{outDir:'public/js/governance-logo',emptyOutDir:true,
  rollupOptions:{preserveEntrySignatures:'strict',input:'resources/js/governance-logo/scene.js',output:{entryFileNames:'governance-logo.js',chunkFileNames:'[name]-[hash].js'}},
 },
});
