# Crushing Validation System — Laravel 8 (Standar PFMEA)
**PT Astra Juoku Indonesia**

Proyek ini merupakan hasil migrasi arsitektur dari Python Flask ke **PHP Laravel 8** yang diselaraskan 100% dengan standar teknis, framework, versi Bootstrap, database MySQL, SSO Portal Utama, dan antarmuka **Inspinia Admin Theme** pada proyek **PFMEA** (`C:\PROJECT_MAGANG\PFMEA\pfmea`).

---

## 1. Spesifikasi Teknis & Database
- **Framework**: Laravel 8.83.29 (laravel/framework: ^8.54)
- **PHP**: PHP 8.0 / 8.2 (Laragon)
- **CSS Framework**: Bootstrap v4.1.0 (Inspinia Theme)
- **Frontend Assets**: Font Awesome, jQuery 3.6, MetisMenu, SweetAlert2, Select2, DataTables
- **Database Utama**: MySQL Laragon (`crushing_validation`)
- **Secondary DB (Shared Master Portal)**: MySQL `aji_db` (Koneksi `main_db` untuk data Department, Position, User Profile)
- **SSO (Single Sign-On)**: Standar Portal Utama AJI (`http://localhost:8000`)
  - Route SSO: `/loginPortalAJI` (Token Bearer / Encrypted validation ke `/api/user`)
  - Route Sync API: `/api/updateDataAPI` (Sinkronisasi otomatis user & struktur organisasi)
  - Route Exit: `/to-portal` (Logout sub-portal & redirect kembali ke Portal Utama)

---

## 2. Cara Menjalankan Aplikasi
Buka terminal / PowerShell pada folder proyek ini, lalu jalankan:
```bash
php artisan serve --host=0.0.0.0 --port=8002
```

Buka browser di alamat:
**http://127.0.0.1:8002** (atau http://localhost:8002)

*(Port 8002 digunakan secara default agar tidak bertabrakan dengan Portal Utama AJI yang berjalan di port 8000).*

---

## 3. Akun Pengguna untuk Login
Sistem mendukung login langsung (Username / NPK) maupun via SSO Portal AJI:

| Role | Username / NPK | Default Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | admin (NPK: ADMIN001) | admin123 | Akses penuh seluruh modul & master data |
| **Operator** | UMU (NPK: 22) | 22 (NPK sendiri) | Pembuatan E-Ticket & BOM part |
| **Operator** | HILMAN (NPK: 31) | 31 (NPK sendiri) | Pembuatan E-Ticket & BOM part |
| **Leader** | ENDANG (NPK: 20) | 20 (NPK sendiri) | Review eskalasi tiket, edit part, approval |
| **Leader** | ISKANDAR (NPK: 36) | 36 (NPK sendiri) | Review eskalasi tiket, edit part, approval |
| **MARIS** | Akun role maris | Sesuai NPK akun | Input nomor MARIS & cut-off closing period |

---

## 4. Alur Bisnis (Workflow)
1. **Production (Operator)**: Memilih Line, Model, dan Part BOM $\rightarrow$ Menambah ke Draft $\rightarrow$ Submit E-Ticket (CT-YYYYMMDD-XXXX).
2. **Pulling Validation**: Memeriksa kesesuaian fisik part $\rightarrow$ Validasi item (Validated / Rejected) $\rightarrow$ Unggah bukti foto part $\rightarrow$ Eskalasi ke Leader jika ada kendala.
3. **Leader Review**: Meninjau tiket eskalasi $\rightarrow$ Mengoreksi quantity / part $\rightarrow$ Approve tiket (Tercatat di Activity Log).
4. **MARIS Processing**: Menginput nomor transaksi MARIS $\rightarrow$ Menjalankan Cut-off Closing Periode secara berkala.
5. **Monitoring & Laporan**: Melacak seluruh riwayat tiket dan jejak audit aktivitas secara real-time serta ekspor laporan SFG.
