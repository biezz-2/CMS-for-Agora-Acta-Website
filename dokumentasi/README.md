# Dokumentasi CMS SaaS (Multi-Tenant)

Dokumentasi ini dibuat untuk membantu pengembangan lanjutan: memahami struktur folder, cara kerja sistem multi-tenant, alur request, database, hingga API.

## Navigasi Cepat

- [01 - Struktur Folder](./01-struktur-folder.md)
- [02 - Arsitektur & Cara Kerja](./02-arsitektur-cara-kerja.md)
- [03 - Alur Program (Flow)](./03-alur-program.md)
- [04 - Database (Schema & ERD)](./04-database.md)
- [05 - API Reference](./05-api-reference.md)
- [06 - Konfigurasi & Environment](./06-konfigurasi-env.md)
- [07 - Deployment (Docker, Nginx)](./07-deployment-docker-nginx.md)
- [08 - Troubleshooting & Catatan Implementasi](./08-troubleshooting.md)

## Ringkasan Sistem

```mermaid
flowchart LR
  Browser --> Nginx
  Nginx --> NextJS[Frontend: Next.js]
  Nginx -->|/api/*| Laravel[Backend: Laravel API]
  Laravel --> DB[(MySQL)]
```

## Konvensi Penting

- Identitas tenant secara ideal berasal dari subdomain host (`demo.cms-saas.local`). Di backend, middleware multi-tenant membaca subdomain dari host, dan juga mendukung header `X-Tenant-Subdomain` untuk kebutuhan dev.
- Frontend saat ini menggunakan route segment `/[subdomain]` untuk menampilkan tenant (contoh: `/demo`). Ada gap implementasi untuk benar-benar menjadikan *host subdomain* sebagai sumber routing di frontend; lihat [Troubleshooting](./08-troubleshooting.md).

