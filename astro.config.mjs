import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';
import { cpSync } from 'node:fs';

cpSync('node_modules/decap-cms/dist', 'public/admin/vendor', {
  recursive: true,
  filter: path => path.endsWith('/dist') || /decap-cms\.js(\.LICENSE\.txt)?$|\.wasm$/.test(path),
});

export default defineConfig({
  site: 'https://vishnushettigar.com',
  trailingSlash: 'always',
  integrations: [sitemap()],
});
