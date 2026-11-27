# TP9DPBO2526C… — MVP Strict Passive View (Kandidat & Lowongan)

JANJI:
Saya Nadya Rizqitha Salsabila dengan NIM 2500991 mengerjakan Tugas Praktikum 8
dalam mata kuliah Desain Pemrograman Berorientasi Objek untuk keberkahanNya
maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.
Project Praktikum Desain Pemrograman Berbasis Objek (DPBO).

Aplikasi CRUD rekrutmen/HR dengan arsitektur **Model–View–Presenter (Strict Passive View)** menggunakan PHP native + PDO + MySQL. Terdiri dari dua modul:

| Modul | Keterangan |
|-------|------------|
| **Kandidat** | Modul bawaan starter, kini CRUD lengkap |
| **Lowongan** | Modul baru: data lowongan kerja (judul, departemen, lokasi, gaji, kuota, status) |


## Desain Program

```
project/
├── index.php                       # front controller + routing modul/aksi
├── models/
│   ├── DB.php                      # koneksi PDO + executeQuery (prepared statement)
│   ├── Kandidat.php, Lowongan.php  # entity
│   ├── KontrakModel.php            # interface model kandidat
│   ├── KontrakModelLowongan.php    # interface model lowongan
│   ├── TabelKandidat.php           # implementasi model kandidat (extends DB)
│   └── TabelLowongan.php           # implementasi model lowongan (extends DB)
├── presenters/
│   ├── KontrakPresenter.php, KontrakPresenterLowongan.php
│   └── PresenterKandidat.php, PresenterLowongan.php
├── views/
│   ├── KontrakView.php, KontrakViewLowongan.php
│   └── ViewKandidat.php, ViewLowongan.php
└── template/
    ├── skin.html, form.html                    # kandidat
    └── skin_lowongan.html, form_lowongan.html  # lowongan
```

### Prinsip Strict Passive View
- **View** hanya `file_get_contents()` template lalu `str_replace()` token (`{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, `{{NAMA}}`, dst.). Tidak ada `foreach`, `count()`, maupun `require_once` Model/Entity di `views/`. View hanya bergantung pada `KontrakView*`.
- **Presenter** mengambil data dari Model (lewat `KontrakModel*`), menghitung total, merakit baris `<tr>` (dan `<option>` status pada Lowongan), melakukan validasi dasar, lalu memanggil View.
- **Model** berisi seluruh query SQL dengan *prepared statement* (placeholder bernama).
- Seluruh komunikasi antar-komponen melalui interface (**Kontrak**): Presenter menerima `KontrakModel*` dan `KontrakView*` pada konstruktor.

## Alur Program
**Read (list)**: `index.php?module=…` → Presenter `tampilkan…()` → Model `getAll…()` → Presenter merakit baris tabel + total → `View::renderDaftar()` → HTML.

**Create/Update (form)**: link *Tambah*/*Edit* (`screen=add|edit&id=…`) → Presenter `tampilkanForm…()` (Update: ambil data via `get…ById()` untuk *prefill*) → `View::renderForm()`.

**Simpan/Hapus (POST)**: form mengirim `module`, `action` (`tambah` / `ubah` / `hapus`) dan field data → `index.php` memilih modul, mengonversi tipe data, memanggil method Presenter → Presenter validasi (trim, batas skor 0–100, nilai non-negatif, status valid) → Model `add/update/delete` → *redirect* ke halaman daftar (pola Post/Redirect/Get).

## Skema Tabel Baru: `lowongan`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | |
| judul | VARCHAR(100) | Nama posisi |
| departemen | VARCHAR(100) | |
| lokasi | VARCHAR(100) | |
| gajiBulanan | INT | Ditampilkan sebagai `Rp 12.000.000` |
| kuota | INT | Minimal 1 |
| status | VARCHAR(20) | `Dibuka` / `Ditutup` |


## DOKUMENTASI:
# ScreenRecord:
https://youtu.be/7LSD1EYfubQ
# ScreenShot:
![alt text](<dokumentasi/Screenshot 2026-11-27 221422.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 221530.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 221540.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 221647.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 221658.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 221710.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 221720.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 222221.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 222230.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 222311.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 222321.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 222333.png>)
![alt text](<dokumentasi/Screenshot 2026-11-27 222341.png>)