# MVC Banjir - Sistem Admin Laporan Banjir & Kerusakan

Sistem admin sederhana untuk mengelola laporan banjir dan kerusakan menggunakan Laravel + TemplateMo GlassDash.

## Fitur
- Tambah laporan baru (nama pelapor, daerah, waktu kejadian, status)
- Lihat daftar laporan dengan filter waktu & status
- Edit dan hapus laporan
- UI glassmorphism modern

## Cara Install
1. Clone repo  
   `git clone https://github.com/lisarahmawatiputri/mvcbanjir.git`
2. Masuk folder  
   `cd mvcbanjir`
3. Install dependencies  
   `composer install`
4. Copy .env  
   `copy .env.example .env`
5. Generate key  
   `php artisan key:generate`
6. Setup database di `.env`
7. Migrate  
   `php artisan migrate`
8. Jalankan  
   `php artisan serve`

Dibuat oleh Lisa Rahmawati Putri 
