import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import { VitePWA } from 'vite-plugin-pwa'

export default defineConfig({
  plugins: [
    vue(),
    VitePWA({
      registerType: 'autoUpdate',
      workbox: {
        globPatterns: ['**/*.{js,css,html,ico,png,svg}'],
        runtimeCaching: [{
          urlPattern: /\/wp-json\/darsni\/v1\/(cours|exercices)/,
          handler: 'CacheFirst',
          options: { cacheName: 'darsni-api', expiration: { maxAgeSeconds: 86400 } }
        }]
      },
      manifest: {
        name: 'Darsni دارسني',
        short_name: 'Darsni',
        description: 'Soutien scolaire pour élèves marocains',
        theme_color: '#185FA5',
        lang: 'fr-MA',
        icons: [{ src: '/icon-192.png', sizes: '192x192', type: 'image/png' }]
      }
    })
  ],
  build: {
    manifest: true,
    outDir: '../dist',
    emptyOutDir: true
  },
  server: {
    proxy: {
      '/wp-json': 'http://localhost'
    }
  }
})