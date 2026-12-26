# Poliklinik

Aplikasi pendaftaran dan pemeriksaan pasien untuk Bengkel Koding.

**Azizul Purnama | A11.2024.15796 | DEV 05**

## Fitur

| Pengguna | Fitur |
| --- | --- |
| Admin | Dashboard, manajemen poli, dokter, pasien, dan obat; pencatatan stok masuk/keluar; export Excel dan PDF. |
| Dokter | Jadwal praktik, pemeriksaan pasien, catatan pemeriksaan, dan pemberian obat sesuai stok. |
| Pasien | Pendaftaran poli, nomor antrean, riwayat pemeriksaan, catatan dokter, daftar obat, dan total biaya. |

Setiap pengguna dapat mengubah profil dan kata sandi.

## Akses pengguna

| Role | Email |
| --- | --- |
| Admin | admin@poliklinik.test |
| Dokter | dokter@poliklinik.test |
| Pasien | pasien@poliklinik.test |

Password untuk ketiga akun: `Poliklinik123!`

## Tampilan aplikasi

### Halaman utama

Informasi pendaftaran poli dan panduan mendaftar melalui popup.

![Halaman utama Poliklinik](resources/screenshots/halaman-utama.png)

### Login

Halaman masuk untuk admin, dokter, dan pasien.

![Halaman login](resources/screenshots/login.png)

### Registrasi pasien

Pendaftaran akun pasien dengan data diri, NIK, nomor HP, alamat, email, dan kata sandi.

![Halaman registrasi pasien](resources/screenshots/registrasi.png)

### Dashboard admin

Ringkasan jumlah poli, dokter, pasien, dan obat, serta daftar obat yang stoknya habis.

![Dashboard admin](resources/screenshots/dashboard-admin.png)

### Dashboard dokter

Ringkasan jadwal praktik, status pemeriksaan, dan pasien yang menunggu diperiksa.

![Dashboard dokter](resources/screenshots/dashboard-dokter.png)

### Dashboard pasien

Ringkasan pendaftaran, status pemeriksaan, dan pendaftaran terakhir pasien.

![Dashboard pasien](resources/screenshots/dashboard-pasien.png)
