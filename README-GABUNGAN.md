# Sistem Informasi Klinik Rawat Jalan — Project Gabungan

Project Laravel gabungan dengan satu layout utama dan empat modul operasional:
- Dashboard
- Ruangan
- Dokter
- Pasien
- Obat

## Menjalankan project

1. Buka folder project `klinik-laravel` di VS Code.
2. Pastikan PHP, Composer, Node.js, dan MySQL/MariaDB sudah tersedia.
3. Jika belum ada file `.env`, salin `.env.example` menjadi `.env`. Jika `.env` sudah ada, pertahankan file tersebut dan jangan menimpanya.
4. Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan database lokal.
5. Jalankan `composer install` jika folder `vendor` belum tersedia.
6. Jalankan `php artisan key:generate` hanya jika `APP_KEY` di `.env` masih kosong.
7. Pastikan database sudah memiliki tabel dari migration. Untuk database baru, jalankan `php artisan migrate`. Jangan gunakan `migrate:fresh` pada database yang berisi data penting karena perintah itu menghapus tabel.
8. Jalankan `php artisan optimize:clear` untuk membersihkan cache route/view/config setelah mengganti file.
9. Jalankan `php artisan route:list` dan pastikan route web `dokter`, `obat`, `pasien`, dan `ruangan` muncul.
10. Jalankan `php artisan serve`, lalu buka alamat lokal yang ditampilkan, biasanya `http://127.0.0.1:8000`.

## Akun dan hak akses

Login menggunakan akun pada tabel `users`. Kolom `role` harus bernilai `admin` atau `petugas`.
- Admin: dapat melihat, menambah, mengubah, dan menghapus data.
- Petugas: dapat melihat, menambah, dan mengubah data; tombol dan endpoint hapus dibatasi untuk admin.

Pembatasan akses diterapkan di route/controller/policy, bukan hanya dengan menyembunyikan tombol pada tampilan.

## Modul website

- `/dashboard`
- `/ruangan`
- `/dokter`
- `/pasien`
- `/obat`

## API

API yang sudah ada tetap disertakan pada `/api/ruangan`, `/api/dokter`, dan `/api/obat`. Pengujian API dilakukan terpisah dari halaman website.

## Catatan perubahan tampilan

- Semua halaman website menggunakan `layouts/klinik.blade.php`.
- Navigasi menandai modul yang sedang dibuka.
- Tampilan tabel, tombol, formulir, pesan validasi, dan dashboard menggunakan `public/style.css` yang sama.
- Form partial Obat disediakan di `resources/views/obat/_form.blade.php` agar halaman tambah/edit tidak gagal saat dipanggil.
