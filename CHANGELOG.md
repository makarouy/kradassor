# CHANGELOG – ក្រដាសស (kradassor.com)

រាល់ការ Update ដែល deploy ទៅ kradassor.com ត្រូវបានកត់ត្រានៅទីនេះ។ ការ Update ថ្មីនៅខាងលើគេ។
ប្រភេទ: ✨ បន្ថែមថ្មី · 🔧 កែលម្អ · 🐛 ជួសជុល · 🔒 សុវត្ថិភាព · ⚙️ ប្រព័ន្ធ/Server

---

## v1.7.7 — 2026-12-17 · Bing SEO fixes
### 🐞 Fixed (Bing Webmaster Tools → URL Inspection)
- **More than one h1 tag (4)**: the site name in the header of each section used `<h1>`. It is now `<strong class="bh1">` with the same look, and the homepage's main heading («បង្កើត … ក្នុងរយៈពេលប៉ុន្មាននាទី») is the page's single `<h1>`.
- **Meta description too long (169 characters)**: shortened to 150 characters (same meaning) in the description, Open Graph, Twitter and structured data.
### ℹ️ Left as is
- **HTML size is too long** (notice only): about 200 KB of the 242 KB page is CSS kept inside the page so the first screen paints without waiting for another file. Sent compressed (gzip), so visitors download far less.

## v1.7.6 — 2026-12-17 · Bing Webmaster Tools
### ✨ Added
- `BingSiteAuth.xml` at the site root, so Bing Webmaster Tools can verify ownership of kradassor.com (deployed by `.cpanel.yml`).

## v1.7.5 — 2026-12-17 · Search Console fix
### 🐞 Fixed
- Removed a leftover `<link rel="artifact-thumbnail" href="thumb.jpg">` tag from the page head. `thumb.jpg` does not exist on the website, so Google reported it as **Not found (404)**. The build script (`split.py`) now strips this tag on every build.
### ℹ️ Not a bug
- **Page with redirect** in Search Console = `http://` and `www.` addresses that correctly redirect (301) to `https://kradassor.com/`. This is expected; nothing to fix.

## Telegram content — 2026-12-16 (website unchanged, still v1.7.4)
### ⚙️ Telegram auto-posts
- Added 14 «Create a CV for free» videos (`telegram/media/s2v1–14`), posted daily at 19:00 from 20 Dec 2026 to 2 Jan 2027 (`telegram/queue.json`).
- Removed already-posted media (`launch.mp4`, `launch_cover.jpg`, `d1–d3`) to save disk space on the server. Their queue entries stay; they are marked as sent and are not posted again.
- Telegram media lives only in `~/repositories`, never in `public_html`, so it does not affect website speed.

## v1.7.4 — 2026-12-13
### Changed (Google live test of v1.7.3: CLS 0 but largest paint 4.3 s, Performance 83)
- Hero no longer waits for the fonts (back to v1.7.2 behaviour, which scored 96 with largest paint 1.2 s). In Google's test only the glow caused the layout shift, so only the glow fix is kept (fixed top and height).
- App code starts after the page `load` event plus one painted frame, so it never counts toward the first-screen timing.
### Fixed
- iPhone / iPad: tapping Download opened the PDF in Safari instead of saving it. Downloads now open the iOS share sheet (Save to Files, Print, Telegram…). If Safari needs one more tap after a long PDF build, a small "Your file is ready → Save or share" box appears (Khmer / English). Computers and Android download as before. The page stays open, so the thank-you / donation popup shows after the file is saved.

## v1.7.3 — 2026-12-13
### Layout shift (Google live test v1.7.2: 96 / 100 / 100 / 100, CLS 0.093)
- Hero glow has a fixed top and height, so it never moves when the hero changes size.
- Hero text and picture stay hidden until the Khmer and Latin UI fonts are loaded (max 3 s), so text never re-wraps on screen. No-JS visitors see it at once.
- Simulated slow 4G + slow phone: first paint 0.6 s, hero ready 1.4 s, CLS 0.0001 (was 0.26).

## v1.7.2 — 2026-12-13
### Fixed
- v1.7.1 shipped the font preloads without the `@font-face` rules, so the self-hosted Archivo / Kantumruy Pro were not used (pages fell back to system fonts). Rules restored; both fonts load from `/fonts/`.
### Speed
- The app code now starts downloading once the fonts are in (max 2.5 s wait), so the big heading is final before the code arrives. Largest paint 2.4–2.6 s in every local run (was up to 5.3 s).

## v1.7.1 — 2026-12-13
### Speed (after Google's live test of v1.7.0: first paint 1.2 s, but largest paint 4.0 s and CLS 0.088)
- UI fonts Archivo + Kantumruy Pro are now hosted on kradassor.com (`/fonts/`, from Fontsource, SIL Open Font License) and preloaded, instead of coming late from Google Fonts. The big heading no longer re-draws late.
- Hero glow anchored to a fixed top, so a font change cannot move it (CLS 0).
- Spectral and Noto Serif Khmer (CV document fonts) still load from Google Fonts, after the first screen.
### Accessibility
- Home-page CV showcase rotates only designs whose header text passes contrast with the default red (Creative, Timeline, Center band and Pastel left out of the rotation; the templates themselves are unchanged).
### Server
- `.cpanel.yml` copies `fonts/`; `.htaccess` gives fonts a 30-day cache.

## v1.7.0 — 2026-12-12
### Speed (mobile Lighthouse 66–68 → 90–95 on the same test machine)
- Program code moved out of index.html into `app.<hash>.js` (built by `split.py`). It loads after the first screen is painted; the PDF libraries load after it.
- Start-up render split into short steps (no single 500 ms task).
- Elements already on screen skip the fade-in, so the first screen is complete at first paint.
- Server: `app.<hash>.js` is pre-compressed at deploy (`.cpanel.yml`) and served gzip with a 1-year cache (`.htaccess`).
- First paint 3.4 s → 1.0 s; largest paint 3.7–4.1 s → 1.1–1.7 s (simulated slow 4G).
### Accessibility (91 → 100)
- Cookie banner has an accessible name.
- Small grey CV text #777 → #666 (contrast 4.5:1+), also on the employers proposal.
- Footer and mobile-menu headings h4 → h3 (correct heading order).
### Fixed
- Letter gallery in German/Russian: long template names made the page wider than the phone screen. Names now wrap.
### Tested
- 17 languages × mobile/desktop × 16 pages: no errors, no overflow. All 7 document types download as PDF (km, en).

## v1.6.3 — 2026-12-12
### Removed
- `.github/workflows/deploy-cpanel.yml` (unused FTP workflow; deploy is via cPanel Git + cron). No change to the website itself.

## [1.6.2] – 2026-12-12 · Google Tag Manager ថ្មី
Commit: `b5a1a0d`
- 🔧 ប្តូរ Google Tag Manager ពី `GTM-5BZ32XRS` ទៅ `GTM-KV56JX9C` (container ដែលប្រើសម្រាប់ GA4) – Consent Mode ដដែល

## [1.6.1] – 2026-12-12 · Telegram ៧ ថ្ងៃ
Commit: `6dbd52f`
- ✨ កាលវិភាគផុស Telegram ៧ ថ្ងៃ (១៣–១៩ ធ្នូ ម៉ោង ១៩:០០): CV Intro, EP1–EP5, Clean White – វីដេអូ + Cover + Caption + ប៊ូតុង (`telegram/queue.json`, `telegram/media/d1–d7`)

## [1.6.0] – 2026-12-12 · Pinterest Pins
Commit: `e7e487c`
- ✨ Pin ៦៣៩ (1000×1500) សម្រាប់គំរូទាំងអស់: CV ១០០, លិខិត ៣៩, វិញ្ញាបនបត្រ ១០០, វិក្កយបត្រ ១០០, បង្កាន់ដៃ ១០០, កាតការងារ ១០០, លិខិតអញ្ជើញ ១០០ (`pins/img/`)
- ✨ RSS feed ៧ សម្រាប់ Pinterest auto-publish (`pins/feed-*.xml`), មួយ feed មួយ Board
- ✨ តំណផ្ទាល់ទៅគំរូ CV នីមួយៗ: `#cv/<ឈ្មោះគំរូ>`
- ⚙️ `.cpanel.yml` ចម្លងថត `pins/` ទៅ public_html

## [1.5.1] – 2026-12-12 · Pinterest
Commit: `ba9516b`
- ⚙️ បន្ថែម Pinterest site verification (`<meta name="p:domain_verify">`) ដើម្បី Claim kradassor.com លើ Pinterest Business

## [1.5.0] – 2026-12-12 · ទំព័រសម្រាប់ក្រុមហ៊ុន
Commit: `2a94d7a`, `0ee15cd`
- ✨ ទំព័រ **សម្រាប់ក្រុមហ៊ុន** (`#hire`): ហេតុអ្វីផុសលើក្រដាសស, ដំណើរការ ៣ ជំហាន, តម្លៃប្រចាំខែ ៤ កញ្ចប់ + Enterprise, ទម្រង់ស្នើសុំផុសការងារ (ផ្ញើតាម Messenger), KHQR
- ✨ **Proposal ភាពជាដៃគូ** ផ្លូវការ (៦ ផ្នែក, តារាងតម្លៃ, ប្រអប់ហត្ថលេខា) – ទាញយក/បោះពុម្ព PDF A4 ៣ ទំព័រ
- ✨ ទំព័រ **ការងារ** (`#jobs`): បញ្ជីការងារពីក្រុមហ៊ុនដៃគូ (ការងារពិសេសនៅខាងលើ, ការងារផុតកំណត់បាត់ដោយខ្លួនឯង)
- ✨ កាត «ក្រុមហ៊ុនកំពុងរកបុគ្គលិក?» នៅទំព័រដើម · តំណ «សម្រាប់ក្រុមហ៊ុន» និង «ការងារ» នៅ Footer
- 🔧 តម្លៃ: ឥតគិតថ្លៃ $0 · ចាប់ផ្តើម $5 · អាជីវកម្ម $12 · ដៃគូ $29 (៣០ ការផុស/ខែ) · Enterprise តាមការព្រមព្រៀង · បញ្ចុះ ២០% ប្រចាំឆ្នាំ
- 🐛 ផ្ទាំង Cookie និងប្រអប់ «ពិនិត្យ CV» ប្រើ ID ដូចគ្នា (`ckb`) ធ្វើឲ្យប្រអប់ CV ជាប់ខាងក្រោមអេក្រង់ និងអាចត្រូវជាន់ – ប្តូរ Cookie ទៅ `ckbar`
- 🐛 KHQR ពេលខ្លះមិនបង្ហាញលើទំព័រក្រុមហ៊ុន ពេលបើកលើកដំបូង
- 🐛 ភាសាអារ៉ាប់ (RTL): អត្ថបទអង់គ្លេសលើទំព័រក្រុមហ៊ុនបង្ហាញបញ្ច្រាស
- ✅ តេស្ត: ១៧ ភាសា × ទូរសព្ទ/កុំព្យូទ័រ, ទាញយក PDF ទាំង ៧ ប្រភេទឯកសារ, CLS 0.000

## [1.4.0] – 2026-12-12 · ល្បឿន (PageSpeed Mobile 55 → 71)
Commit: `1a85c9f`, `da04d18`, `7d2bb5d`, `b536444`
- ⚙️ បង្រួមទំព័រ (gzip) ពេល deploy: 1.55 MB → 524 KB
- 🔧 html2canvas / jsPDF load នៅពីក្រោយ (defer) · ពុម្ពអក្សរ Google Fonts មិនបិទការបង្ហាញ
- 🔧 អត្ថបទ Hero បង្ហាញភ្លាម (LCP 12.8s → 3.4s)
- 🐛 Layout shift (CLS 0.263): ដាក់អត្ថបទ Hero/Header ដែល JS បង្ហាញ ចូល HTML តាំងពីដំបូង (`bake.py`)

## [1.3.0] – 2026-12-12 · Telegram ផុសស្វ័យប្រវត្តិ
Commit: `101b930`, `576d343`, `63befef`, `c937ac6`
- ✨ តំណ Telegram `t.me/kradassor` នៅ Footer
- ⚙️ `telegram/post.php` + Cron រៀងរាល់ ៥ នាទី: ផុសពី `telegram/queue.json` (វីដេអូ/រូប + Caption + ប៊ូតុង)
- ✨ ប៊ូតុងលំនាំដើម `telegram/buttons.json`
- ✨ ប្រកាសស្វាគមន៍ + វីដេអូ Launch (ផុស 18:20)

## [1.2.0] – 2026-12-12 · វិភាគ និងលេខរាប់
Commit: `f7ffda2`, `e02e603`, `44715de`
- ✨ Google Tag Manager `GTM-5BZ32XRS` ជាមួយ Consent Mode (វិភាគតែពេលអ្នកចូលមើលយល់ព្រម)
- 🔧 ផ្ទាំង Cookie: ប៊ូតុងបិទ/បើក «ការវិភាគ», «តែចាំបាច់ប៉ុណ្ណោះ» · គោលការណ៍ឯកជនភាព ១៧ ភាសា
- ✨ លេខរាប់ «ឯកសារបានបង្កើត» ផ្ទាល់ខ្លួន (`count.php`, ទិន្នន័យក្រៅ public_html, ការពារការរាប់ដដែលៗ)
- 🐛 NGINX cache ធ្វើឲ្យលេខរាប់មិន update

## [1.1.0] – 2026-12-12 · KHQR
Commit: `3390790`, `6c691fe`
- ✨ KHQR ACLEDA (HENG MAKARA · KHR/USD) នៅផ្នែកគាំទ្រ · ឡូហ្គូក្រដាសសនៅកណ្តាល QR (ស្កេនបាន)
- 🔧 ទាញយករូប QR ជា `KradasSor_KHQR.png`

## [1.0.0] – 2026-12-12 · ដាក់ឲ្យប្រើជាផ្លូវការ
Commit: `d8fa0bc`, `9dd61e3`, `7deb1fa`, `adb2bc4`, `068d123`
- ⚙️ GitHub `makarouy/kradassor` → cPanel dpdatacenter (Git Version Control + `.cpanel.yml` + Cron ១៥ នាទី)
- 🔒 HTTPS (Let's Encrypt) · `.htaccess` បញ្ជូន http/www → https://kradassor.com
- ✨ គេហទំព័រពេញលេញ: CV ១០០ គំរូ, លិខិត, វិញ្ញាបនបត្រ, វិក្កយបត្រ/បង្កាន់ដៃ/កាតការងារ ១០០ គំរូនីមួយៗ, លិខិតអញ្ជើញ, ១៧ ភាសា, PWA

---

### របៀបកត់ត្រាពេល Update លើកក្រោយ
ពេល deploy នីមួយៗ បន្ថែមផ្នែកថ្មីនៅខាងលើ៖
```
## [x.y.z] – YYYY-MM-DD · ចំណងជើងខ្លី
Commit: `abc1234`
- ✨ / 🔧 / 🐛 / 🔒 / ⚙️ អ្វីដែលបានប្តូរ
```
