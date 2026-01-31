# tth_mobile

Mobile app untuk CRUD Customer TTH (Flutter) yang memakai backend Laravel `tth-crud`.

## Run

1) Jalankan backend Laravel:
   - `cd d:\Test\tth-crud`
   - `php artisan migrate:fresh --seed`
   - `php artisan serve`

2) Jalankan Flutter (Android emulator):
   - `cd d:\Test\tth_mobile`
   - Dev: `flutter run -t lib/main_dev.dart --dart-define=APP_ENV=dev --dart-define=API_BASE_URL=http://10.0.2.2:8000/api`
   - UAT: `flutter run -t lib/main_uat.dart --dart-define=APP_ENV=uat --dart-define=API_BASE_URL=http://10.0.2.2:8000/api`
   - Prod: `flutter run -t lib/main_prod.dart --dart-define=APP_ENV=prod --dart-define=API_BASE_URL=http://10.0.2.2:8000/api`

Untuk Windows desktop (kalau kamu pakai `flutter run -d windows`), biasanya:
- `flutter run -d windows -t lib/main_dev.dart --dart-define=APP_ENV=dev --dart-define=API_BASE_URL=http://127.0.0.1:8000/api`
