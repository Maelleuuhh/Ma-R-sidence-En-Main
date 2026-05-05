import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";

// https://vite.dev/config/
// export default defineConfig({
//   plugins: [vue()],
// })

export default defineConfig({
  server: {
    port: 5173,
    proxy: {
    '/api': {
        target: 'http://localhost/MRM/api/public',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/api/, ''),
        cookieDomainRewrite: {
            "localhost": "localhost" // réécrit le domaine du cookie
        },
        cookiePathRewrite: {
            "/MRM/api/public": "/" // réécrit le path du cookie
        },
        secure: false,
    }
}
  },
  plugins: [vue()],
});