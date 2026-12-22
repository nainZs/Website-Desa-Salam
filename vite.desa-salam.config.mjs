import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
export default defineConfig({plugins:[laravel({input:['resources/js/desa-salam/app.js','resources/js/desa-salam/cms.js','resources/css/desa-salam/theme-public.css','resources/css/desa-salam/theme-admin.css'],refresh:['resources/views/desa-salam/**','resources/data/*.json']})]});
