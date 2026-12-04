#!/usr/bin/env node
/**
 * Minify public CSS/JS and rewrite view references to the hashed .min files.
 * Run after changing public/css or public/js:
 *   npm run build:assets
 */
import { readFile, writeFile, readdir, stat } from 'node:fs/promises';
import { createHash } from 'node:crypto';
import { join, relative } from 'node:path';
import { build } from 'esbuild';

const root = process.cwd();
const files = [
    'public/css/styles.css',
    'public/css/pages.css',
    'public/css/admin.css',
    'public/css/admin-mobile.css',
    'public/js/app.js',
    'public/js/site.js',
    'public/js/pages.js',
    'public/js/fallback.js',
    'public/js/sanitize.js',
    'public/js/admin.js',
    'public/js/admin-utils.js',
    'public/js/admin-login.js',
];

const assets = new Map();

for (const source of files) {
    const out = source.replace(/\.(css|js)$/, '.min.$1');
    await build({
        entryPoints: [source],
        outfile: out,
        minify: true,
        logLevel: 'warning',
    });
    const bytes = await readFile(out);
    const hash = createHash('sha256').update(bytes).digest('hex').slice(0, 10);
    const name = source.split('/').pop();
    assets.set(name, { out: out.split('/').pop(), hash });
    console.log(`${source} -> ${out} (${bytes.length}B, v=${hash})`);
}

async function walk(dir) {
    const out = [];
    for (const entry of await readdir(dir)) {
        const path = join(dir, entry);
        const info = await stat(path);
        if (info.isDirectory()) out.push(...await walk(path));
        else if (path.endsWith('.blade.php')) out.push(path);
    }
    return out;
}

const views = [...await walk(join(root, 'resources/views/pages')), ...await walk(join(root, 'resources/views/admin'))];
const pattern = /((?:\.\.\/)?(?:css|js)\/)([a-z0-9-]+?)(?:\.min)?\.(css|js)(\?v=[0-9a-f]+)?/g;
let changed = 0;

for (const view of views) {
    const before = await readFile(view, 'utf8');
    const after = before.replace(pattern, (match, prefix, name, ext) => {
        const asset = assets.get(`${name}.${ext}`);
        return asset ? `${prefix}${asset.out}?v=${asset.hash}` : match;
    });
    if (after !== before) {
        await writeFile(view, after);
        changed++;
    }
}

console.log(`Updated ${changed} view file(s).`);
