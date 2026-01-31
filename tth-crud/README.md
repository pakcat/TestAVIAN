# TTH CRUD (Laravel)

## Requirements
- PHP 8.2+
- Composer

## Run (SQLite)
```bash
php artisan migrate:fresh --seed
php artisan serve
```

## Notes (sesuai soal)
- `Customer` dan `CustomerTTH` tidak ada fitur edit/update (hanya list/detail/tambah/hapus).
- `CustomerTTHDetail` bisa edit `jenis` dan `qty`. `unit` otomatis:
  - jika `jenis` mengandung `Emas` -> `Buah`
  - jika `jenis` mengandung `Voucher` -> `Lembar`
