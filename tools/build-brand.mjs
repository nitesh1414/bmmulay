/**
 * Build script for the B M Mulay & Co. brand assets (logo, icons, PWA icons, OG image).
 *
 * Run:  node tools/build-brand.mjs
 * Needs: npm i sharp   (dev-only; the website itself is plain PHP + MySQL)
 */
import sharp from 'sharp';
import fs from 'node:fs';
import path from 'node:path';

const ROOT = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const OUT = path.join(ROOT, 'assets/brand');
const RAW = path.join(ROOT, 'assets/img/raw');
fs.mkdirSync(OUT, { recursive: true });

const C = {
  navy: '#0A2540',
  navyDeep: '#071B31',
  teal: '#12504E',
  tealBright: '#157E78',
  gold: '#D9A94A',
  goldSoft: '#E7C176',
  cream: '#F6EFE1',
  creamSoft: '#FBF7F0',
};

/** The "M" monogram + gold baseline rule. viewBox 0..96 */
const monogram = (stroke = C.cream, accent = C.gold) => `
  <path d="M26 72 V36 L48 58 L70 36 V72" fill="none" stroke="${stroke}"
        stroke-width="8.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M26 82 H70" stroke="${accent}" stroke-width="3.5" stroke-linecap="round"/>`;

const markSvg = ({ size = 96, rounded = true, padding = 0 } = {}) => {
  const inner = 96 - padding * 2;
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 96 96">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="${C.tealBright}"/>
      <stop offset="0.55" stop-color="${C.teal}"/>
      <stop offset="1" stop-color="${C.navy}"/>
    </linearGradient>
    <linearGradient id="shine" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#ffffff" stop-opacity="0.16"/>
      <stop offset="0.5" stop-color="#ffffff" stop-opacity="0"/>
    </linearGradient>
  </defs>
  <g transform="translate(${padding},${padding}) scale(${inner / 96})">
    <rect width="96" height="96" rx="${rounded ? 24 : 0}" fill="url(#g)"/>
    <rect width="96" height="96" rx="${rounded ? 24 : 0}" fill="url(#shine)"/>
    ${monogram()}
  </g>
</svg>`;
};

/** Horizontal lockup: mark + wordmark. Used in header on light backgrounds. */
const lockupSvg = ({ inverse = false, width = 520 } = {}) => {
  const nameCol = inverse ? C.cream : C.navy;
  const subCol = inverse ? '#9FC0CF' : '#5B7186';
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${Math.round(width * 0.26)}"
     viewBox="0 0 520 135">
  <defs>
    <linearGradient id="mg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="${C.tealBright}"/>
      <stop offset="0.55" stop-color="${C.teal}"/>
      <stop offset="1" stop-color="${C.navy}"/>
    </linearGradient>
  </defs>
  <g transform="translate(0,15)">
    <rect width="108" height="108" rx="27" fill="url(#mg)"/>
    <g transform="scale(1.125)">${monogram()}</g>
  </g>
  <text x="132" y="60" font-family="Manrope" font-weight="800" font-size="40"
        letter-spacing="1.6" fill="${nameCol}">B M MULAY <tspan fill="${C.gold}">&amp; CO.</tspan></text>
  <text x="134" y="94" font-family="Manrope" font-weight="600" font-size="15.5"
        letter-spacing="4.6" fill="${subCol}">CHARTERED ACCOUNTANTS</text>
</svg>`;
};

/** Stacked lockup for social avatars / print. */
const stackedSvg = ({ inverse = false } = {}) => {
  const nameCol = inverse ? C.cream : C.navy;
  const subCol = inverse ? '#9FC0CF' : '#5B7186';
  return `<svg xmlns="http://www.w3.org/2000/svg" width="640" height="520" viewBox="0 0 640 520">
  <defs><linearGradient id="mg2" x1="0" y1="0" x2="1" y2="1">
    <stop offset="0" stop-color="${C.tealBright}"/><stop offset="0.55" stop-color="${C.teal}"/>
    <stop offset="1" stop-color="${C.navy}"/></linearGradient></defs>
  <g transform="translate(220,20) scale(2.08)">
    <rect width="96" height="96" rx="24" fill="url(#mg2)"/>${monogram()}
  </g>
  <text x="320" y="322" text-anchor="middle" font-family="Manrope" font-weight="800"
        font-size="62" letter-spacing="3" fill="${nameCol}">B M MULAY <tspan fill="${C.gold}">&amp; CO.</tspan></text>
  <text x="320" y="372" text-anchor="middle" font-family="Manrope" font-weight="600"
        font-size="20" letter-spacing="7" fill="${subCol}">CHARTERED ACCOUNTANTS</text>
  <rect x="270" y="404" width="100" height="3" rx="1.5" fill="${C.gold}" opacity="0.75"/>
</svg>`;
};

const svgTo = async (svg, file, size) => {
  let img = sharp(Buffer.from(svg));
  if (size) img = img.resize(size);
  await img.png({ compressionLevel: 9 }).toFile(path.join(OUT, file));
  console.log('  •', file);
};

// ---------------------------------------------------------------------------
fs.writeFileSync(path.join(OUT, 'logo-mark.svg'), markSvg());
fs.writeFileSync(path.join(OUT, 'logo-lockup.svg'), lockupSvg());
fs.writeFileSync(path.join(OUT, 'logo-lockup-inverse.svg'), lockupSvg({ inverse: true }));
fs.writeFileSync(path.join(OUT, 'logo-stacked.svg'), stackedSvg());
fs.writeFileSync(path.join(OUT, 'logo-stacked-inverse.svg'), stackedSvg({ inverse: true }));
console.log('  • svg sources');

await svgTo(markSvg({ size: 512 }), 'logo-mark-512.png');
await svgTo(markSvg({ size: 192 }), 'logo-mark-192.png');
await svgTo(lockupSvg({ width: 1040 }), 'logo-lockup.png');
await svgTo(lockupSvg({ width: 1040, inverse: true }), 'logo-lockup-inverse.png');
await svgTo(stackedSvg(), 'logo-stacked.png');
await svgTo(stackedSvg({ inverse: true }), 'logo-stacked-inverse.png');

// Favicons ------------------------------------------------------------------
for (const s of [16, 32, 48]) await svgTo(markSvg({ size: s }), `favicon-${s}.png`);
await svgTo(markSvg({ size: 180 }), 'apple-touch-icon-180.png');
await svgTo(markSvg({ size: 512 }), 'icon-512.png');
await svgTo(markSvg({ size: 192 }), 'icon-192.png');
// maskable needs a full-bleed square with a generous safe zone
await svgTo(markSvg({ size: 512, rounded: false, padding: 62 }), 'icon-maskable-512.png');
await svgTo(markSvg({ size: 1024, rounded: false }), 'icon-1024.png');

// favicon.ico (PNG-in-ICO, supported by every current browser) -----------------
const icoSources = [16, 32, 48];
const pngs = await Promise.all(
  icoSources.map((s) => sharp(Buffer.from(markSvg({ size: s }))).png().toBuffer())
);
const parts = [];
let offset = 6 + 16 * pngs.length;
const header = Buffer.alloc(6);
header.writeUInt16LE(0, 0);
header.writeUInt16LE(1, 2);
header.writeUInt16LE(pngs.length, 4);
parts.push(header);
pngs.forEach((buf, i) => {
  const dir = Buffer.alloc(16);
  dir.writeUInt8(icoSources[i] >= 256 ? 0 : icoSources[i], 0);
  dir.writeUInt8(icoSources[i] >= 256 ? 0 : icoSources[i], 1);
  dir.writeUInt8(0, 2);
  dir.writeUInt8(0, 3);
  dir.writeUInt16LE(1, 4);
  dir.writeUInt16LE(32, 6);
  dir.writeUInt32LE(buf.length, 8);
  dir.writeUInt32LE(offset, 12);
  offset += buf.length;
  parts.push(dir);
});
parts.push(...pngs);
fs.writeFileSync(path.join(ROOT, 'favicon.ico'), Buffer.concat(parts));
console.log('  • favicon.ico');

// Open Graph / social share image -------------------------------------------
const W = 1200;
const H = 630;
const ogBase = `<svg xmlns="http://www.w3.org/2000/svg" width="${W}" height="${H}" viewBox="0 0 ${W} ${H}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="${C.teal}"/><stop offset="0.6" stop-color="${C.navy}"/>
      <stop offset="1" stop-color="${C.navyDeep}"/>
    </linearGradient>
    <linearGradient id="fade" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="${C.navy}" stop-opacity="1"/>
      <stop offset="0.35" stop-color="${C.navy}" stop-opacity="0.75"/>
      <stop offset="1" stop-color="${C.navy}" stop-opacity="0.25"/>
    </linearGradient>
  </defs>
  <rect width="${W}" height="${H}" fill="url(#bg)"/>
</svg>`;

const ogHero = await sharp(path.join(RAW, 'office.png'))
  .resize(W, H, { position: 'centre', fit: 'cover' })
  .png()
  .toBuffer();

const ogText = `<svg xmlns="http://www.w3.org/2000/svg" width="${W}" height="${H}">
  <g transform="translate(72,78) scale(0.86)">
    <rect width="96" height="96" rx="24" fill="${C.tealBright}" opacity="0.25"/>
    <rect width="96" height="96" rx="24" fill="none" stroke="${C.gold}" stroke-opacity="0.5" stroke-width="2"/>
    ${monogram()}
  </g>
  <text x="72" y="300" font-family="Playfair Display" font-weight="700" font-size="74" fill="${C.cream}">Tax, GST &amp; appeals</text>
  <text x="72" y="384" font-family="Playfair Display" font-weight="700" font-size="74" fill="${C.goldSoft}">handled with care.</text>
  <text x="74" y="452" font-family="Manrope" font-weight="500" font-size="27" fill="#CBDCE6">Chartered Accountants · Nagpur, Maharashtra</text>
  <rect x="72" y="492" width="86" height="3" rx="1.5" fill="${C.gold}"/>
  <text x="72" y="556" font-family="Manrope" font-weight="800" font-size="30" letter-spacing="1.2" fill="${C.cream}">B M MULAY <tspan fill="${C.gold}">&amp; CO.</tspan></text>
</svg>`;

await sharp(Buffer.from(ogBase))
  .composite([
    { input: ogHero, left: 0, top: 0 },
    { input: Buffer.from(`<svg width="${W}" height="${H}"><defs><linearGradient id="l" x1="0" y1="0" x2="1" y2="0">
        <stop offset="0" stop-color="${C.navy}" stop-opacity="0.97"/>
        <stop offset="0.42" stop-color="${C.navy}" stop-opacity="0.88"/>
        <stop offset="0.72" stop-color="${C.teal}" stop-opacity="0.30"/>
        <stop offset="1" stop-color="${C.navyDeep}" stop-opacity="0.18"/></linearGradient>
        <linearGradient id="v" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0.7" stop-color="${C.navyDeep}" stop-opacity="0"/>
        <stop offset="1" stop-color="${C.navyDeep}" stop-opacity="0.45"/></linearGradient></defs>
        <rect width="${W}" height="${H}" fill="url(#l)"/>
        <rect width="${W}" height="${H}" fill="url(#v)"/></svg>`), left: 0, top: 0 },
    { input: Buffer.from(ogText), left: 0, top: 0 },
  ])
  .jpeg({ quality: 90, mozjpeg: true })
  .toFile(path.join(ROOT, 'assets/img/og-default.jpg'));
console.log('  • assets/img/og-default.jpg');

// Social avatar ---------------------------------------------------------------
await sharp(Buffer.from(markSvg({ size: 800, rounded: false })))
  .png()
  .toFile(path.join(OUT, 'avatar-800.png'));
console.log('  • avatar-800.png');
console.log('Brand assets written to', path.relative(ROOT, OUT));
