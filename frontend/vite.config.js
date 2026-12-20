import { defineConfig, loadEnv } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

// In development every /api, /storage and /sanctum request is forwarded to the Laravel
// backend (./serve.sh runs it on http://127.0.0.1:8000). In production VITE_API_URL
// points the app at the live Laravel site instead.
export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  const backend = env.VITE_DEV_BACKEND || 'http://127.0.0.1:8000'
  const proxy = { target: backend, changeOrigin: true }
  return {
    plugins: [react(), tailwindcss()],
    server: {
      port: 5173,
      proxy: { '/api': proxy, '/storage': proxy, '/broadcasting': proxy },
    },
  }
})
