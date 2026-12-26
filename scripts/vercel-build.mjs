import { cpSync, mkdirSync, readFileSync, rmSync } from 'node:fs';

// Only publish browser assets. PHP, uploads and local Vite hot files stay out.
JSON.parse(readFileSync('public/build/manifest.json', 'utf8'));
rmSync('dist', { recursive: true, force: true });
mkdirSync('dist');
for (const name of ['account', 'build/assets', 'dar-areas', 'darrif', 'entry',
    'houses', 'images', 'recovery', 'signup', 'favicon.ico', 'robots.txt']) {
    cpSync('public/' + name, 'dist/' + name, {
        recursive: true,
        filter: path => !/\.php$|[/\\]\.[^/\\]+$/i.test(path),
    });
}
