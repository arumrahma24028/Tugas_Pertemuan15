# Tugas Akhir Sistem Perpustakaan Laravel
Aplikasi manajemen perpustakaan berbasis web yang dikembangkan menggunakan Laravel.  

## Identitas

* Nama: Arum Rahma Putri Sabrina
* NIM: 60324028
* Mata Kuliah: Pemrograman Web 2 (A)
---

## Fitur Utama
- Authentication (Register, Login, Logout)
- Proteksi Route (Middleware Auth)
- CRUD Buku
- CRUD Anggota
- Transaksi Peminjaman & Pengembalian
- Perhitungan Denda Otomatis
- Dashboard & Statistik
- Laporan PDF & Excel
- Notifikasi Keterlambatan

---

## Tech Stack
- Laravel 13.x
- PHP 8.x
- MySQL 8.x
- Bootstrap 5.3
- Barryvdh Laravel DomPDF

---

## Instalasi
1. Clone repository  
2. `composer install`  
3. `npm install`  
4. `cp .env.example .env`  
5. `php artisan key:generate`  
6. `php artisan migrate --seed`  
7. `php artisan serve`  

---

# Testing Checklist & Screenshot

## 🔐 Authentication

### Register Berfungsi
![Register](image/tugas15_1.png)

### Login Berfungsi
![Login](image/tugas15_2.png)


---

## 📚 CRUD Buku

### Create Buku
![Create](image/tugas15_3.png)

### Read Buku
![Read](image/tugas15_4.png)

### Update Buku
![Update](image/tugas15_5.png)
![UpdateBerhasil](image/tugas15_6.png)

### Delete Buku
![KonfirmasiDelete](image/tugas15_7.png)
![BerhasilDelete](image/tugas15_8.png)

### Filter Buku
![FilterBuku](image/tugas15_9.png)

---

## 👥 CRUD Anggota

### Create Anggota
![Create](image/tugas15_10.png)

### Read Anggota
![Read](image/tugas15_11.png)

### Update Anggota
![Update](image/tugas15_12.png)

### Delete Anggota
![Delete](image/tugas15_13.png)

### Date Picker Functional
![Date Picker](image/tugas15_14.png)


---

## 🔄 Transaksi

### Pengembalian Buku (Stok +1 & Denda)
![Dikembalikan](image/tugas15_15.png)
![Stok Bertambah](image/tugas15_16.png)

### Business Rules Validation
![Stok Awal](image/tugas15_17.png)

---

## 📊 Dashboard

### Statistik Akurat
![Statistik](image/tugas15_18.png)

### Charts Tampil Data
![Chart Advanced](image/tugas15_19.png)
![Chart Advanced](image/tugas15_20.png)
![Chart Advanced](image/tugas15_21.png)


## 🔍 Search

### Results Correct & Highlighting Works
![Search Global](image/tugas15_22.png)


---

## 📄 Laporan

### Download Berhasil
![Download](image/tugas15_23.png)

### Export PDF
![PDF](image/tugas15_26.png)
### Export Excel Buku
![Excel Buku](image/tugas15_24.png)

### Export Excel Anggota
![Excel Anggota](image/tugas15_25.png)

---

## 📱 UI / UX Tambahan

### Responsive Design
![Responsive](image/tugas15_27.png)
![Responsive](image/tugas15_28.png)



