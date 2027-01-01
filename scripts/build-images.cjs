// Usage : node scripts/build-images.cjs CHEMIN_TEMP (voir README)
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
const sharp = require(path.resolve(process.argv[2] || '.', 'node_modules/sharp'));

const root = path.resolve(__dirname, '..');
const assets = path.join(root, 'portfolio/assets');
const originals = path.join(assets, 'originals');
const margin = 50;
const variants = {};
const stats = {};
const outputs = new Set();
const files = fs.readdirSync(originals, { recursive: true })
    .filter(file => /\.(ico|png|jpe?g|webp|avif)$/i.test(file))
    .map(file => file.split(path.sep).join('/')).sort();

const statsDir = 'images/projects/xmb-stats/';
const statGroups = new Set(files.filter(file => file.startsWith(statsDir)).map(file => path.dirname(file)));

function layout(file) {
    if (file.startsWith(statsDir)) {
        return statGroups.size === 1
            ? { 480: 421, 740: 650, 1024: 900, desktop: 1118 }
            : { 465: 408, 740: 309, 1024: 434, desktop: 543 };
    }
    if (file.startsWith('images/projects/')) {
        const slots = file.startsWith('images/projects/Noa_chids-XMB.')
            ? { 400: 342, 480: 413, 700: 606, 940: 818, desktop: 598 }
            : { 400: 342, 480: 413, 740: 642, 1024: 421, desktop: 525 };
        return Object.fromEntries(Object.entries(slots).map(([key, px]) => [key, Math.ceil(px * 1.05)]));
    }
    if (file.startsWith('images/noa/noaribote2.')) return { 700: 417, 1260: 510, desktop: 424 };
    if (file.startsWith('images/noa/noaribote_signature.')) return { 680: 220, desktop: 280 };
    if (file.startsWith('images/movie/')) return { desktop: 220 };
    if (file.startsWith('images/logo/banners.')) return { desktop: 104 };
    if (file.startsWith('images/logo/')) return { 740: 36, desktop: 48 };
    if (file.startsWith('images/logo.')) return { 400: 28, desktop: 40 };
    if (file === 'siteweb.png') return { desktop: 1012 };
    return { desktop: null };
}

function qualityFor(file) {
    if (file.startsWith('images/projects/') || file === 'siteweb.png') return 68;
    if (file.startsWith('images/logo/')) return 60;
    if (file.endsWith('.ico') || file.startsWith('images/logo.') || file.includes('_signature.')) return 78;
    return 57;
}

async function convert(file) {
    const source = path.join(originals, file);
    if (file === 'images/logo.ico' && fs.readFileSync(source).equals(fs.readFileSync(path.join(originals, 'favicon.ico')))) return;
    const input = file.endsWith('.ico')
        ? execFileSync('ffmpeg', ['-v', 'error', '-i', source, '-frames:v', '1', '-f', 'image2pipe', '-c:v', 'png', '-'])
        : source;
    const image = sharp(input).autoOrient();
    const meta = await image.metadata();
    const { width, height } = meta.autoOrient;
    const name = file === 'images/logo.ico' ? 'images/logo-icon' : file.slice(0, -path.extname(file).length);
    const isStat = file.startsWith(statsDir);
    const byHeight = file.startsWith('images/movie/') || name === 'images/noa/noaribote2';
    const axis = byHeight ? 'height' : 'width';
    const quality = qualityFor(file);
    const sizes = layout(file);
    const encoded = new Map();

    async function encode(px, suffix = null) {
        if (isStat && px) px = Math.min(px, Math.ceil(360 * width / height));
        const size = px ? Math.min(px + margin, meta.autoOrient[axis]) : meta.autoOrient[axis];
        if (encoded.has(size)) return encoded.get(size);
        const output = name + (suffix ?? '-' + axis[0] + size) + '.avif';
        if (outputs.has(output)) throw new Error('Deux sources produisent le même fichier : ' + output);
        outputs.add(output);
        const dest = path.join(assets, output);
        fs.mkdirSync(path.dirname(dest), { recursive: true });
        const info = await image.clone().resize({ [axis]: size, withoutEnlargement: true })
            .avif({ quality, effort: 6 }).toFile(dest);
        console.log(output, info.width + 'x' + info.height, info.size);
        encoded.set(size, output);
        return output;
    }

    const fallback = await encode(sizes.desktop, '');
    const media = {};
    for (const [max, px] of Object.entries(sizes)) {
        if (max === 'desktop') continue;
        const output = await encode(px);
        media[max] = path.basename(output);
    }
    if (encoded.size > 1) variants[fallback] = media;
    if (isStat) {
        const key = path.basename(path.dirname(file));
        (stats[key] ??= []).push({ preview: fallback, full: await encode(null, '-full') });
    }
}

async function build() {
    for (const file of files) await convert(file);
    fs.writeFileSync(path.join(root, 'data/image-variants.json'), JSON.stringify({ variants, stats }, null, 2) + '\n');
}
build().catch(error => {
    console.error(error);
    process.exitCode = 1;
});
