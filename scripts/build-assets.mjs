/**
 * Build frontend assets without Vite's native Rolldown binary.
 *
 * Smart App Control on this machine blocks unsigned native .node binaries, so
 * Vite 8 cannot run its Rolldown binding. Tailwind's compiler and scanner work
 * fine from Node, so this script compiles the CSS and writes a Vite-compatible
 * manifest at public/build/manifest.json that Laravel's @vite directive reads.
 *
 * Usage:
 *   node scripts/build-assets.mjs          # one-off production build
 *   node scripts/build-assets.mjs --watch  # rebuild when project files change
 */
import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { compile, optimize } from '@tailwindcss/node';
import { Scanner } from '@tailwindcss/oxide';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const buildDir = path.join(root, 'public', 'build');
const assetsDir = path.join(buildDir, 'assets');

const CSS_ENTRY = 'resources/css/app.css';
const JS_ENTRY = 'resources/js/app.js';

function shortHash(content) {
    return crypto.createHash('sha256').update(content).digest('hex').slice(0, 8);
}

async function buildCss() {
    const entryPath = path.join(root, CSS_ENTRY);
    const source = fs.readFileSync(entryPath, 'utf8');

    const compiler = await compile(source, {
        base: root,
        from: entryPath,
        onDependency() {},
    });

    const sources = (compiler.root === 'none'
        ? []
        : compiler.root === null
            ? [{ base: root, pattern: '**/*', negated: false }]
            : [{ ...compiler.root, negated: false }]
    ).concat(compiler.sources);

    const scanner = new Scanner({ sources });
    const candidates = scanner.scan();
    const css = compiler.build(candidates);

    try {
        return optimize(css, { minify: true }).code;
    } catch (error) {
        console.warn(`CSS optimization skipped: ${error.message}`);
        return css;
    }
}

function buildJs() {
    const entryPath = path.join(root, JS_ENTRY);

    return fs.existsSync(entryPath) ? fs.readFileSync(entryPath, 'utf8') : '';
}

function cleanDir(dir) {
    fs.rmSync(dir, { recursive: true, force: true });
    fs.mkdirSync(dir, { recursive: true });
}

async function build() {
    const startedAt = Date.now();

    const css = await buildCss();
    const js = buildJs();

    const cssFile = `assets/app-${shortHash(css)}.css`;
    const jsFile = `assets/app-${shortHash(js)}.js`;

    cleanDir(assetsDir);
    fs.writeFileSync(path.join(buildDir, cssFile), css);
    fs.writeFileSync(path.join(buildDir, jsFile), js);

    const manifest = {
        [CSS_ENTRY]: {
            file: cssFile,
            src: CSS_ENTRY,
            isEntry: true,
        },
        [JS_ENTRY]: {
            file: jsFile,
            src: JS_ENTRY,
            isEntry: true,
        },
    };

    fs.writeFileSync(
        path.join(buildDir, 'manifest.json'),
        `${JSON.stringify(manifest, null, 2)}\n`,
    );

    console.log(
        `Built ${cssFile} (${(Buffer.byteLength(css) / 1024).toFixed(1)} kB) and ${jsFile} in ${Date.now() - startedAt} ms`,
    );
}

if (process.argv.includes('--watch')) {
    let timer = null;
    let building = false;
    let pending = false;

    const rebuild = async () => {
        if (building) {
            pending = true;
            return;
        }

        building = true;

        try {
            await build();
        } catch (error) {
            console.error(`Build failed: ${error.message}`);
        } finally {
            building = false;

            if (pending) {
                pending = false;
                await rebuild();
            }
        }
    };

    await rebuild();

    for (const dir of ['resources', 'app', 'routes', 'database']) {
        const target = path.join(root, dir);

        if (!fs.existsSync(target)) {
            continue;
        }

        fs.watch(target, { recursive: true }, (_event, filename) => {
            if (filename && /^public[\\/]/.test(filename)) {
                return;
            }

            clearTimeout(timer);
            timer = setTimeout(rebuild, 150);
        });
    }

    console.log('Watching resources, app, routes and database for changes...');
} else {
    await build().catch((error) => {
        console.error(`Build failed: ${error.message}`);
        process.exitCode = 1;
    });
}
