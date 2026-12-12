# ក្រដាសស · KradasSor

Free online maker for CVs, letters, certificates, invoices, receipts, business cards and invitations — 17 languages, PDF/PNG download, no sign-up.

🌐 **https://kradassor.com**

## Files
| File | Purpose |
|---|---|
| `index.html` | The whole site (single file) |
| `CNAME` | Custom domain for GitHub Pages (`kradassor.com`) |
| `manifest.webmanifest`, `sw.js`, `icon-*.png`, `apple-touch-icon.png` | Installable app (PWA) |
| `og-image.jpg` | Preview image for Facebook / Telegram / X |
| `sitemap.xml`, `robots.txt` | SEO for all 17 languages |
| `404.html` | Sends unknown addresses back to the home page |
| `.nojekyll` | Serve files as-is on GitHub Pages |

## Hosting on cPanel (dpdatacenter.com) — automatic
1. In cPanel > **FTP Accounts**, use (or create) an FTP account that can reach `public_html`.
2. In this GitHub repo: **Settings > Secrets and variables > Actions** → add `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`.
3. Every push to `main` uploads the changed files to `public_html` (see the **Actions** tab). Edit on GitHub only — files changed directly in cPanel are overwritten on the next push.
4. Point the domain's DNS to the cPanel server (not to GitHub Pages).

Alternative: cPanel > **Git Version Control** → clone this repo, then *Update from Remote* + *Deploy HEAD Commit* after each change (uses `.cpanel.yml`).

## Hosting on GitHub Pages (alternative)
1. **Settings → Pages → Build and deployment**: Source = *Deploy from a branch*, Branch = `main`, folder `/ (root)`.
2. **Custom domain**: `kradassor.com` (already set by the `CNAME` file), then tick **Enforce HTTPS** once the certificate is ready.
3. **DNS at your domain registrar**:
   - `A` records for `kradassor.com` → `185.199.108.153`, `185.199.109.153`, `185.199.110.153`, `185.199.111.153`
   - `CNAME` record for `www` → `<your-github-username>.github.io`

## Document counter
The "documents created" counter uses counterapi.dev (workspace `kradassor`, counter `documents`). Create them once at counterapi.dev; until then the site shows its built-in numbers.

## Updating the site
Replace `index.html` (and any changed asset), commit, push to `main` — GitHub Pages republishes in about a minute.
