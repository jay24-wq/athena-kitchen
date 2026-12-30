# AthenaKitchen

Landing page untuk **AthenaKitchen** yang dibangun menggunakan **Laravel**, **Vite**, dan **Tailwind CSS**.

## Prasyarat

Sebelum menjalankan proyek ini di komputer lokal, pastikan beberapa perangkat lunak berikut sudah terpasang:

* **PHP** >= 8.2
* **Composer**
* **Node.js** >= 18 & **NPM**

## Cara Menjalankan Proyek

Ikuti langkah-langkah berikut setelah mengunduh atau melakukan *clone* repositori ini:

### 1. Clone Repositori

```bash
git clone https://github.com/jay24-wq/athena-kitchen.git
cd athena-kitchen
```

### 2. Install Dependensi

Pasang paket backend (PHP/Laravel) dan frontend (Node/Vite):

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, lalu buat *application key*:

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Jalankan Server Aplikasi

Kamu bisa memilih salah satu dari tiga cara di bawah ini:

**Opsi A: Sekaligus dalam satu terminal (Rekomendasi untuk Laravel 11/12+)**

```bash
composer run dev
```

**Opsi B: Dua terminal terpisah (Mode Development)**

* **Terminal 1** (Backend PHP):
  ```bash
  php artisan serve
  ```
* **Terminal 2** (Frontend Vite / *hot reload*):
  ```bash
  npm run dev
  ```

**Opsi C: Build statis sekali jalan (Tanpa mengedit CSS/JS)**
Jika hanya ingin melihat tampilan tanpa menyalakan server Vite terus-menerus:

```bash
npm run build
php artisan serve
```

### 5. Buka di Browser

Akses landing page melalui alamat:

```text
http://127.0.0.1:8000
```
