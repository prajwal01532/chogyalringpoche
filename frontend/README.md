# Chogyal Rinpoche — React frontend

This folder is the website's frontend, rebuilt in **React + Vite**. It shows the same pages as the Blade site,
with the same design, text, English/Chinese switch and dark theme. All content still comes from the Laravel
backend in the parent folder (admin panel, database, payments, chat), through the JSON API at `/api/v1`.

```
Browser ──▶ React app (this folder, e.g. on Vercel)
               │  fetch /api/v1/...  (X-Locale, Bearer token)
               ▼
            Laravel backend (parent folder, on the PHP host) ──▶ MySQL / SQLite, admin panel, Dodo, mail
```

## Run it on your Mac

One command starts everything:

```
cd frontend
npm install        # first time only
npm run dev
```

(or from the project folder: `npm run site`)

This starts Laravel on http://127.0.0.1:8000 (XAMPP PHP, `.env.local` / SQLite, same as `./serve.sh`) if it is not
already running, then the React site on **http://localhost:5173**, which opens in your browser. Vite forwards `/api`
and `/storage` to Laravel. Ctrl+C stops both. The admin panel stays at http://127.0.0.1:8000/admin.

- `npm run dev:frontend` starts only the React site, for when Laravel is already running somewhere else.
- `npm run dev` in the **project** folder is a different thing: the Blade site's CSS/JS. It does not show the React site.
- If Laravel is not reachable, the React site shows a red "Cannot reach the website server" bar at the top.

## Folder map

| Path | What it is |
|---|---|
| `src/pages/` | One file per page, same URLs as `routes/web.php` (`/about`, `/courses/:slug`, `/my-courses`…) |
| `src/pages/student/` | Sign in, register, password reset, email-link sign-in, dashboard, messages |
| `src/components/` | Header, footer, language switch, theme toggle, chat widget, page sections |
| `src/lib/` | API client, translations (`t()`), site settings, signed-in user, page titles, flash messages |
| `src/i18n/` | `en.json` / `zh.json` — copies of `lang/en/site.php` / `lang/zh/site.php` |
| `src/styles/theme-dark.css` | Dark theme (copy of `public/css/theme-dark.css`) |
| `public/` | Images, favicon, service worker for chat notifications |

## Keeping it in step with the Laravel site

- Changed a translation in `lang/*/site.php`? Run `scripts/export-translations.sh` from the project folder.
- Added images to `public/images/`? Copy them to `frontend/public/images/`.
- Re-generated the dark theme (`scripts/build-dark-theme.py`)? Copy `public/css/theme-dark.css` to `frontend/src/styles/`.
- Admin-panel edits (texts, blogs, courses, events) need nothing: the React site reads them live from the API.

## Deploy to Vercel

1. Push the project to GitHub (make sure `.env` files are **not** committed).
2. In Vercel: **New Project → import the repo → Root Directory: `frontend`**. Framework preset: Vite.
   Build command `npm run build`, output directory `dist` (defaults).
3. Environment variable: `VITE_API_URL=https://chogyalrinpoche.com` (your Laravel site).
4. `vercel.json` already sends every page URL to `index.html`, so links like `/courses/tummo` work on refresh.

## Backend settings for the React site (on the Laravel server's `.env`)

```
FRONTEND_URL=https://your-project.vercel.app      # or your own domain; several allowed, comma-separated
```

This allows the React site to call the API (CORS) and makes emailed sign-in links, password resets, payment
return pages and chat notifications open the React site. Then run `php artisan migrate --force` once (adds the
`personal_access_tokens` table used for sign-in) and `php artisan config:cache`.

Without `FRONTEND_URL` the Blade site keeps working exactly as before. Both can run side by side.
