import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  // Relative paths so JS/CSS load inside Capacitor WebView (fixes white screen).
  base: './',
  server: {
    host: true,
    port: 5173,
  },
});
