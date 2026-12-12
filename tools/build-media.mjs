/**
 * Image pipeline: turns the master PNGs in assets/img/raw into optimised
 * WebP files (plus a JPG for social previews) inside assets/img.
 *
 * Run: node tools/build-media.mjs
 */
import sharp from 'sharp';
import fs from 'node:fs';
import path from 'node:path';

const ROOT = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const RAW = path.join(ROOT, 'assets/img/raw');
const OUT = path.join(ROOT, 'assets/img');

const jobs = [
  // file                   out name        widths            crop
  ['hero.png',              'hero',          [800, 1400],      { w: 16, h: 10 }],
  ['office.png',            'office',        [700, 1200],      { w: 3, h: 2 }],
  ['team.png',              'team',          [900],            { w: 16, h: 9 }],
  ['blog-itr.png',          'blog/itr',      [640, 1200],      { w: 16, h: 9 }],
  ['blog-gst.png',          'blog/gst',      [640, 1200],      { w: 16, h: 9 }],
  ['blog-notice.png',       'blog/notice',   [640, 1200],      { w: 16, h: 9 }],
  ['blog-planning.png',     'blog/planning', [640, 1200],      { w: 16, h: 9 }],
  ['blog-startup.png',      'blog/startup',  [640, 1200],      { w: 16, h: 9 }],
  ['blog-gst2.png',         'blog/gst2',     [640, 1200],      { w: 16, h: 9 }],
  ['blog-audit.png',        'blog/audit',    [640, 1200],      { w: 16, h: 9 }],
  ['blog-freelancer.png',   'blog/freelancer', [640, 1200],    { w: 16, h: 9 }],
  ['blog-payroll.png',      'blog/payroll',  [640, 1200],      { w: 16, h: 9 }],
];

const dirs = new Set();
let made = 0;

for (const [file, outName, widths, crop] of jobs) {
  const src = path.join(RAW, file);
  if (!fs.existsSync(src)) {
    console.log('  ! missing', file);
    continue;
  }
  fs.mkdirSync(path.dirname(path.join(OUT, outName)), { recursive: true });
  for (const width of widths) {
    const height = Math.round((width * crop.h) / crop.w);
    const dest = path.join(OUT, `${outName}-${width}.webp`);
    await sharp(src)
      .resize(width, height, { fit: 'cover', position: 'attention' })
      .webp({ quality: 80, effort: 5, smartSubsample: true })
      .toFile(dest);
    const kb = Math.round(fs.statSync(dest).size / 1024);
    console.log(`  • ${path.relative(ROOT, dest)} (${width}×${height}, ${kb} KB)`);
    made++;
  }
  // 1200px JPG copy for og:image fallbacks
  const widest = widths[widths.length - 1];
  const jpg = path.join(OUT, `${outName}-${widest}.jpg`);
  await sharp(src)
    .resize(widest, Math.round((widest * crop.h) / crop.w), { fit: 'cover', position: 'attention' })
    .jpeg({ quality: 82, mozjpeg: true })
    .toFile(jpg);
  made++;
}

// Avatar placeholders for team + testimonials (typographic, no stock faces)
const avatars = [
  ['BM', ['#12504E', '#0A2540']],
  ['SM', ['#157E78', '#12504E']],
  ['RK', ['#0A2540', '#1B3B5B']],
  ['AP', ['#8A6A2B', '#5C4520']],
  ['DP', ['#2C5A6B', '#0A2540']],
  ['VT', ['#5B4B8A', '#2A2350']],
];
for (const [initials, [from, to]] of avatars) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="240" height="240" viewBox="0 0 240 240">
    <defs><linearGradient id="a" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="${from}"/><stop offset="1" stop-color="${to}"/></linearGradient></defs>
    <rect width="240" height="240" rx="120" fill="url(#a)"/>
    <text x="120" y="152" text-anchor="middle" font-family="Manrope" font-weight="700"
          font-size="86" letter-spacing="2" fill="#F6EFE1">${initials}</text>
    <circle cx="120" cy="120" r="112" fill="none" stroke="#D9A94A" stroke-opacity="0.35" stroke-width="2"/>
  </svg>`;
  const dest = path.join(OUT, 'team', `avatar-${initials.toLowerCase()}.webp`);
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  await sharp(Buffer.from(svg)).webp({ quality: 90 }).toFile(dest);
  made++;
}
console.log(`  • ${avatars.length} avatars`);
// Small blurred placeholder for lazy-loaded blog covers
const placeholder = `<svg xmlns="http://www.w3.org/2000/svg" width="64" height="36" viewBox="0 0 64 36">
  <defs><linearGradient id="p" x1="0" y1="0" x2="1" y2="1">
    <stop offset="0" stop-color="#12504E"/><stop offset="1" stop-color="#0A2540"/></linearGradient></defs>
  <rect width="64" height="36" fill="url(#p)"/>
  <path d="M8 28 V10 L24 24 L40 10 V28" fill="none" stroke="#F6EFE1" stroke-opacity="0.5" stroke-width="4" stroke-linejoin="round"/>
</svg>`;
fs.mkdirSync(path.join(OUT, 'blog'), { recursive: true });
await sharp(Buffer.from(placeholder)).webp({ quality: 70 }).toFile(path.join(OUT, 'blog', 'placeholder.webp'));
await sharp(Buffer.from(placeholder)).jpeg({ quality: 70 }).toFile(path.join(OUT, 'blog', 'placeholder.jpg'));
console.log('  • assets/img/blog/placeholder.webp (blurred cover placeholder)');
made += 2;

console.log(`Done — ${made} files written.`);
