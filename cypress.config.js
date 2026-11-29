import { defineConfig } from 'cypress';

export default defineConfig({
  e2e: {
    baseUrl: 'http://clinica-api.test',
    supportFile: false,
    video: false,
    viewportWidth: 1280,
    viewportHeight: 800,
  },
});
