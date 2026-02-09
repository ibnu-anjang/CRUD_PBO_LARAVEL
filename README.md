# CRUD Laravel - Data Siswa

Aplikasi CRUD (Create, Read, Update, Delete) sederhana untuk mengelola data siswa menggunakan Laravel.

---

## 📋 Fitur

- ✅ **Create** - Tambah data siswa baru dengan validasi
- ✅ **Read** - Tampilkan daftar dan detail siswa
- ✅ **Update** - Edit data siswa yang sudah ada
- ✅ **Delete** - Hapus data siswa dengan konfirmasi

---

## 🚀 Cara Menjalankan Aplikasi

### Metode 1: Laravel Development Server (Recommended)

1. Buka terminal/command prompt
2. Masuk ke folder project:
   ```bash
   cd c:\xampp\htdocs\pbo1\CRUD_PBO
   ```
3. Jalankan server:
   ```bash
   php artisan serve
   ```
4. Buka browser dan akses:
   ```
   http://127.0.0.1:8000/siswa
   ```

### Metode 2: Menggunakan XAMPP

1. Pastikan Apache dan MySQL di XAMPP sudah running
2. Buka browser dan akses:
   ```
   http://localhost/pbo1/CRUD_PBO/public/siswa
   ```

---

## 📊 Struktur Database

**Tabel: `siswa`**

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT | Primary Key, Auto Increment |
| nis | VARCHAR(10) | Nomor Induk Siswa (Unique) |
| nama | VARCHAR(255) | Nama Siswa |
| kelas | VARCHAR(50) | Kelas (X PPLG / XI PPLG) |
| alamat | VARCHAR(255) | Alamat (Optional) |
| tanggal_lahir | DATE | Tanggal Lahir (Optional) |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

---

## 🛠️ Catatan Perubahan & Bug Fix

### Bug yang Diperbaiki

1. **URL Akses Yang Salah**
   - Masalah: Akses file Blade secara langsung menyebabkan kode ditampilkan sebagai teks
   - Solusi: Harus akses melalui routing Laravel

2. **Path View Tidak Sesuai**
   - Masalah: Controller mencari `siswa.index` tapi file ada di root views
   - Solusi: Membuat folder `resources/views/siswa/`

3. **Typo Session Key**
   - Masalah: Menggunakan `'succes'` (salah eja)
   - Solusi: Diperbaiki menjadi `'success'`

4. **Tag HTML Tidak Tertutup**
   - Masalah: `<th>Tanggal Lahir<th>` tidak tertutup
   - Solusi: Diperbaiki menjadi `<th>Tanggal Lahir</th>`

5. **Typo di Validation**
   - Masalah: `'requied'` di method update
   - Solusi: Diperbaiki menjadi `'required'`

6. **Method Destroy Tidak Menghapus Data**
   - Masalah: Method hanya redirect tanpa delete
   - Solusi: Ditambahkan `$siswa->delete()`

7. **Konflik Nama Variable**
   - Masalah: `@foreach ($siswa as $siswa)` konflik
   - Solusi: Diubah menjadi `@foreach ($siswa as $item)`

### File yang Dimodifikasi

**1. SiswaController.php**
- Memperbaiki typo `'succes'` → `'success'`
- Memperbaiki typo `'requied'` → `'required'`
- Menambahkan `$siswa->delete()` di method destroy
- Memperbaiki pesan error dan validasi

### File yang Dibuat

**1. resources/views/siswa/index.blade.php**
- Halaman daftar siswa dengan tabel
- Tombol Tambah, Lihat, Edit, Hapus

**2. resources/views/siswa/create.blade.php**
- Form untuk menambah data siswa baru
- Validasi error display

**3. resources/views/siswa/edit.blade.php**
- Form untuk mengedit data siswa
- Pre-filled dengan data dari database

**4. resources/views/siswa/show.blade.php**
- Halaman detail siswa
- Tampilan data dalam format tabel

---

## 📂 Struktur Folder

```
CRUD_PBO/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── SiswaController.php
│   └── Models/
│       └── siswa.php
├── resources/
│   └── views/
│       └── siswa/
│           ├── index.blade.php   (Daftar siswa)
│           ├── create.blade.php  (Form tambah)
│           ├── edit.blade.php    (Form edit)
│           └── show.blade.php    (Detail siswa)
├── routes/
│   └── web.php
└── public/
    └── index.php
```

---

## ✅ Validasi

- **NIS**: Required, unique, maksimal 10 karakter
- **Nama**: Required, maksimal 255 karakter
- **Kelas**: Required, hanya boleh "X PPLG" atau "XI PPLG"
- **Alamat**: Optional, maksimal 255 karakter
- **Tanggal Lahir**: Optional, format date

---

## 🔧 Troubleshooting

### Masalah: Kode Blade Ditampilkan Sebagai Teks

**Penyebab**: Mengakses file view secara langsung  
**Solusi**: Gunakan routing Laravel melalui URL yang benar

❌ **SALAH**: `localhost/pbo1/CRUD_PBO/resources/views/siswa/index.blade.php`  
✅ **BENAR**: `http://127.0.0.1:8000/siswa`

### Masalah: Perubahan Tidak Muncul

**Solusi**:
```bash
php artisan view:clear
php artisan cache:clear
```
Lalu refresh browser dengan `Ctrl + F5`

### Masalah: Database Connection Error

**Solusi**:
1. Pastikan MySQL di XAMPP sudah running
2. Cek konfigurasi di file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=crud_pbo
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migration:
   ```bash
   php artisan migrate
   ```

---

## 📚 Perintah Laravel yang Berguna

```bash
# Menjalankan development server
php artisan serve

# Membersihkan cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear

# Melihat daftar route
php artisan route:list

# Menjalankan migration
php artisan migrate

# Rollback migration
php artisan migrate:rollback
```

---

## 📝 Cara Menggunakan

### 1. Tambah Data Siswa
- Klik tombol **"Tambah Siswa"**
- Isi form dengan data siswa
- Klik **"Simpan"**
- Pesan sukses: "Data berhasil ditambahkan"

### 2. Lihat Detail Siswa
- Klik tombol **"Lihat"** pada baris siswa
- Akan menampilkan detail lengkap siswa

### 3. Edit Data Siswa
- Klik tombol **"Edit"** pada baris siswa
- Ubah data yang diperlukan
- Klik **"Update"**
- Pesan sukses: "Data berhasil diperbarui"

### 4. Hapus Data Siswa
- Klik tombol **"Hapus"** pada baris siswa
- Konfirmasi penghapusan
- Pesan sukses: "Data berhasil dihapus"

---

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
