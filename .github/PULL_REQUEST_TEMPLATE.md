## Perubahan singkat

- Ringkas perubahan yang dibuat di PR ini.

## Checklist

- [ ] Menjalankan `composer install` dan `php artisan migrate` di environment staging
- [ ] Menjalankan `npm ci` dan `npm run build` jika ada perubahan assets
- [ ] Tidak ada kredensial sensitif yang ter-commit
- [ ] CI (composer audit, npm audit, phpunit) lulus atau ditinjau

## Catatan

- Jika PR ini mengandung pembaruan dependensi besar, tes manual pada halaman kunci diperlukan: login, detail buku, cetak label.
