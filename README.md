# Prediksi Harga Bawang Merah Kabupaten Ponorogo  
Aplikasi Prediksi Harga Bawang Merah menggunakan Metode Regresi Linear Sederhana berbasis Website.

Proyek ini merupakan bagian dari penyusunan skripsi dengan judul:

**"Implementasi Metode Regresi Linear Sederhana untuk Prediksi Harga Bawang Merah di Kabupaten Ponorogo Berbasis Website"**

Aplikasi ini dibangun menggunakan framework **Laravel 12**, **Tailwind CSS**, database **MySQL**, dan dijalankan menggunakan **Laragon**. Sistem mampu melakukan prediksi harga berdasarkan data historis dengan pendekatan regresi linear sederhana.

---

## 🚀 Teknologi yang Digunakan

- **Laravel 12** — Backend & MVC Framework  
- **Tailwind CSS** — Styling UI  
- **MySQL** — Database untuk penyimpanan data harga  
- **Laravel Eloquent** — Query dan ORM  
- **Laragon** — Local Development Environment  
- **PHP 8.2+** — Kebutuhan Laravel  
- **npm + Vite** — Untuk asset build Tailwind CSS

---

## 📊 Metode Prediksi  
Metode yang digunakan adalah:

### **Regresi Linear Sederhana**
Persamaan:
Y = a + bX

Keterangan:
- **Y** = harga bawang merah yang diprediksi  
- **X** = variabel waktu (tanggal → dikonversi ke indeks numerik)  
- **a** = intercept  
- **b** = slope (kemiringan garis)

Perhitungan a dan b menggunakan rumus standar regresi linear.

---

## 📁 Struktur Fitur Utama

- ✦ **Input Dataset Harga**  
- ✦ **Import Data dari File**  
- ✦ **Pengolahan Data Regresi**  
- ✦ **Perhitungan a & b otomatis**  
- ✦ **Prediksi harga berdasarkan input tanggal**  
- ✦ **Tabel data historis harga**  
- ✦ **Dashboard admin (jika login)**

---

# ⚙️ **Cara Instalasi & Menjalankan Proyek**

## **1. Clone Repository**
git clone https://github.com/salmanaf855-ship-it/skripsi-prediksi-bawang-merah-kabupaten-ponorogo.git
Masuk ke folder project:
cd skripsi-prediksi-bawang-merah-kabupaten-ponorogo
---

## **2. Install Dependencies Laravel**
composer install
---

## **3. Install Dependencies Frontend (Tailwind + Vite)**
npm install


---

## **4. Copy File .env**


cp .env.example .env


---

## **5. Generate App Key**


php artisan key:generate


---

## **6. Buat Database di Laragon / phpMyAdmin**
Contoh nama database:


prediksi_bawang


Atur koneksi database di file `.env`:


DB_DATABASE=prediksi_bawang
DB_USERNAME=root
DB_PASSWORD=

(sesuaikan jika password ada)

---

## **7. Jalankan Migrasi**


php artisan migrate


---

## **8. Jalankan Vite (Tailwind)**


npm run dev

Biarkan terminal ini tetap berjalan.

---

## **9. Jalankan Server Laravel**
Pada terminal baru:


php artisan serve


Akses aplikasi:


http://localhost:8000


Jika memakai Laragon (Auto Virtual Host):


http://skripsi-prediksi-bawang-merah.test


---

# 📌 **Fitur yang Tersedia**

- ✔ Input data harga bawang merah  
- ✔ Import dataset dalam jumlah besar  
- ✔ Perhitungan regresi linear otomatis  
- ✔ Prediksi harga berdasarkan tanggal  
- ✔ Tampilan data historis  
- ✔ Dashboard admin  
- ✔ UI ringan menggunakan Tailwind CSS  

---

# 🧑‍🎓 Tentang Proyek Ini  
Proyek ini dikembangkan sebagai bagian dari penelitian mengenai prediksi harga komoditas pertanian, khususnya bawang merah di Kabupaten Ponorogo, dengan tujuan membantu pengepul, petani, atau pihak terkait dalam memahami tren harga ke depan berbasis data historis.

---

# 📄 Lisensi  
Proyek ini menggunakan lisensi bebas untuk keperluan penelitian dan pengembangan.

---

# 🙌 Kontribusi  
Kontribusi, saran, dan perbaikan dipersilakan melalui pull request.
