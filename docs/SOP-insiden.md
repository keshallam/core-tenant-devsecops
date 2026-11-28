# SOP Respons Insiden — CORE Tenant

Dokumen ini menjelaskan **siapa melakukan apa** ketika sistem monitoring
(Grafana + Loki) mendeteksi kejadian keamanan atau gangguan pada CORE Tenant.

## 1. Peran

| Peran | Tugas |
|---|---|
| **Petugas jaga (on-call)** | Menerima notifikasi Discord, melakukan triase, menjalankan playbook Ansible |
| **Pengembang** | Memperbaiki akar masalah (kode/konfigurasi) dan merilis ulang lewat pipeline |
| **Penanggung jawab sistem** | Memutuskan eskalasi, komunikasi ke pengguna, menyetujui pembukaan blokir |

> Dalam proyek akademik ini, ketiga peran dijalankan oleh tim mahasiswa.

## 2. Tingkat keparahan

| Tingkat | Contoh | Target respons |
|---|---|---|
| **critical** | Akun dikunci karena login gagal berulang (`login-lockout`) | ≤ 15 menit |
| **high** | Brute force terdeteksi (`bruteforce-login`), lonjakan error 5xx (`http-5xx`) | ≤ 30 menit |
| **medium** | Pemindaian URL (`scanning-404`), rate limit sering terpicu (`rate-limit-429`) | ≤ 1 hari kerja |

## 3. Alur umum

```
Deteksi (Loki + aturan Grafana) -> Notifikasi Discord -> Triase (dashboard)
  -> Penahanan (playbook Ansible) -> Pemulihan -> Verifikasi -> Catatan pasca-insiden
```

Semua perintah dijalankan dari folder proyek (`C:\laragon\www\bpbatam`) di PowerShell.
Image alat Ansible dibangun sekali: `docker build -t core-tenant/ansible:local docker/ansible`

---

## SOP-01 — Brute force / lockout login

**Pemicu:** alert `Brute force login terdeteksi` atau `Akun dikunci karena login gagal berulang`.

1. **Triase** — buka Grafana `http://127.0.0.1:3000` → dashboard *CORE Tenant - Keamanan & Log*:
   - tabel **Top IP login gagal**: IP mana, username apa yang dicoba
   - panel **Kejadian keamanan terbaru**: apakah ada login **berhasil** dari IP yang sama setelah rangkaian gagal (indikasi akun berhasil dibobol)
2. **Penahanan** — blokir IP penyerang di Nginx (tanpa downtime):
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=<IP>"
   ```
3. **Bila ada login berhasil yang mencurigakan** — reset password akun tersebut lewat menu
   *Management User* (tercatat otomatis sebagai `mereset password user`), lalu periksa
   Activity Log akun itu (ekspor data, akses dokumen).
4. **Verifikasi** — akses dari IP tersebut menghasilkan HTTP 403; alert kembali *Normal*.
5. **Buka blokir** (setelah disetujui penanggung jawab):
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook blokir-ip -Vars "ip=<IP> aksi=buka"
   ```

## SOP-02 — Rilis bermasalah (lonjakan error 5xx) dan rollback

**Pemicu:** alert `Lonjakan error server (HTTP 5xx)`, biasanya setelah rilis.

1. **Triase** — Grafana Explore: `{service="core-app"} | json | level_name=~"ERROR|CRITICAL"`
   untuk melihat pesan error; cek apakah waktunya bertepatan dengan rilis terakhir.
2. **Pemulihan cepat (rollback)** — kembalikan ke image sebelum rilis terakhir:
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook rollback
   ```
   Playbook otomatis memverifikasi health check Docker dan halaman login (HTTP 200).
3. **Akar masalah** — pengembang memperbaiki kode, commit, dan pipeline DevSecOps harus hijau
   sebelum rilis ulang:
   ```powershell
   powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook rilis
   ```
   Playbook `rilis` selalu membuat backup database dan titik rollback terlebih dahulu, dan
   melakukan **rollback otomatis** bila uji kesehatan versi baru gagal.

## SOP-03 — Rahasia bocor (password, APP_KEY, webhook, API key)

**Pemicu:** job *Secrets (Gitleaks)* gagal di pipeline, atau rahasia terlihat di tempat publik.

1. **Anggap rahasia sudah dikompromikan** — langsung ganti (rotasi) nilainya:
   password DB di `docker/mysql.env` + `docker/app.env`, `APP_KEY`, webhook Discord
   (hapus & buat ulang di Discord), API key LocationIQ.
2. Muat ulang kontainer: `docker compose up -d --force-recreate`.
3. Hapus rahasia dari riwayat Git (amend/rebase lalu `push --force-with-lease`) — seperti
   yang sudah dilakukan untuk AdminUserSeeder pada awal proyek.
4. Pastikan pipeline kembali hijau.

## SOP-04 — Pemindaian URL / flooding (404, 429)

1. Lihat panel **Path paling sering 404** dan IP-nya.
2. Bila terus berlanjut atau berasal dari satu IP → jalankan langkah penahanan SOP-01.
3. Rate limit Nginx (10 req/detik umum, 10 req/menit untuk `/login`) sudah membatasi dampak.

---

## 4. Backup sebelum tindakan berisiko

```powershell
powershell -ExecutionPolicy Bypass -File tools\ansible.ps1 -Playbook backup-db
```
Berkas tersimpan di `backups/db-YYYYMMDD-HHMMSS.sql` (tidak ikut Git maupun image Docker).

## 5. Catatan pasca-insiden (isi setiap insiden)

| Butir | Isi |
|---|---|
| Waktu deteksi / waktu pulih | |
| Alert yang terpicu | |
| Dampak (data/pengguna terdampak) | |
| Tindakan yang diambil (playbook, perintah) | |
| Akar masalah | |
| Pencegahan ke depan | |

## 6. Keterbatasan lingkungan uji

- Di Docker Desktop (Windows), IP yang terlihat aplikasi adalah IP gateway jaringan Docker,
  bukan IP asli klien. Memblokir IP tersebut saat uji akan memblokir **semua** akses dari laptop.
  Pada server Linux, IP yang tercatat adalah IP klien sebenarnya.
- Notifikasi dikirim ke Discord (dibuka lewat browser); belum ada eskalasi otomatis bila
  alert tidak ditanggapi.
