# LABTIF — Sistem Informasi Laboratorium

LABTIF adalah aplikasi berbasis web yang dikembangkan menggunakan **Laravel** untuk menyajikan dan mengelola informasi laboratorium. Aplikasi ini memuat data laboratorium beserta informasi yang berkaitan dengan aktivitas akademik dan pengelolaannya, seperti dosen, jabatan, fasilitas, mata kuliah, penelitian, pengabdian, buku, publikasi, dan kegiatan laboratorium.

Repository ini berisi implementasi model Eloquent, halaman pengelolaan data berbasis Filament, serta sejumlah route web untuk menampilkan informasi kepada pengunjung.

---

## Daftar Isi

- [Gambaran Umum](#gambaran-umum)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Modul dan Data yang Dikelola](#modul-dan-data-yang-dikelola)
- [Relasi Data](#relasi-data)
- [Struktur Direktori](#struktur-direktori)
- [Persyaratan](#persyaratan)
- [Instalasi dan Menjalankan Project](#instalasi-dan-menjalankan-project)
- [Route Web](#route-web)
- [Catatan Pengembangan](#catatan-pengembangan)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Gambaran Umum

Informasi sebuah laboratorium tidak hanya terdiri dari nama dan deskripsi laboratorium. Informasi tersebut juga berkaitan dengan sumber daya manusia, fasilitas, kegiatan, serta hasil kegiatan akademik dan penelitian.

LABTIF menyediakan struktur pengelolaan data untuk menghubungkan informasi-informasi tersebut. Data laboratorium menjadi salah satu pusat relasi: satu laboratorium dapat memiliki beberapa dosen, mata kuliah, fasilitas, kegiatan, riset, pengabdian, buku, dan publikasi.

Aplikasi juga memiliki modul administrasi berbasis **Filament**. Modul tersebut menyediakan halaman untuk membuat, melihat, mengubah, dan menghapus data (CRUD) pada sejumlah entitas.

## Fitur

Berdasarkan resource Filament, model, dan route yang tersedia, cakupan fitur project meliputi:

- **Pengelolaan laboratorium** — menyimpan nama dan deskripsi laboratorium.
- **Pengelolaan dosen** — menyimpan identitas, kontak, jenjang pendidikan, afiliasi laboratorium, akun indeksasi/akademik, dan foto dosen.
- **Pengelolaan jabatan dosen** — mencatat jabatan serta rentang tahun masa jabatan.
- **Pengelolaan fasilitas** — mencatat jenis fasilitas dan jumlahnya pada laboratorium.
- **Pengelolaan mata kuliah** — menghubungkan mata kuliah dengan laboratorium.
- **Pengelolaan riset dan pengabdian** — mencatat judul kegiatan riset dan pengabdian yang terkait dengan laboratorium.
- **Pengelolaan kegiatan laboratorium** — mencatat kategori, nama, tanggal kegiatan, serta foto dan keterangan dokumentasinya.
- **Pengelolaan buku** — menyimpan informasi buku dan menghubungkannya dengan laboratorium serta dosen penulis.
- **Pengelolaan publikasi** — menyimpan judul, tanggal, tautan Scopus, Google Scholar, dan SINTA, serta relasi laboratorium dan dosen penulis.
- **Halaman informasi publik** — route web yang tersedia mencakup halaman awal, halaman indeks, daftar dosen, informasi laboratorium, serta detail dosen dan kegiatan.

Ketersediaan route atau resource pada kode tidak selalu berarti seluruh alur antarmuka telah dapat dijalankan dari arsip ini; implementasinya bergantung pada controller, view, konfigurasi, dan database yang lengkap.

## Teknologi

Teknologi yang dapat dikenali dari kode project:

| Teknologi | Peran |
| --- | --- |
| PHP | Bahasa pemrograman backend |
| Laravel | Framework aplikasi web |
| Eloquent ORM | Pengelolaan model dan relasi database |
| Filament | Panel administrasi dan pengelolaan data |
| Laravel Sanctum | Dukungan token autentikasi/API pada model User dan route API bawaan |
| Blade / view Laravel | Route merujuk pada view, tetapi file view tidak terdapat dalam arsip yang diperiksa |
| Database relasional | Penyimpanan data aplikasi; jenis database belum dapat dipastikan dari arsip |

**Versi Laravel, PHP, Filament, dan database belum dicantumkan** karena file dependency dan konfigurasi terkait tidak tersedia pada arsip yang diperiksa. Periksa `composer.json` dan konfigurasi project lengkap untuk memastikan kompatibilitas versi.

## Modul dan Data yang Dikelola

Berikut kelompok entitas yang ditemukan pada model dan Filament Resource.

| Modul | Data utama |
| --- | --- |
| Laboratorium | Nama laboratorium dan deskripsi |
| Dosen | NIP, nama, email, jenjang, laboratorium, universitas, akun Scopus, Google Scholar, SINTA, dan foto |
| Jabatan | Nama jabatan dan laboratorium terkait |
| Dosen-Jabatan | Dosen, jabatan, tahun mulai, dan tahun selesai |
| Fasilitas | Nama fasilitas |
| Fasilitas-Lab | Fasilitas, laboratorium, dan jumlah |
| Mata Kuliah | Nama mata kuliah dan laboratorium |
| Riset | Judul riset dan laboratorium |
| Pengabdian | Judul pengabdian, tanggal, dan laboratorium |
| Kegiatan | Kategori kegiatan |
| Kegiatan-Lab | Laboratorium, kategori, nama kegiatan, dan tanggal |
| Foto Kegiatan | Foto dan keterangan dokumentasi kegiatan |
| Buku | ISBN, judul buku, tanggal, dan kota |
| Buku-Lab | Relasi buku dengan laboratorium |
| Buku-Penulis | Relasi buku dengan dosen penulis |
| Publikasi | Judul, tanggal, dan tautan indeksasi |
| Publikasi-Lab | Relasi publikasi dengan laboratorium |
| Publikasi-Penulis | Relasi publikasi dengan dosen penulis |
| User | Akun pengguna aplikasi |

Nama tabel pada model menggunakan penamaan seperti `buku`, `dosen`, `laboratorium`, `kegiatan_lab`, dan `publikasi`. Beberapa entitas penghubung menggunakan tabel tersendiri untuk merepresentasikan relasi antardata.

## Relasi Data

Secara konseptual, relasi utama yang terlihat pada model Eloquent adalah:

- **Laboratorium** memiliki banyak dosen, mata kuliah, riset, pengabdian, fasilitas laboratorium, kegiatan laboratorium, buku laboratorium, dan publikasi laboratorium.
- **Dosen** terhubung ke satu laboratorium melalui `id_lab`, serta memiliki banyak riwayat jabatan dan relasi penulisan buku.
- **Dosen-Jabatan** menghubungkan dosen dengan jabatan dan menyimpan rentang masa jabatan.
- **Fasilitas-Lab** menghubungkan fasilitas dengan laboratorium sekaligus menyimpan jumlah fasilitas.
- **Kegiatan-Lab** menghubungkan kegiatan dengan laboratorium dan memiliki banyak foto dokumentasi.
- **Buku-Lab** menghubungkan buku dengan laboratorium.
- **Buku-Penulis** menghubungkan buku dengan dosen sebagai penulis.
- **Publikasi-Lab** menghubungkan publikasi dengan laboratorium.
- **Publikasi-Penulis** menghubungkan publikasi dengan dosen sebagai penulis.

Diagram ringkas relasi konseptual:

```mermaid
erDiagram
    LABORATORIUM ||--o{ DOSEN : memiliki
    LABORATORIUM ||--o{ MATA_KULIAH : menyediakan
    LABORATORIUM ||--o{ RISET : menaungi
    LABORATORIUM ||--o{ PENGABDIAN : menaungi
    LABORATORIUM ||--o{ FASILITAS_LAB : memiliki
    FASILITAS ||--o{ FASILITAS_LAB : digunakan
    LABORATORIUM ||--o{ KEGIATAN_LAB : menyelenggarakan
    KEGIATAN ||--o{ KEGIATAN_LAB : mengategorikan
    KEGIATAN_LAB ||--o{ KEGIATAN_LAB_FOTO : mendokumentasikan
    LABORATORIUM ||--o{ BUKU_LAB : memiliki
    BUKU ||--o{ BUKU_LAB : terdaftar
    DOSEN ||--o{ BUKU_PENULIS : menulis
    BUKU ||--o{ BUKU_PENULIS : memiliki
    LABORATORIUM ||--o{ PUBLIKASI_LAB : memiliki
    PUBLIKASI ||--o{ PUBLIKASI_LAB : terdaftar
    DOSEN ||--o{ DOSEN_JABATAN : memiliki
    JABATAN ||--o{ DOSEN_JABATAN : ditempati
    DOSEN ||--o{ PUBLIKASI_PENULIS : menulis
    PUBLIKASI ||--o{ PUBLIKASI_PENULIS : memiliki
```

Diagram ini merupakan ringkasan relasi yang didefinisikan pada model, bukan pengganti skema database atau migration resmi.

## Struktur Direktori

Struktur direktori utama yang terdapat pada arsip:

```text
labtif/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Filament/
│   │   └── Resources/
│   │       ├── BukuLabResource.php
│   │       ├── BukuPenulisResource.php
│   │       ├── BukuResource.php
│   │       ├── DosenJabatanResource.php
│   │       ├── DosenResource.php
│   │       ├── FasilitasLabResource.php
│   │       ├── FasilitasResource.php
│   │       ├── JabatanResource.php
│   │       ├── KegiatanLabFotoResource.php
│   │       ├── KegiatanLabResource.php
│   │       ├── KegiatanResource.php
│   │       ├── LaboratoriumResource.php
│   │       ├── MataKuliahResource.php
│   │       ├── PengabdianResource.php
│   │       ├── PublikasiLabResource.php
│   │       ├── PublikasiPenulisResource.php
│   │       ├── PublikasiResource.php
│   │       └── RisetResource.php
│   ├── Http/
│   ├── Models/
│   └── Providers/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
└── routes/
    ├── api.php
    ├── channels.php
    ├── console.php
    └── web.php
```

Folder dan file di atas merupakan bagian yang tampak pada arsip, bukan jaminan bahwa seluruh struktur Laravel telah disertakan.

## Persyaratan

Sebelum menjalankan aplikasi, siapkan lingkungan pengembangan yang sesuai dengan versi dependency pada project lengkap:

- PHP dengan versi yang didukung oleh versi Laravel project.
- Composer.
- Database relasional yang sesuai dengan konfigurasi aplikasi.
- Node.js dan npm apabila project menggunakan asset frontend yang perlu dikompilasi.
- Web server lokal atau PHP development server.

Periksa `composer.json`, `package.json`, dan file konfigurasi project untuk mengetahui versi serta dependency yang sebenarnya.

## Instalasi dan Menjalankan Project

Langkah berikut merupakan alur instalasi umum aplikasi Laravel. Sesuaikan dengan konfigurasi dan skema database yang digunakan pada repository lengkap.

1. **Clone repository**

   ```bash
   git clone https://github.com/USERNAME/REPOSITORY.git
   cd REPOSITORY
   ```

   Ganti `USERNAME/REPOSITORY` dengan alamat repository GitHub project ini.

2. **Pasang dependency PHP**

   ```bash
   composer install
   ```

3. **Buat file environment**

   ```bash
   cp .env.example .env
   ```

   Pada Windows, file `.env.example` dapat disalin secara manual menjadi `.env`.

4. **Atur koneksi database**

   Sesuaikan konfigurasi database di `.env`, misalnya:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Nilai di atas hanya contoh konfigurasi MySQL. Gunakan nama database dan kredensial milik lingkungan lokal Anda.

5. **Generate application key**

   ```bash
   php artisan key:generate
   ```

6. **Siapkan skema database**

   Pastikan migration untuk seluruh tabel aplikasi tersedia atau database telah dibuat dari berkas SQL yang sesuai.

   Jika migration lengkap tersedia, jalankan:

   ```bash
   php artisan migrate
   ```

   Jika project menggunakan database hasil ekspor SQL, buat database terlebih dahulu lalu impor berkas SQL tersebut. Jangan menjalankan migration sebelum memastikan skema yang dibutuhkan project tersedia.

7. **Buat symbolic link untuk file publik**

   ```bash
   php artisan storage:link
   ```

   Langkah ini relevan untuk file yang disimpan pada disk `public`, seperti foto dosen dan dokumentasi kegiatan.

8. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Secara default, aplikasi Laravel dapat diakses melalui:

   ```text
   http://127.0.0.1:8000
   ```

9. **Akses panel administrasi**

   Resource Filament tersedia pada kode project. Namun, alamat panel, konfigurasi autentikasi, dan akun administrator perlu diperiksa pada konfigurasi Filament project lengkap. Jangan mengasumsikan URL atau kredensial administrator tanpa memeriksanya.

## Route Web

Route yang tercantum pada `routes/web.php`:

| Method | URL | Nama route / tujuan |
| --- | --- | --- |
| GET | `/` | Menampilkan view `welcome` |
| GET | `/index` | Menampilkan view `index` |
| POST | `/dosendetail` | Memanggil `dosencontroller@detail` |
| POST | `/kegiatandetail` | Memanggil `kegiatancontroller@detail` |
| GET | `/dosen` | Memanggil `dosencontroller@show` |
| POST | `/laboratorium` | Memanggil `labcontroller@show` |

Route API bawaan juga mendefinisikan endpoint `GET /api/user` dengan middleware `auth:sanctum`.

> Daftar ini mengikuti deklarasi route yang ditemukan. Implementasi controller dan view tidak tersedia pada arsip yang diperiksa, sehingga perilaku detail setiap halaman belum dapat dijelaskan lebih jauh.

## Catatan Pengembangan

Beberapa hal yang perlu diperhatikan ketika melanjutkan pengembangan:

- Pastikan migration dan skema database sesuai dengan nama tabel, kolom, serta foreign key yang digunakan model.
- Periksa konfigurasi Filament untuk mengetahui versi package, alamat panel, dan aturan akses administrator.
- Pastikan konfigurasi filesystem sesuai dengan lokasi penyimpanan foto dosen dan dokumentasi kegiatan.
- Periksa controller dan view untuk memahami alur halaman publik secara menyeluruh.
- Periksa kembali validasi input, otorisasi, serta autentikasi sebelum aplikasi digunakan pada lingkungan produksi.
- Jangan mengunggah file `.env`, password, token, atau kredensial database ke repository publik.
