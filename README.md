# Ritme

Ritme adalah aplikasi web digital wellbeing untuk membantu mahasiswa mengatur rutinitas belajar, menjaga fokus, mengambil jeda sehat, serta memahami hubungan antara kebiasaan digital dan kondisi diri.

## Fitur

- Dashboard progres harian dan ringkasan keseimbangan.
- Perencana aktivitas belajar, istirahat, dan kegiatan pribadi.
- Timer fokus dan pencatatan distraksi.
- Check-in suasana hati, stres, energi, tidur, dan konsentrasi.
- Catatan kebiasaan penggunaan aplikasi digital.
- Saran kebiasaan dan ulasan harian/mingguan.
- Preferensi pengingat dan pengaturan profil.
- Panel admin untuk akun, kategori, notifikasi, pemantauan saran, dan audit.
- Admin dapat mengelola pilihan pekerjaan yang muncul saat pendaftaran dan di pengaturan profil.

## Menjalankan proyek

1. Pasang dependensi PHP dan JavaScript dengan `composer install` dan `npm install`.
2. Salin `.env.example` menjadi `.env`, lalu atur koneksi basis data.
3. Jalankan `php artisan key:generate`.
4. Jalankan migrasi yang diperlukan dengan `php artisan migrate`.
5. Bangun aset dengan `npm run build`.
6. Jalankan aplikasi dengan `php artisan serve`.

## Data demo

Jalankan `php artisan db:seed` untuk membuat atau memperbarui data demo Alya pada minggu berjalan (Senin–Jumat). Seeder mengisi profil mahasiswa, preferensi sesi fokus 25 menit dan jeda 5 menit, 10 aktivitas harian, sesi fokus/jeda, check-in wellbeing, catatan penggunaan digital, ulasan harian, serta metrik untuk dashboard dan evaluasi.

- Email: `alya@ritme.test`
- Kata sandi: `password123`

Seeder dapat dijalankan ulang tanpa menggandakan catatan demo yang sama. Data hari yang sudah lewat ditandai selesai; jadwal hari ini dan mendatang tetap menunggu.

## Admin demo

Seeder admin terpisah tersedia melalui `php artisan db:seed --class=RitmeAdminBootstrapSeeder`. Akun admin awal menggunakan `admin@ritme.id` dengan kata sandi `password123`.
"# ritme" 
