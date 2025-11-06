# Tugas Praktikum Minggu 07 

### 👤 Nama:
> Siti Nurohmah Azzahra 
> 2410120001

---

## Deskripsi Singkat
Program ini merupakan implementasi Pemrograman Berorientasi Objek (OOP) dalam PHP untuk mengelola data kendaraan parkir.  
Aplikasi ini memiliki fitur:
- Pendaftaran kendaraan (Mobil / Motor)
- Penyimpanan data kendaraan ke database MySQL menggunakan PDO
- Atribut tambahan berdasarkan jenis kendaraan (bahan bakar / kapasitas mesin)
- Status parkir otomatis bernilai “Masuk” saat data dibuat

## Struktur Folder

## Penjelasan File

### `Kendaraan.php`
Berisi definisi class utama:
- `Kendaraan` (class induk)
- `Mobil` dan `Motor` (class turunan)

Setiap class memiliki atribut dan method:
- `Kendaraan` → atribut umum (`id`, `nama`, `statusParkir`)
- `Mobil` → atribut tambahan (`jenisBahanBakar`)
- `Motor` → atribut tambahan (`kapasitasMesin`)
- Masing-masing memiliki method `displayInfo()` untuk menampilkan informasi kendaraan.

---

### `config.php`
Berfungsi untuk membuat koneksi ke database MySQL menggunakan PDO.  
Jika koneksi gagal, akan muncul pesan error.

### `register.php`
Halaman utama berupa form HTML untuk mendaftarkan kendaraan ke database.  
Fitur:
- Pilih jenis kendaraan → otomatis menampilkan input tambahan:
  - Mobil → kolom “Jenis Bahan Bakar”
  - Motor → kolom “Kapasitas Mesin (cc)”
- Setelah disimpan, data masuk ke tabel `kendaraan`.
- Pesan sukses muncul di layar:  
  `Data kendaraan berhasil disimpan!`

### `database.sql`
Script SQL untuk membuat database dan tabel:
```sql
CREATE DATABASE IF NOT EXISTS parkiran;
USE parkiran;

CREATE TABLE kendaraan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL,
  nama VARCHAR(50) NOT NULL,
  jenis VARCHAR(20) NOT NULL,
  bahan_bakar VARCHAR(20),
  kapasitas_mesin INT,
  status_parkir VARCHAR(10) DEFAULT 'Masuk'
);

