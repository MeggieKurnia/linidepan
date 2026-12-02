# UI update notes

Perubahan visual ditambahkan melalui `resources/css/responsive.css` dan di-import paling akhir dari `resources/css/app.css`.

## Terapkan perubahan

```bash
npm install
npm run build
php artisan optimize:clear
```

Untuk development, jalankan Vite dan Laravel di terminal terpisah:

```bash
npm run dev
php artisan serve
```

Tidak ada perubahan pada route, controller, model, database, maupun alur form. Lapisan CSS baru berfokus pada konsistensi spacing, navigasi, grid, dan breakpoint tablet/mobile.
