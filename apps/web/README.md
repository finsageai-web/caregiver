# CareGiver web

Next.js 16 public site: home page, course catalogue and the public certificate check
(`/{lang}/verify/{code}`, which certificate QR codes link to). Bangla (`/bn`) and English (`/en`);
visitors without a language in the URL are redirected by `src/proxy.ts` using `Accept-Language`,
defaulting to Bangla. The employer portal will be added here in phase 2.

## Run locally

```bash
cd apps/web
cp .env.example .env.local   # API_URL points at the Laravel backend
npm install
npm run dev                  # http://localhost:3000
```

The backend must be running (`php artisan serve` in `backend/`) for courses and certificate checks.

## Checks

```bash
npm test          # vitest: locale matching, formatting, API client
npm run lint
npm run build     # also type-checks
```

## Notes

- Cache Components is on. Anything that reads the API or a route param that is not prerendered
  sits inside `<Suspense>`; the rest of each page is a static shell.
- All text lives in `src/i18n/dictionaries/{bn,en}.json`; a test checks both files have the same keys.
- Numbers show in Bangla digits on Bangla pages; dates use the Asia/Dhaka time zone.
