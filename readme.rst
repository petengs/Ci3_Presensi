# 🎓 Sistem Presensi Mahasiswa & Dosen (CodeIgniter 3)

Aplikasi web presensi berbasis **CodeIgniter 3** dan **MySQL** dengan role **Mahasiswa** dan **Dosen**.  
Didesain dengan tampilan modern (Bootstrap 5) dan fitur keamanan berbasis session & role.

---

## ✨ Fitur

### 👨‍🎓 Mahasiswa
- Login & Register akun mahasiswa.
- Input kode presensi dengan validasi:
  - Kode salah → notifikasi error.
  - Kode expired → notifikasi error.
  - Sudah presensi → notifikasi error.
  - Berhasil → notifikasi sukses dengan nama & jam presensi.
- Riwayat presensi dalam tabel.
- Logout.

### 👨‍🏫 Dosen
- Login & Register akun dosen.
- Dashboard untuk membuat sesi presensi (kode unik berlaku 20 menit).
- Tabel daftar sesi presensi.
- Detail sesi → daftar mahasiswa yang sudah presensi.
- Hapus sesi presensi.
- Logout.

### 🎨 UI/UX
- Tampilan modern dengan **Bootstrap 5**.
- Layout konsisten (header, footer, navbar).
- Alert notifikasi (success/error).
- Table responsive & styled.

---

## 🛠️ Teknologi
- **Backend:** CodeIgniter 3 (PHP)
- **Database:** MySQL
- **Frontend:** Bootstrap 5
- **Server:** Apache (Laragon/XAMPP)

---
