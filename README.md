# HRIS Terintegrasi AI (PT. Interskala Medika Indonesia)

Sistem Human Resource Information System (HRIS) berbasis web berbasis **Laravel 13** dengan
**AI Chat Assistant** yang di-hosting secara lokal melalui **Ollama** (model Qwen). Data
karyawan, SOP, dan kebijakan perusahaan tidak meninggalkan server (zero data leakage).

## Fitur Utama

- **Dashboard** — ringkasan total karyawan, pending approval, kehadiran harian (sesuai role).
- **Data Master** — divisi, departemen, sub-departemen, jabatan, shift, jadwal libur, tipe cuti, karyawan.
- **ESS** — pengajuan cuti, izin sakit, lembur, dll. dengan alur approval berjenjang + notifikasi.
- **Payroll & Absensi** — import absensi, kalkulasi gaji otomatis, slip gaji PDF.
- **Recruitment & Training** — pipeline rekrutmen, manajemen e-learning & pendaftaran pelatihan.
- **Operasional GA** — pemesanan meeting room, GA log book.
- **AI Chat Assistant (Ollama + Qwen)** — tanya-jawab kebijakan HR, RAG atas dokumen SOP/peraturan,
  drafting dokumen. Rate limit 20 pesan/jam/pengguna, konteks dokumen difilter sesuai role.
- **RBAC** — role Super Admin, HR, Manager, Employee, Staff GA/Legal.
- **Audit log** — pencatatan `activity_logs` untuk perubahan data sensitif.

## Requirements

| Komponen | Versi Minimal | Keterangan |
|---|---|---|
| PHP | **8.3** (disarankan 8.4) | CLI + ekstensi `pdo_mysql`, `mbstring`, `intl` |
| Composer | 2.x | |
| MySQL | **8.0+** | |
| Node.js & npm | 20.x | untuk build asset (Vite) |
| Redis | (opsional) | untuk cache/queue production |
| Ollama | terbaru | dijalankan lokal / jaringan internal |

### Requirement AI (Ollama)

- Ollama berjalan di host yang sama (`http://127.0.0.1:11434`) atau host internal.
- Model: `qwen2.5:1.5b` (sudah dikonfigurasi). Model lain yang didukung PRD seperti
  `qwen2.5:7b` juga bisa dipakai asalkan di-`pull` terlebih dahulu.

```bash
ollama pull qwen2.5:1.5b
ollama list      # pastikan model muncul
```

## Instalasi

Jalankan perintah berikut dari root project:

```bash
# 1. Install dependency PHP
composer install

# 2. Buat file konfigurasi environment
copy .env.example .env
# (Linux/macOS: cp .env.example .env)

# 3. Generate application key
php artisan key:generate

# 4. Atur koneksi database di file .env
#    DB_DATABASE=hrispetrus
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Jalankan migrasi database
php artisan migrate

# 6. Seeder (role, organisasi, shift, tipe cuti, user demo)
php artisan db:seed

# 7. Install dependency frontend & build asset
npm install
npm run build
```

### Konfigurasi environment wajib (.env)

```ini
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hrispetrus
DB_USERNAME=root
DB_PASSWORD=

# AI / Ollama (sudah disetel, sesuaikan bila host berbeda)
OLLAMA_HOST=http://127.0.0.1:11434
OLLAMA_MODEL=qwen2.5:1.5b
OLLAMA_TIMEOUT=60
OLLAMA_NUM_CTX=8192
# AI_RATE_LIMIT_PER_HOUR=20   # batas pesan AI per jam per pengguna
```

> Pastikan Ollama sudah berjalan sebelum mencoba fitur AI. Jika Ollama mati, sistem
> otomatis menampilkan pesan ramah "Asisten AI sedang dalam perawatan...".

## Menjalankan Aplikasi

### Development (dua terminal)

```bash
# Terminal 1: web server Laravel (bawa npm watch + queue)
composer run dev
# atau
php artisan serve
php artisan queue:listen   # wajib untuk notifikasi & generate payroll
```

```bash
# Terminal 2: hot-reload asset frontend
npm run dev
```

Buka `http://localhost:8000`.

### Production build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan migrate --force
```

## Akun Demo (hasil `php artisan db:seed`)

Semua password demo: `password`

| Email | Role |
|---|---|
| `admin@interskala.id` | Super Admin |
| `hr@interskala.id` | HR / People & Governance |
| `manager@interskala.id` | Manager / Supervisor |
| `employee@interskala.id` | Employee |
| `ga@interskala.id` | Staff GA |

## Menjalankan Test

```bash
# Seluruh suite test
php artisan test

# Hanya fitur AI
php artisan test --compact --filter="AiChat|OllamaService"
```

Test AI menggunakan HTTP fake — Ollama tidak perlu menyala saat test.

## Struktur Modul & Routing

Dokumen persyaratan produk lengkap ada di `prd.txt`. Ringkasan routing dapat dilihat dengan:

```bash
php artisan route:list
```

## Troubleshooting

- **"Unable to locate file in Vite manifest"** — jalankan `npm install` lalu `npm run build` (atau `npm run dev`).
- **AI menjawab "dalam perawatan"** — cek `ollama list`, pastikan `OLLAMA_MODEL` cocok dengan model terinstall,
  dan host `OLLAMA_HOST` dapat dijangkau (`Invoke-WebRequest http://127.0.0.1:11434/api/tags`).
- **Warning ekstensi `intl` gagal dimuat** — aktifkan ekstensi `intl` pada PHP yang dipakai (misal lewat pengaturan PHP Laragon).