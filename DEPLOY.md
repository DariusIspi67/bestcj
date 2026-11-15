# Deploying to cPanel

## 1. Build the zip (on your PC)

```powershell
.\deploy-cpanel.ps1 -AppUrl "https://your-domain.ro"
```

This creates `..\cpanel-deploy\site.zip` next to the project folder. It contains production PHP packages (no dev tools), built front-end assets, a fresh empty database and a production `.env` (debug off, new `APP_KEY`). Your local project and `.env` are not changed.

Run it again whenever you change the site, then re-upload.

## 2. Check PHP on the server (first time only)

cPanel → **MultiPHP Manager** → set the domain to **PHP 8.4** (the site needs 8.4 or newer).
cPanel → **Select PHP Version → Extensions**: make sure `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo` and `intl` are ticked.

## 3. Upload

1. cPanel → **File Manager** → open `public_html` (or the domain's own folder). It must be the root of the domain, not a subfolder like `/site`.
2. Delete the old site files there (keep `.well-known` and `cgi-bin` if they exist).
3. **Upload** `site.zip`, right-click it → **Extract**, then delete `site.zip`.
4. Turn on **Settings → Show Hidden Files** and check that `.env` and `.htaccess` are there.

The `.htaccess` in the root sends every request into `public/`, so `.env`, `vendor`, `storage` etc. can't be opened from the browser.

## 4. Permissions

`storage` and `bootstrap/cache` (and everything inside them) must be writable, `755` for folders, which is cPanel's default. `database/database.sqlite` needs `644` or `664`.

## Troubleshooting

- **500 error** → read `storage/logs/laravel.log` in File Manager. To see the error in the browser temporarily, set `APP_DEBUG=true` in `.env`, then set it back to `false`.
- **Blank page / "Composer detected issues"** → PHP version is below 8.4 (step 2).
- **Images missing** → the site was extracted into a subfolder instead of the domain root.
