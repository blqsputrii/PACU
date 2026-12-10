# PACU (Pencapaian Aktif & Capaian Unggul)

## Deskripsi aplikasi

PACU adalah aplikasi web untuk gamifikasi dan monitoring performa outreach akuisisi properti pada **PT Elpix Global Vision**.
Pegawai mencatat prospek agen properti beserta bukti pendukung. Admin memverifikasi prospek tersebut. Prospek yang disetujui menghasilkan poin yang dicatat di buku besar po(`points_ledger`) dan menjadi peringkat pada **Leaderboard bulanan**. Poin juga dapat ditukar menjadi reward, dan prospek yang ditolak dapat dibanding.

Dibangun dengan Laravel dan PostgreSQL. Tugas UAS mata kuliah Pengembangan Perangkat Lunak Web (Framework),
Kelompok 3 Kelas TI-B2, D4 Teknik Informatika, Fakultas Vokasi, Universitas Airlangga.

## Anggota dan pembagian peran

| Nama | NIM | Peran | Master / Transaksi |
|---|---|---|---|---|
| Bilqis Vivian Putri | 434251019 | Database (migration, model, seeder), konfigurasi, tampilan autentikasi dan layout, verifikasi, banding, laporan rekap, aturan poin | M3, T2, T5 |
| Lavrian Indanus Riski R. | 434251022 | Autentikasi, kategori properti, input progres, riwayat, dashboard, tampilan | M2, T1 |
| Davidya Neynatasya Risjayanti | 434251033 | Pegawai, penutupan periode, klaim reward, leaderboard, middleware role | M1, T3, T4 |

### Bagian yang dikerjakan: Bilqis

1. AturanPoinController.php
2. BandingController.php
3. HistoryController.php
4. KeputusanBandingController.php
5. LaporanController.php
6. VerifikasiController.php
7. AturanPoinRequest.php
8. StoreBandingRequest.php
9. Seluruh file di `app/Models`
10. AppServiceProvider.php (`Paginator::useBootstrapFive()`)
11. bootstrap/app.php (alias middleware `role` dan `redirectUsersTo`)
12. UserFactory.php (disesuaikan dengan tabel users)
13. Seluruh migration tabel aplikasi (13 file, selain `create_sessions_table` milik Lavrian)
14. DatabaseSeeder.php (bersama Lavrian)
15. Seluruh view di `resources/views/auth`
16. Seluruh view di `resources/views/errors`
17. views/laporan/rekap.blade.php
18. navbar.blade.php (bersama Lavrian)
19. views/layouts/app.blade.php
20. views/layouts/guest.blade.php
21. Seluruh view di `resources/views/verifikasi`
22. routes/web.php (bersama Davidya)

### Bagian yang dikerjakan: Lavrian

1. AuthController.php
2. KategoriController.php
3. ProgressController.php
4. KategoriRequest.php
5. StoreProgressRequest.php
6. Migration create_sessions_table
7. Seluruh view di `resources/views/aturan-poin`
8. Seluruh view di `resources/views/banding`
9. views/history/history.blade.php
10. Seluruh view di `resources/views/kategori`
11. navbar.blade.php (bersama Bilqis)
12. progress/create.blade.php
13. views/dashboard.blade.php
14. DatabaseSeeder.php (bersama Bilqis)
15. Pengujian Web
16. Docker Web

### Bagian yang dikerjakan: Davidya

1. KlaimRewardController.php
2. LeaderboardController.php
3. PegawaiController.php
4. PenutupanPeriodeController.php
5. RewardController.php
6. CheckRole.php
7. StoreKlaimRequest.php
8. TutupPeriodeRequest.php
9. views/klaim-reward/index.blade.php
10. views/pegawai/index.blade.php
11. Seluruh view di `resources/views/periode`
12. views/reward/index.blade.php
13. routes/web.php (bersama Bilqis)
14. PegawaiRequest.php
15. Seluruh view di `resources/views/pegawai`

## ERD

![ERD PACU](docs/erd.png)

Diagram ada di `docs/erd.mmd`. Tabel bawaan Laravel (`cache`, `cache_locks`, `jobs`, `sessions`, dan sejenisnya) tidak digambar.

## Matriks hak akses

C = create, R = read, U = update, D = delete, `-` = tidak ada akses. Role 1 = Admin, Role 2 = Pegawai.

| Fitur | Guest | Role 2 (Pegawai) | Role 1 (Admin) |
|---|---|---|---|
| Leaderboard bulanan | R | R | R |
| M1 Pegawai | - | - | C R U D |
| M2 Kategori Properti | - | R | C R U D |
| M3 Aturan Poin | - | - | C R U D |
| T1 Input Progres Prospek | - | C R (miliknya) | R |
| T2 Verifikasi | - | R (miliknya) | R U |
| T3 Penutupan Periode | - | - | C R |
| T4 Klaim Reward | - | C R (miliknya) | R U |
| T5 Banding | - | C R (miliknya) | R U |
| Laporan rekap per kategori | - | - | R |

Role disimpan di tabel `roles` dan berelasi ke `users` (`users.id_role`). Pembatasan akses dilakukan di server dengan middleware
`role` (`app/Http/Middleware/CheckRole.php`, alias di `bootstrap/app.php`) pada group route `role:1` dan `role:2`, bukan hanya
dengan menyembunyikan menu. Pengguna yang tidak berhak mendapat respons 403; Guest dialihkan ke halaman login.
Pegawai yang dinonaktifkan tidak dapat login dan langsung keluar dari sesinya.

## Data master dan transaksi

### Data master

| Kode | Nama | Tabel | Controller | Keterangan |
|---|---|---|---|---|
| M1 | Pegawai | `users` (role Pegawai) | PegawaiController | CRUD, pencarian nama/email, pagination, ubah status aktif/nonaktif. Hapus ditolak bila pegawai sudah punya data prospek atau poin. |
| M2 | Kategori Properti | `property_categories` | KategoriController | CRUD, pencarian, pagination. Hapus ditolak bila kategori sudah dipakai prospek atau aturan poin. |
| M3 | Aturan Poin | `point_rules` | AturanPoinController | CRUD, pencarian, pagination. Berelasi ke kategori melalui `id_kategori` (kosong = berlaku untuk semua kategori). Nilai awal: merespon 100, survey 150, deal 250. |

Setiap master memakai resource controller, Form Request untuk validasi, migration, dan seeder.
Relasi antar master: `point_rules.id_kategori` ke `property_categories` (M3 dan M2), serta `prospect.id_user` ke `users` dan
`prospect.id_kategori` ke `property_categories`.

### Transaksi

| Kode | Nama | Tabel | Controller | Keterangan |
|---|---|---|---|---|
| T1 | Input Progres Prospek | `prospect`, `prospect_activities`, `evidences`, `verifications` | ProgressController | Pegawai mengisi data agen, mencentang aktivitas, dan mengunggah bukti (jpg/jpeg/png, maksimal 2 MB). Disimpan dengan `DB::transaction()`. Status awal Pending. |
| T2 | Verifikasi | `verifications`, `points_ledger` | VerifikasiController | Admin memilih Approved atau Rejected. Bila Approved, poin dicatat di `points_ledger`. Memakai `DB::transaction()` dan `lockForUpdate()`. |
| T3 | Penutupan Periode | `penutupan_periode` (header), `monthly_leaderboard` (detail) | PenutupanPeriodeController | Admin menutup satu bulan; header dan seluruh baris peringkat disimpan dengan `DB::transaction()`. Satu periode hanya dapat ditutup sekali. |
| T4 | Klaim Reward | `klaim_reward`, `points_ledger` | RewardController (Pegawai), KlaimRewardController (Admin) | Pegawai menukar poin; bila Admin menyetujui, dibuat baris poin negatif di `points_ledger` sehingga saldo berkurang. |
| T5 | Banding | `banding`, `verifications`, `points_ledger` | BandingController (Pegawai), KeputusanBandingController (Admin) | Pegawai membanding prospek yang Rejected; bila Admin menyetujui, status verifikasi menjadi Approved dan poin dicatat. |

Alur status dua role (Pegawai mengajukan, Admin memutuskan) terdapat pada T1/T2, T4, dan T5. Transaksi yang mengubah data lain:
T2 (poin masuk ledger), T4 (saldo poin berkurang), dan T5 (status prospek berubah dan poin dicatat).

### Laporan (Query Builder)

| Laporan | Controller | Keterangan |
|---|---|---|
| Leaderboard bulanan | LeaderboardController | `leftJoin`, `groupBy`, `SUM`, dan `COALESCE` atas total poin pegawai aktif pada bulan berjalan. Dapat dilihat Guest. |
| Rekap per kategori | LaporanController | `leftJoin`, `groupBy`, `COUNT`, dan `SUM` atas jumlah prospek per status verifikasi dan total poin per kategori, dengan filter bulan dan tahun. |

## Cara instalasi dan menjalankan

Prasyarat: PHP 8.3 atau lebih baru, Composer, dan PostgreSQL (buat satu database kosong).

```bash
composer install
cp .env.example .env
```

Ubah bagian database pada `.env` sesuai PostgreSQL yang dipakai:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=<nama database>
DB_USERNAME=<username>
DB_PASSWORD=<password>
```

Lalu jalankan:

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000. `migrate:fresh --seed` membuat seluruh tabel dan mengisi data awal dari seeder
(role, akun, kategori properti, aturan poin, dan contoh prospek). Perintah ini menghapus seluruh data yang ada.
`storage:link` diperlukan agar bukti yang diunggah dapat ditampilkan.

## Menjalankan dengan Docker

Prasyarat: Docker Desktop (di Windows, WSL 2 aktif), serta port 8080 dan 5433 tidak sedang dipakai. Konfigurasi ada pada
`Dockerfile`, `docker-compose.yml`, `docker/nginx.conf`, dan `.dockerignore` (tiga service: `web` = Nginx, `app` = PHP-FPM, `db` = PostgreSQL).

```bash
cp .env.example .env
```

Ubah bagian database pada `.env` (nilai `DB_HOST` adalah nama service, bukan `127.0.0.1`):

```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=db_pacu
DB_USERNAME=postgres
DB_PASSWORD=rahasia
```

Lalu jalankan:

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app chmod -R 777 storage bootstrap/cache
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan storage:link
```

Buka http://localhost:8080. Untuk menghentikan: `docker compose down` (data tetap tersimpan di volume `db_data`;
`docker compose down -v` ikut menghapus data).

## Akun seeder

Semua akun memakai password `password123`.

| Role | Nama | Email |
|---|---|---|
| Admin | Admin PACU | admin@gmail.com |
| Pegawai | Pegawai PACU | pegawai@gmail.com |
| Pegawai | Vivi | vivi@gmail.com |
| Pegawai | Lavie | lavie@gmail.com |
| Pegawai | Tasya | tasya@gmail.com |

Registrasi publik (`/register`) hanya membuat akun Pegawai. Akun Admin dibuat melalui seeder.
