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

## Update the live site

`npm run ship` builds the Vue app into `public_html/`, then pushes that folder as the `host` branch. The domain document root tracks `host`. `main` is the source tree (`frontend/` plus the mirror). A deploy of `main` would put the source at the domain root, so the live site follows `host` only.

A push of `host` is what the live site pulls. The server also checks that branch every 10 minutes, so a ship shows up on https://artist.abanoubsamir.com/ without uploading the folder. Files the branch does not contain stay on the server: `backend/.env`, `backend/vendor`, and `backend/node_modules`. Do not upload those from this computer. The production `.env` already on the host is the one the API uses, including `APP_URL=https://artist.abanoubsamir.com/backend/public`.
