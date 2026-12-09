# artist.abanoubsamir.com

One repository for the Vue site and the Laravel API, laid out the way Hostinger serves them.

```
frontend/      Vue source. This is what you edit. It is not the live site.
public_html/   Exact document root for the domain.
  index.html, js/, css/, img/, fonts/   production Vue build
  backend/                              Laravel API
```

The live domain root is the built files. Requests to `/backend/public/api` hit Laravel. `public_html/.htaccess` sends other routes to `index.html`, and it leaves real files and the `backend` folder alone.

## Local development

```bash
npm run serve
npm run api
```

The site is http://localhost:3000. The API is http://127.0.0.1:8000 and must be PHP 8.1 (`public_html/backend/serve.sh`). Copy `frontend/.env.example` to `frontend/.env.development.local` and `public_html/backend/.env.example` to `public_html/backend/.env`.

## Publish a new frontend build

`npm run build:host` builds `frontend/` and copies that build into `public_html/`. It deletes the previous build files there and does not touch `public_html/backend`.

## Upload to Hostinger

Upload the **contents** of `public_html/` into the domain `public_html` (File Manager or a zip). Do not upload `frontend/` into the domain root. Do not point a static Git deploy at this whole repository: the document root would be the source tree, and the live site would not be the Vue build.

On an update, replace the built files (`index.html`, `js`, `css`, `img`, `fonts`) and any changed files under `backend/`. Leave the server copies of `backend/.env` and `backend/vendor` in place unless you mean to replace them. A new server needs `composer install` inside `backend` and a `.env` whose `APP_URL` is `https://artist.abanoubsamir.com/backend/public`.
