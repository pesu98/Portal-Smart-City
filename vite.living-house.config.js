import { defineConfig } from 'vite';
// Independent bundle for Smart Living; the existing car bundle stays untouched.
export default defineConfig({
    publicDir:false,
    build:{
        outDir:'public/js/living-house', emptyOutDir:true,
        rollupOptions:{
            preserveEntrySignatures:'strict', input:'resources/js/living-house/scene.js',
            output:{entryFileNames:'living-house.js',chunkFileNames:'[name]-[hash].js'},
        },
    },
});
