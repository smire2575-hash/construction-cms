import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  server: {
    host: '127.0.0.1',
    port: 5174,
    strictPort: true,
    // /api -> PHP backend (php -S 127.0.0.1:8000 backend-php/index.php)
    proxy: { '/api': { target: 'http://127.0.0.1:8000', changeOrigin: true } }
  }
});
