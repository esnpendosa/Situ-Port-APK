# PortForge — Catalog Android Ports (Yii 2 + MySQL)

Situs katalog **Android ports** bergaya majalah dengan panel admin lengkap dan sistem monetisasi iklan.
Dibangun dengan **Yii 2** (PHP 8.1+) dan **MySQL/MariaDB** — tanpa Node.js, tanpa build step, tanpa cron. Cukup upload, import database, jalan.

> Semua konten bawaan (49 port, genre, komentar, iklan, cover & screenshot) adalah **fiksi orisinal** yang di-generate secara programatis (SVG). Tidak ada aset, logo, atau merek pihak ketiga.

> **Lisensi & Kontribusi:** Proyek ini **bukan open source**. Source code boleh dilihat untuk transparansi, tetapi **tidak boleh diperjualbelikan, didistribusikan ulang, direkayasa balik, di-scrape, atau dipakai untuk melatih/merekonstruksi kode dengan AI** tanpa izin tertulis dari pemilik. Semua kontribusi wajib menghubungi pemilik terlebih dahulu dan hanya di-push ke repo resmi oleh pihak yang berwenang. Baca [Lisensi dan Kontribusi](#15-lisensi-dan-kontribusi) serta [Proteksi Anti-Rekayasa Balik](#155-proteksi-anti-rekayasa-balik-dan-ai).

---

## 1. Fitur

**Situs publik**
- Beranda: hero + port unggulan, genre, rilis terbaru, ranking download, update terbaru, panduan, CTA kreator, newsletter.
- Katalog `/ports`: pencarian (judul, porter, studio, tag), filter genre, tab urutan (New, Last Update, Most Downloaded, Top Rated), **Load more** via AJAX (tanpa reload), jumlah hasil live.
- Halaman port `/port/<slug>`: cover, galeri screenshot dengan lightbox, spesifikasi, deskripsi, persyaratan, panduan instalasi bernomor, changelog, tombol download, rating bintang, komentar & pertanyaan (dengan tab), sidebar quick download + port terkait.
- **Download gate** `/download/<port>/<link>`: countdown (default 10 detik, bisa diubah), daftar link, sponsored offers, lalu tombol menuju **one-time link** `/go/<token>` (berlaku 30 menit) yang mencatat klik & mengarahkan ke file.
- Halaman statis yang bisa diedit dari admin: About, For Port Creators (form aplikasi), Install Guide, DMCA, Privacy, Terms, Disclaimer, Contact (form pesan), Request a Port (form request).
- Rating bintang (anti double-vote per IP+UA), komentar (bisa dimoderasi), newsletter subscribe.
- Dark mode (tersimpan di cookie), mobile bottom bar, pencarian header, `sitemap.xml`, `robots.txt`, halaman error ramah.
- SEO: meta title/description per halaman, Open Graph, JSON-LD `VideoGame` di halaman port, canonical.
- **Multilingual:** **Bahasa Indonesia** sebagai bahasa default dan **English**, dapat diganti lewat switcher di topbar (`/language/id`, `/language/en`) atau query `?lang=`. Terjemahan UI ada di `messages/id/app.php`, halaman statis di `messages/id/pages.php`, dan setting default di `messages/id/settings.php` (nilai kustom dari admin tidak ditimpa).
- Kontak pengembang: **aadscreet@gmail.com** — tampil di footer, halaman kontak, dan default `contact_email`.

**Monetisasi**
- 12 slot iklan (header, hero, in-feed setiap 6 kartu, sidebar, dalam artikel, atas download, gate banner, gate sidebar, **offers grid**, footer) — kelola dari admin.
- Dua format kreatif: **Image banner** (upload/URL, klik dilacak lewat `/ads/click/<id>`) atau **HTML / kode jaringan iklan** (AdSense, Ezoic, dll — dirender apa adanya).
- Tracking **impresi** (via `POST /api/ad-impression`, sekali per id per halaman) dan **klik**; rekap tampil di dashboard admin (impresi, klik, CTR).
- **House ads** bawaan yang mengarah ke halaman internal (timpa dengan iklan asli kapan saja).
- Saklar global `ads_enabled`, countdown gate, revenue share, dan kolom kode analytics/verifikasi.

**Panel admin** (`/admin`)
- Dashboard: statistik, port terpopuler, genre, komentar terbaru, aktivitas iklan, inbox yang butuh perhatian, quick actions.
- Ports: CRUD lengkap (semua field, upload cover & multi-screenshot, atau biarkan artwork SVG ter-generate otomatis), featured toggle, publish/draft, urutan & hapus download link, hapus port.
- Genres: CRUD dengan warna, ikon SVG (pilih dari pustaka ikon), slug, urutan.
- Ads: CRUD kreatif image/HTML, pilih slot, toggle aktif, hapus, salin kode slot.
- Comments: filter status/tipe/pencarian, approve, pending, spam, hapus.
- Pages: edit 9 halaman statis dengan konten HTML (`<h2>`, `<p>`, `<ul>`, `<a>`, `<code>`, …); halaman Contact, Requests, dan Authors otomatis menampilkan form di bawah konten.
- Inbox: Creator applications, Port requests, Contact messages, Newsletter subscribers — tandai handled / hapus.
- Settings: identitas situs, monetisasi, tampilan & komentar, integrasi kode analytics, ganti username/password admin.
- Login dengan rate-limit percobaan, remember me 30 hari, CSRF di semua form.

---

## 2. Kebutuhan

| Komponen | Versi |
|---|---|
| PHP | 8.1 atau lebih baru (diuji di 8.3) |
| Ekstensi PHP | `pdo`, `pdo_mysql`, `mbstring`, `json`, `fileinfo` |
| Database | MySQL 5.7+ / 8.x atau MariaDB 10.3+ |
| Web server | Apache with `mod_rewrite` (Laragon, cPanel) atau Nginx |
| Composer | Hanya jika ingin install ulang `vendor/` |

`vendor/` sudah tersertakan di folder ini, jadi **tidak perlu `composer install`** saat deploy.

---

## 3. Struktur folder

```
/ (document root)
├─ index.php              Front controller web
├─ router.php             Router untuk `php -S` (dev)
├─ yii                    CLI Yii
├─ .htaccess              Rewrite + blokir folder internal (Apache)
├─ .gitignore             File runtime/upload/rahasia yang tidak ikut di-commit
├─ LICENSE                Notice lisensi proprietary (teks lengkap di bagian 15)
├─ config/                web.php, console.php, db.php, params.php, bootstrap.php
├─ controllers/           Publik + subfolder admin/
├─ models/                ActiveRecord (Port, Genre, Ad, Comment, Page, Setting, User, …)
├─ views/                 Layout & view publik + admin
├─ components/            Site, Art (SVG generator), Icon (inline SVG icon set), Upload, AdminBaseController
├─ commands/              SeedController (`php yii seed`), AssetsController
├─ migrations/            m261230_000001_init_portforge.php
├─ assets/
│  ├─ css/app.css         Stylesheet publik (edit warna di sini)
│  ├─ css/admin.css       Stylesheet admin
│  ├─ js/app.js, admin.js
│  ├─ img/favicon.svg     Logo/favicon
│  ├─ covers/ screens/ ads/  Artwork SVG hasil seed / generate
│  └─ uploads/            File upload admin (JPG/PNG/WebP/GIF)
├─ files/                 Contoh file zip demo
├─ install/portforge.sql  Dump database lengkap (skema + data)
└─ runtime/               Cache, log, session (harus writable)
```

---

## 4. Menjalankan secara lokal (Laragon)

1. Pastikan **Apache** dan **MySQL** Laragon berjalan.
2. Buat database kosong bernama `portforge` (utf8mb4), lalu pilih salah satu:
   - **Cara cepat (disarankan):** import `install/portforge.sql` lewat phpMyAdmin / HeidiSQL / CLI:
     ```powershell
     mysql -u root -e "CREATE DATABASE IF NOT EXISTS portforge CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
     mysql -u root portforge < install\portforge.sql
     ```
   - **Cara dari kode:** jalankan migrasi lalu seed:
     ```powershell
     php yii migrate --interactive=0
     php yii seed
     ```
3. Sesuaikan koneksi database di `config/db.php` bila perlu. Default: `mysql:host=127.0.0.1;port=3306;dbname=portforge`, user `root`, password kosong. Bisa dioverride lewat environment variable:
   - `PORTFORGE_DB_DSN`, `PORTFORGE_DB_USER`, `PORTFORGE_DB_PASS`
4. Arahkan **document root** situs ke folder proyek ini. Di Laragon, buat virtual host agar `.htaccess` dan pretty URL bekerja:
   - Klik kanan ikon Laragon → **Tools → Quick app → Virtual Host** tidak cocok untuk folder ber-spasi; cara termudah: buat file `C:\laragon\etc\apache2\sites-enabled\portforge.test.conf` (atau lewat menu **Apache → sites-enabled**) berisi:
     ```apache
     <VirtualHost *:80>
         DocumentRoot "C:/laragon/www/android port"
         ServerName portforge.test
         <Directory "C:/laragon/www/android port">
             AllowOverride All
             Require all granted
         </Directory>
     </VirtualHost>
     ```
     lalu restart Apache dan buka `http://portforge.test`.
   - Alternatif tanpa vhost: jalankan server built-in PHP dari folder proyek:
     ```powershell
     php -S 127.0.0.1:8080 router.php
     ```
     lalu buka `http://127.0.0.1:8080`.
5. Login admin di `/admin/login` dengan kredensial default:
   - **Username:** `admin`
   - **Password:** `admin123`
   - Segera ganti lewat **Settings → Account**.

> Di host `localhost`, `127.0.0.1`, `*.local`, atau `*.test`, mode debug Yii aktif otomatis. Di domain live, debug nonaktif otomatis (halaman error ramah, detail error masuk `runtime/logs/`). Paksa dengan environment variable `PORTFORGE_DEBUG=1` atau `0` bila perlu.

---

## 5. Deploy ke shared hosting (cPanel / Direktori)

1. Upload **seluruh isi folder** ini ke `public_html` (atau subdomain document root).
2. Buat database MySQL + user di cPanel, lalu import `install/portforge.sql` via phpMyAdmin.
3. Edit `config/db.php`:
   ```php
   'dsn'      => 'mysql:host=localhost;dbname=nama_db;charset=utf8mb4',
   'username' => 'user_db',
   'password' => 'password_db',
   ```
   (atau set `PORTFORGE_DB_*` bila hosting mendukung environment variable).
4. Pastikan `.htaccess` ikut ter-upload (file tersembunyi) dan `mod_rewrite` aktif. Jika server memakai PHP sebagai CGI/FastCGI, blokir folder internal di `.htaccess` tetap bekerja lewat `RewriteRule ... [F]`.
5. Set permission `runtime/` dan `assets/uploads/` ke `755` (atau `775`).
6. Buka domain → selesai. Ganti password admin.
7. (Opsional) tambahkan `install/.htaccess` berisi `Require all denied` atau hapus folder `install/` setelah import database. `.htaccess` root sudah memblokir akses web ke `install/`.

**Jika subdomain mengarah ke folder lain:** pastikan document root mengarah ke folder proyek (bukan ke `public/`), karena `index.php` ada di root.

---

## 6. Deploy ke VPS (Nginx + PHP-FPM)

```nginx
server {
    listen 80;
    server_name example.com;
    root /var/www/portforge;      # root proyek, bukan subfolder
    index index.php;

    client_max_body_size 24m;

    # Blokir file/folder internal (Nginx tidak membaca .htaccess)
    location ~ ^/(config|commands|components|controllers|migrations|models|views|runtime|vendor|tests|install)/ {
        deny all;
        return 404;
    }
    location ~* ^/(CLAUDE\.md|README\.md|composer\.(json|lock)|yii|router\.php|\.git.*|\.env.*)$ {
        deny all;
        return 404;
    }
    location ~ /assets/uploads/.*\.(php|phtml|phar)$ {
        deny all;
        return 403;
    }

    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;   # sesuaikan
    }

    location ~* \.(css|js|svg|webp|png|jpe?g|gif|woff2?)$ {
        expires 7d;
        access_log off;
        try_files $uri =404;
    }
}
```

Set environment (mis. di pool PHP-FPM `env[...]`) atau isi `config/db.php`. Jalankan `chown -R www-data:www-data /var/www/portforge` lalu `chmod -R 775 runtime assets/uploads`. Aktifkan HTTPS (certbot).

---

## 7. Panduan monetisasi iklan

Buka **Admin → Monetisasi → Ads & kreatif** (`/admin/ads/index`).

**Slot yang tersedia** (`Site::adSlots()`):

| Kode slot | Lokasi | Ukuran rekomendasi |
|---|---|---|
| `header` | Leaderboard di bawah navigasi (semua halaman) | 970×120 / 728×90 |
| `home_hero` | Beranda, di bawah hero | 970×120 |
| `home_mid` | Beranda, tengah halaman | 970×120 |
| `in_feed` | Di dalam grid katalog, setiap 6 kartu | 640×300 (landscape) |
| `catalog_sidebar` | Sidebar katalog | 300×250 / 300×300 |
| `port_inline` | Di dalam artikel halaman port | 728×160 |
| `port_above_downloads` | Halaman port, di atas daftar download | 728×160 |
| `port_sidebar` | Sidebar halaman port | 300×250 / 300×300 |
| `download_gate` | Banner utama halaman download | 728×160 |
| `download_gate_side` | Sidebar halaman download | 300×300 |
| `offers` | Grid sponsored offers di halaman download (maks. 4 kartu aktif) | 640×300 |
| `footer` | Leaderboard di atas footer | 970×120 |

**Cara memasang iklan asli (AdSense / jaringan lain):**
1. Buat kreatif baru → pilih slot → pilih format **HTML / ad network code**.
2. Tempel kode iklan (mis. `<ins class="adsbygoogle" …></ins><script>…</script>`).
3. Simpan. Kode dirender apa adanya di slot, tanpa redirect pelacak (klik dihitung oleh jaringan iklan Anda). Impresi tetap dihitung oleh situs.
4. Pause/hapus house ad lama pada slot yang sama bila ingin hanya iklan jaringan yang tampil. Bila beberapa kreatif aktif dalam satu slot non-`offers`, salah satu dipilih acak per halaman.

**Format gambar:** unggah banner atau isi URL/path gambar, lalu isi **Destination URL** (boleh URL eksternal `https://…`, path internal seperti `contact`, `authors`, `guide`, `requests`, `home`). Semua klik gambar melewati `/ads/click/<id>` (`rel="nofollow sponsored"`), lalu dihitung dan di-redirect 302.

**Kontrol lain di Settings → Monetization**
- **Show ads site-wide** (`ads_enabled`): saklar global semua slot.
- **Download gate countdown** (`countdown_seconds`, 0–120): lama countdown sebelum tombol download terbuka.
- **Creator revenue share** (`revenue_share`): angka yang ditampilkan di halaman kreator.
- **Analytics / verification code**: kode yang disisipkan sebelum `</body>` di semua halaman publik (GA4, Meta pixel, Search Console, auto-ads).

> Catatan: house ad bawaan memakai file SVG di `assets/ads/`. Jika Anda mengganti gambar/HTML, file lama boleh dibiarkan atau dihapus.

---

## 8. Kustomisasi tampilan

- **Warna & font utama:** `assets/css/app.css` bagian `:root` (`--bg`, `--surface`, `--ink`, `--violet`, `--lime`, `--coral`, `--teal`, …), dark theme di `[data-theme="dark"]`. Font dimuat dari Google Fonts (Bricolage Grotesque + DM Sans) dengan fallback sistem — bisa diganti di `views/layouts/main.php`.
- **Logo & favicon:** `assets/img/favicon.svg` (dan markup brand di `views/layouts/main.php` / `views/layouts/admin.php` untuk memakai file gambar sendiri).
- **Nama situs, tagline, meta description, email, Telegram, footer note:** Admin → Settings → General.
- **Halaman statis:** Admin → Pages. Konten berupa HTML (`<h2>`, `<p>`, `<ul>`, `<a href="…">`, `<strong>`, `<code>`); gaya tipografinya diatur kelas `.prose` di `assets/css/app.css`.
- **Artwork otomatis:** `components/Art.php` menghasilkan cover, screenshot, dan banner SVG. Port baru tanpa cover/screenshot otomatis dibuatkan file SVG di `assets/covers/` dan `assets/screens/` saat disimpan.
- **Placeholder iklan di halaman:** semua teks marketing (hero, CTA, FAQ) ada di `views/site/index.php` dan `views/site/page.php` (halaman statis di DB).

---

## 9. Perintah CLI

Jalankan dari folder proyek:

```powershell
php yii migrate --interactive=0      # buat/perbarui skema database
php yii seed                          # isi ulang data demo (genre, port, iklan, komentar, halaman, admin)
php yii assets/clear                  # hapus cache asset Yii (runtime/cache)
```

`php yii seed` **mengosongkan tabel konten** lalu mengisi ulang data demo — jangan dijalankan di database produksi yang sudah berisi konten.

---

## 10. Backup & restore database

```powershell
# Backup
mysqldump -u root --default-character-set=utf8mb4 portforge > backup-portforge.sql

# Restore
mysql -u root portforge < backup-portforge.sql
```

Di cPanel gunakan menu **Backup → Databases** atau phpMyAdmin → Export. Tidak ada cron yang dibutuhkan; semua proses berjalan sinkron saat request.

---

## 11. Keamanan & catatan teknis

- Password admin di-hash dengan `password_hash` (bcrypt). Login dibatasi percobaan gagal sementara per sesi.
- Semua form POST memakai CSRF token Yii; endpoint JSON (`/api/rate`, `/api/ad-impression`) menerima token lewat header `X-CSRF-Token` atau field `_csrf` (JS sudah mengirim keduanya).
- Upload gambar divalidasi MIME via `finfo`, maksimal 6 MB, hanya JPG/PNG/WebP/GIF, nama file diacak; `assets/uploads/.htaccess` mematikan eksekusi PHP di folder uploads.
- `config/`, `vendor/`, `runtime/`, `install/`, `*.md`, `composer.*`, `yii` tidak bisa diakses via web (aturan `.htaccess`; salin aturan `location` untuk Nginx).
- Output iklan HTML dan kode analytics dirender **apa adanya** — hanya tempel kode dari sumber tepercaya (admin).
- Token download disimpan di tabel `download_tokens` dan dihapus setelah dipakai; berlaku 30 menit.
- Untuk produksi: pastikan debug nonaktif (otomatis di domain publik), ganti password admin, dan gunakan HTTPS.

**Troubleshooting**

| Gejala | Solusi |
|---|---|
| Tampil halaman 404 Yii untuk semua URL | `mod_rewrite` belum aktif atau `AllowOverride All` belum diizinkan; di Nginx gunakan `try_files`. |
| Error "could not find driver" | Ekstensi `pdo_mysql` belum aktif di PHP. |
| Error koneksi database | Perbaiki kredensial di `config/db.php` (atau env `PORTFORGE_DB_*`). |
| Error permission / cache | Beri izin tulis pada `runtime/` dan `assets/uploads/`. |
| CSS/JS tidak berubah setelah edit | Cache-busting memakai `filemtime`; hard-refresh browser (Ctrl+F5) atau jalankan `php yii assets/clear`. |
| Ingin reset data demo | `php yii migrate --interactive=0` (jika perlu) lalu `php yii seed`. |

---

## 12. Desain Arsitektur Sistem

### 12.1 Ringkasan

PortForge adalah aplikasi web **monolit modular** berbasis **Yii 2** yang berjalan di atas **PHP 8.1+** dan **MySQL/MariaDB**. Tidak ada Node.js, build step, cron, queue, atau message broker; seluruh proses berjalan sinkron di dalam satu request HTTP.

Prinsip desain yang dipakai:

- **Server-side rendered (SSR)** — halaman publik dan admin dirender di server; JavaScript hanya meningkatkan interaksi (load more, rating, komentar, lightbox, countdown, tracking iklan).
- **Single codebase, dua kanal** — situs publik dan panel admin berada di aplikasi yang sama, dipisahkan oleh routing dan `AccessControl`.
- **Logika bisnis di server** — validasi, otorisasi, token unduhan, dan penghitung statistik tidak dapat dipercaya dari browser.
- **Defense in depth** — CSRF, honeypot, rate limit login, validasi MIME upload, blokir eksekusi di folder upload, blokir akses web ke folder internal, dan token sekali pakai.
- **Tanpa ketergantungan eksternal wajib** — database MySQL, filesystem lokal untuk aset/media/cache/log, dan `vendor/` sudah dibundel.

### 12.2 Diagram Arsitektur Tingkat Tinggi

```mermaid
flowchart TB
    subgraph CLIENT["Klien"]
        PUB["UI Publik<br/>HTML + CSS + JS"]
        ADM["Panel Admin<br/>HTML + CSS + JS"]
    end

    subgraph EDGE["Web Server"]
        WS["Apache / Nginx / PHP built-in server"]
        RW["Rewrite / try_files"]
        DENY["403 / 404<br/>akses internal diblokir"]
    end

    subgraph APP["Aplikasi Yii 2 (PHP 8.1+)"]
        FC["Front Controller<br/>index.php"]
        ROUTER["URL Manager / Router"]
        subgraph CTRL["Controller Layer"]
            PC["Publik<br/>Site, Catalog, Port, Download, Ads"]
            AC["Admin<br/>Auth, Dashboard, Ports, Genres, Ads, Comments, Pages, Inbox, Settings"]
            API["JSON API<br/>ApiController"]
        end
        subgraph COMP["Komponen Aplikasi"]
            SITE["Site<br/>settings, iklan, helper"]
            UPL["Upload<br/>validasi gambar"]
            ART["Art<br/>generator SVG"]
            ICON["Icon<br/>SVG icon set"]
        end
        subgraph DOMAIN["Model & Domain"]
            MODEL["ActiveRecord Models<br/>Port, Genre, Ad, Comment, Page, User, ..."]
            VAL["Validasi, query katalog, counter"]
        end
        VIEW["View Layer<br/>layouts, views, partials"]
    end

    subgraph DATA["Data & Media"]
        DB[("MySQL / MariaDB")]
        FS["Filesystem<br/>assets, runtime, files"]
    end

    subgraph EXT["Layanan Eksternal"]
        ADV["Jaringan iklan / pengiklan"]
        FILEHOST["Hosting file / URL unduhan"]
    end

    PUB --> WS
    ADM --> WS
    WS --> RW
    RW -->|"file statis diizinkan"| FS
    RW -.->|"path internal"| DENY
    RW -->|"route aplikasi"| FC
    FC --> ROUTER
    ROUTER --> PC
    ROUTER --> AC
    ROUTER --> API
    PC --> SITE
    PC --> MODEL
    AC --> SITE
    AC --> UPL
    AC --> ART
    AC --> ICON
    AC --> MODEL
    API --> MODEL
    SITE --> MODEL
    MODEL --> DB
    SITE --> FS
    UPL --> FS
    ART --> FS
    PC --> VIEW
    AC --> VIEW
    API --> VIEW
    VIEW --> PUB
    VIEW --> ADM
    PC -.->|"redirect 302"| FILEHOST
    VIEW -.->|"render iklan"| ADV
```

### 12.3 Layer dan Tanggung Jawab

| Layer | Lokasi utama | Tanggung jawab |
|---|---|---|
| Presentasi | `views/`, `views/layouts/`, `views/partials/`, `assets/css/`, `assets/js/` | Merender HTML, layout publik/admin, komponen UI, tema gelap/terang, interaksi AJAX. |
| HTTP & Routing | `index.php`, `router.php`, `.htaccess`, `config/web.php` | Front controller, rewrite URL cantik, aturan route, bootstrap aplikasi, konfigurasi komponen. |
| Controller publik | `controllers/SiteController.php`, `CatalogController.php`, `PortController.php`, `DownloadController.php`, `AdsController.php`, `ApiController.php` | Menangani halaman publik, katalog, detail port, komentar, rating, gate unduhan, klik iklan, endpoint JSON. |
| Controller admin | `controllers/admin/*.php` | CRUD konten, moderasi, inbox, pengaturan. Semua mewarisi `AdminBaseController` dan wajib login. |
| Komponen aplikasi | `components/Site.php`, `Upload.php`, `Art.php`, `Icon.php`, `AdminBaseController.php` | Helper setting/iklan, upload aman, generator artwork SVG, icon set, proteksi area admin. |
| Model & domain | `models/*.php` | ActiveRecord, relasi, validasi, query katalog/ranking/terkait, counter rating/unduhan, setting key-value. |
| Persistensi | `migrations/`, `install/portforge.sql`, MySQL/MariaDB | Skema 14 tabel, foreign key, index, data demo. |
| Penyimpanan file | `assets/covers/`, `assets/screens/`, `assets/ads/`, `assets/uploads/`, `files/`, `runtime/` | Aset publik, upload admin, file demo, cache, dan log. |
| CLI & operasional | `yii`, `commands/SeedController.php`, `commands/AssetsController.php`, `config/console.php` | Migrasi, seed data demo, pembersihan cache aset. |

### 12.4 Alur Request

1. Browser mengirim request ke web server (Apache/Nginx/PHP built-in).
2. File statis yang diizinkan (CSS, JS, gambar, SVG) dilayani langsung. Path internal (`config/`, `vendor/`, `runtime/`, `install/`, `controllers/`, dll.) diblokir oleh `.htaccess` atau aturan `location` Nginx.
3. Request aplikasi diteruskan ke `index.php`. Mode debug ditentukan dari host/env (`PORTFORGE_DEBUG`); di domain publik debug nonaktif.
4. Aplikasi Yii dimuat dengan komponen `request`, `session`, `user`, `db`, `cache`, `log`, `assetManager`, dan `urlManager`.
5. `urlManager` mencocokkan URL dengan aturan route di `config/web.php` lalu memanggil controller/action yang sesuai.
6. Untuk route `/admin/*`, `AdminBaseController` memeriksa login. Tamu diarahkan ke `/admin/login`; request AJAX mendapat JSON `401`.
7. Controller memvalidasi method, CSRF, dan input; memanggil model/komponen; lalu membaca atau menulis MySQL dan filesystem.
8. Controller merender view di dalam layout dan mengembalikan HTML, atau mengembalikan JSON untuk `ApiController`.
9. Error/warning dicatat ke `runtime/logs/app.log`; cache file berada di `runtime/cache`; session menggunakan penyimpanan session PHP.

### 12.5 Model Data

```mermaid
erDiagram
    GENRES ||--o{ PORTS : "mengelompokkan"
    PORTS ||--o{ DOWNLOAD_LINKS : "memiliki"
    PORTS ||--o{ DOWNLOAD_TOKENS : "menerbitkan"
    DOWNLOAD_LINKS ||--o{ DOWNLOAD_TOKENS : "dirujuk"
    PORTS ||--o{ PORT_RATINGS : "dinilai"
    PORTS ||--o{ COMMENTS : "memiliki"

    USERS {
        int id PK
        string username UK
        string password_hash
        string name
        string role
    }
    SETTINGS {
        string name PK
        text value
    }
    GENRES {
        int id PK
        string name
        string slug UK
        string color
        string color2
        string icon
        int sort_order
    }
    PORTS {
        int id PK
        int genre_id FK
        string title
        string slug UK
        string edition
        string version
        string size
        string android_req
        string porter
        string developer
        string status
        int featured
        int rating_sum
        int rating_count
        int views
        int downloads
        datetime created_at
        datetime updated_at
    }
    DOWNLOAD_LINKS {
        int id PK
        int port_id FK
        string label
        string type
        string url
        string size
        string version
        int sort_order
        int clicks
    }
    DOWNLOAD_TOKENS {
        string token PK
        int port_id
        int link_id
        datetime expires_at
        tinyint used
    }
    PORT_RATINGS {
        int id PK
        int port_id FK
        string ip_hash
        tinyint score
    }
    COMMENTS {
        int id PK
        int port_id FK
        int parent_id
        string name
        string email
        string type
        text body
        string status
        string ip_hash
    }
    ADS {
        int id PK
        string name
        string slot
        string format
        text html
        string image
        string url
        tinyint active
        int impressions
        int clicks
    }
    PAGES {
        string slug PK
        string title
        mediumtext body
        datetime updated_at
    }
    APPLICATIONS {
        int id PK
        string name
        string email
        string project
        string link
        text message
        string status
    }
    REQUESTS {
        int id PK
        string name
        string email
        string title
        text details
        string status
    }
    MESSAGES {
        int id PK
        string name
        string email
        string subject
        text body
        string status
    }
    SUBSCRIBERS {
        int id PK
        string email UK
        datetime created_at
    }
```

| Kelompok data | Tabel | Catatan |
|---|---|---|
| Konten | `ports`, `genres`, `download_links` | Port terhubung ke genre (`ON DELETE SET NULL`); link terhapus otomatis saat port dihapus (`CASCADE`). |
| Interaksi | `comments`, `port_ratings`, `subscribers` | Rating unik per `(port_id, ip_hash)`; komentar mendukung tipe `comment`/`question` dan status moderasi. |
| Monetisasi | `ads`, `download_tokens` | 12 slot iklan; token unduhan sekali pakai, berlaku 30 menit, disimpan tanpa foreign key fisik. |
| CMS | `pages`, `settings` | 9 halaman statis; setting key-value untuk identitas situs, tampilan, dan monetisasi. |
| Inbox | `applications`, `requests`, `messages` | Diisi dari form publik; dikelola admin dengan status `new`/`handled`. |
| Autentikasi | `users` | Password di-hash `password_hash` (bcrypt); role default `admin`. |

### 12.6 Topologi Deployment

```mermaid
flowchart LR
    U["Browser Pengunjung / Admin"] -->|"HTTPS"| WEB["Apache / Nginx<br/>document root = root proyek"]
    WEB --> PHP["PHP 8.1+<br/>mod_php / PHP-FPM"]
    PHP --> YII["Yii 2 Application"]
    YII --> DB[("MySQL / MariaDB")]
    YII --> DISK["Filesystem<br/>assets, runtime, files"]
    CLI["CLI<br/>php yii migrate / seed / assets clear"] --> YII
    YII -.-> EXT["Jaringan iklan & host file unduhan"]
```

- **Laragon / lokal:** Apache + MySQL, atau `php -S 127.0.0.1:8080 router.php`.
- **Shared hosting:** upload seluruh isi proyek ke `public_html`, import `install/portforge.sql`, sesuaikan `config/db.php`, pastikan `.htaccess` ikut ter-upload dan `runtime/` serta `assets/uploads/` dapat ditulis.
- **VPS:** Nginx + PHP-FPM, root proyek, salin aturan `location` untuk memblokir folder internal, aktifkan HTTPS, dan set environment `PORTFORGE_DB_*`.
- **Tidak ada cron/queue:** semua proses berjalan saat request; backup dilakukan manual dengan `mysqldump` atau menu backup hosting.

### 12.7 Karakteristik Non-Fungsional

| Aspek | Implementasi |
|---|---|
| Performa | Query terindeks, pagination katalog, file cache Yii, cache busting aset berbasis `filemtime`, aset statis dilayani langsung web server. |
| Keamanan | CSRF di form dan AJAX, `AccessControl` admin, rate limit login per sesi, honeypot form publik, validasi MIME upload, `.htaccess` anti-eksekusi di uploads, token unduhan atomik. |
| Reliabilitas | Foreign key untuk relasi konten, transaksi saat rating, update counter atomik, fallback artwork SVG bila cover/screenshot kosong. |
| Observabilitas | Log error/warning di `runtime/logs/app.log`; dashboard admin menampilkan statistik konten, unduhan, komentar, dan iklan. |
| Pemeliharaan | Pemisahan controller/model/view, komponen helper, migration, seed CLI, dan konfigurasi terpusat di `config/`. |

---

## 13. Flowchart

### 13.1 Flowchart Pengunjung Publik

```mermaid
flowchart TD
    START(["Pengunjung membuka situs"]) --> HOME["Beranda<br/>hero, port unggulan, rilis, ranking, genre"]
    HOME --> PICK{"Pilih aksi"}
    PICK -->|"Jelajahi katalog"| CAT["Halaman /ports<br/>cari, filter genre, urutkan"]
    PICK -->|"Baca halaman info"| PAGE["/about, /guide, /dmca, /privacy, /terms, /disclaimer, /contact, /authors, /requests"]
    PICK -->|"Berlangganan newsletter"| SUB["POST /subscribe"]
    CAT --> HAS{"Masih ada halaman?"}
    HAS -->|"Ya, klik Load more"| API["GET /api/ports<br/>JSON + partial HTML kartu"]
    API --> CAT
    HAS -->|"Tidak / selesai"| DETAIL["Halaman /port/{slug}<br/>detail, galeri, spesifikasi, changelog, link"]
    CAT --> DETAIL
    DETAIL --> ACT{"Aksi pengunjung"}
    ACT -->|"Beri rating"| RATE["POST /api/rate<br/>cek duplikat IP + UA"]
    ACT -->|"Kirim komentar / pertanyaan"| COM["POST /port/{slug}/comment<br/>honeypot + moderasi"]
    ACT -->|"Klik download"| GATE["Halaman gate<br/>/download/{port}/{link}"]
    ACT -->|"Kembali ke katalog"| CAT
    PAGE --> FORM{"Menampilkan form?"}
    FORM -->|"Ya: Contact / Authors / Requests"| SAVE["Simpan pesan / aplikasi / request ke inbox"]
    FORM -->|"Tidak"| DONE(["Selesai"])
    SUB --> DONE
    RATE --> DONE
    COM --> DONE
    SAVE --> DONE
    GATE --> DL["Lanjut ke Flowchart 13.2"]
```

### 13.2 Flowchart Download Gate dan Token Sekali Pakai

```mermaid
flowchart TD
    A(["Klik tombol Download di halaman port"]) --> B["GET /download/{port}/{link}"]
    B --> C{"Port published dan link milik port?"}
    C -->|"Tidak"| N404(["404 Not Found"])
    C -->|"Ya"| D["Buat token acak 40 karakter hex<br/>simpan port_id, link_id, expires_at +30 menit, used = 0"]
    D --> E["Render gate<br/>countdown, banner iklan, sponsored offers"]
    E --> F{"Pengunjung menunggu sampai countdown selesai?"}
    F -->|"Tidak, keluar"| X(["Alur berhenti"])
    F -->|"Ya, klik Continue to download"| G["GET /go/{token}"]
    G --> H{"Token ditemukan di database?"}
    H -->|"Tidak"| N404
    H -->|"Ya"| I{"Port masih published dan link masih ada?"}
    I -->|"Tidak"| N404
    I -->|"Ya"| J{"Token belum dipakai dan belum kedaluwarsa?"}
    J -->|"Tidak"| ERR["Flash error<br/>redirect ke halaman detail port"]
    J -->|"Ya"| K["UPDATE download_tokens SET used = 1<br/>WHERE token = ... AND used = 0"]
    K --> L{"Tepat 1 baris berubah?"}
    L -->|"Tidak, sudah dipakai / balapan"| ERR
    L -->|"Ya"| M["Increment clicks pada link<br/>dan downloads pada port"]
    M --> N{"URL file tujuan"}
    N -->|"Kosong atau pagar"| BACK["Redirect ke halaman port"]
    N -->|"URL relatif"| REL["Normalisasi ke URL internal"]
    N -->|"http / https"| EXT["Redirect 302 ke host file"]
    REL --> OK(["Pengunjung masuk ke file / halaman tujuan"])
    EXT --> OK
    BACK --> DONE2(["Selesai tanpa redirect file"])
```

> Catatan keamanan: token dibuat dengan `random_bytes(20)` (160-bit), disimpan di `download_tokens`, dan dikonsumsi secara atomik dengan syarat `used = 0`. Bahkan jika dua request memakai token yang sama bersamaan, hanya satu yang berhasil.

### 13.3 Flowchart Admin dan Pengelolaan Konten

```mermaid
flowchart TD
    A["Admin membuka /admin"] --> B{"Sudah login?"}
    B -->|"Belum"| L["/admin/login - maks. 5 percobaan gagal, blokir 120 detik"]
    L --> OK{"Username dan password valid?"}
    OK -->|"Tidak"| L
    OK -->|"Ya"| D["Dashboard admin - statistik, port populer, komentar, iklan, inbox"]
    B -->|"Ya"| D
    D --> M{"Pilih modul"}
    M -->|"Ports"| P["CRUD port, upload cover dan screenshot, link download - auto-generate SVG bila kosong, toggle publish dan featured"]
    M -->|"Genres"| G["CRUD genre, warna, ikon, slug, urutan"]
    M -->|"Ads"| AD["CRUD kreatif image atau HTML, pilih slot, toggle aktif"]
    M -->|"Comments"| C["Filter status, tipe, cari, approve, pending, spam, hapus"]
    M -->|"Pages"| PG["Edit 9 halaman statis HTML"]
    M -->|"Inbox"| IN["Applications, requests, messages, subscribers - tandai handled atau hapus"]
    M -->|"Settings"| S["Identitas situs, monetisasi, tampilan, analytics - ganti username dan password"]
    P --> DB["MySQL dan assets"]
    G --> DB
    AD --> DB
    C --> DB
    PG --> DB
    IN --> DB
    S --> DB
    DB --> D
    D --> OUT["Logout atau selesai"]
```

### 13.4 Flowchart Kontribusi Kode

```mermaid
flowchart TD
    A["Ingin berkontribusi"] --> B["Hubungi pemilik - email aadscreet@gmail.com atau GitHub"]
    B --> C{"Disetujui tertulis?"}
    C -->|"Tidak"| STOP["Jangan fork publik, publish kode, atau kirim PR"]
    C -->|"Ya"| D["Sepakati ruang lingkup, kanal kerja, dan hak kontribusi"]
    D --> E["Kerja di branch atau salinan privat yang disetujui"]
    E --> F["Kirim diff atau pull request ke repo resmi"]
    F --> G["Pemilik review dan uji perubahan"]
    G --> H{"Layak di-merge?"}
    H -->|"Tidak"| I["Revisi atau tolak"]
    I --> E
    H -->|"Ya"| J["Pemilik merge dan push ke repo resmi - github.com/esnpendosa/Situ-Port-APK"]
    J --> K["Kontribusi tercatat dan kredit diberikan"]
```

---

## 14. Use Case

### 14.1 Aktor

| Aktor | Deskripsi | Hak akses utama |
|---|---|---|
| **Pengunjung** | Pengunjung publik tanpa login. | Melihat halaman, mencari katalog, memberi rating, berkomentar, mengunduh lewat gate, mengisi form, berlangganan newsletter. |
| **Admin / Pemilik** | Pengguna terautentikasi di panel admin. | Mengelola seluruh konten, iklan, komentar, halaman, inbox, dan pengaturan situs. |
| **Sistem** | Proses internal aplikasi. | Membuat token, menghitung counter, menghasilkan artwork SVG, melayani sitemap/robots, mencatat log. |
| **Layanan eksternal** | Pihak di luar aplikasi. | Jaringan iklan (kreatif HTML), host file unduhan, browser/perangkat pengunjung. |

### 14.2 Diagram Use Case

```mermaid
flowchart LR
    VIS["Pengunjung"]
    ADM["Admin / Pemilik"]
    SYS["Sistem"]

    U1["UC-01 Lihat beranda"]
    U2["UC-02 Jelajahi katalog"]
    U3["UC-03 Lihat detail port"]
    U4["UC-04 Beri rating"]
    U5["UC-05 Kirim komentar"]
    U6["UC-06 Unduh lewat gate"]
    U7["UC-07 Baca halaman statis dan kirim form"]
    U8["UC-08 Berlangganan newsletter"]

    U9["UC-09 Login admin"]
    U10["UC-10 Lihat dashboard"]
    U11["UC-11 Kelola port"]
    U12["UC-12 Kelola genre"]
    U13["UC-13 Kelola iklan"]
    U14["UC-14 Moderasi komentar"]
    U15["UC-15 Kelola halaman statis"]
    U16["UC-16 Kelola inbox"]
    U17["UC-17 Pengaturan situs dan akun"]

    U18["UC-18 Sitemap dan robots"]
    U19["UC-19 Tracking impresi dan klik iklan"]
    U20["UC-20 Operasional CLI"]

    VIS --> U1
    VIS --> U2
    VIS --> U3
    VIS --> U4
    VIS --> U5
    VIS --> U6
    VIS --> U7
    VIS --> U8

    ADM --> U9
    ADM --> U10
    ADM --> U11
    ADM --> U12
    ADM --> U13
    ADM --> U14
    ADM --> U15
    ADM --> U16
    ADM --> U17
    ADM --> U20

    U1 -.-> U18
    U3 -.-> U18
    U4 -.-> SYS
    U5 -.-> SYS
    U6 -.-> SYS
    U13 -.-> U19
    U19 -.-> SYS
```

### 14.3 Daftar Use Case

| ID | Use Case | Aktor | Tujuan | Alur utama | Kondisi alternatif / aturan |
|---|---|---|---|---|---|
| UC-01 | Lihat beranda | Pengunjung | Melihat port unggulan, rilis, ranking, genre, dan statistik. | `GET /` → ambil featured, fresh, updated, top, genres, stats → render view. | Jika tidak ada port featured, sistem memakai top downloads. |
| UC-02 | Jelajahi katalog | Pengunjung | Mencari dan memfilter port. | `GET /ports?q=&genre=&sort=&page=` → query `Port::catalog()` → render grid. Klik Load more → `GET /api/ports`. | Sort tidak dikenal fallback ke `new`; halaman di luar jangkauan → 404. |
| UC-03 | Lihat detail port | Pengunjung | Melihat informasi lengkap dan link unduhan. | `GET /port/{slug}` → ambil port published + genre + links → tambah views sekali per sesi → render komentar, rating, port terkait. | Port draft/tidak ada → 404. |
| UC-04 | Beri rating | Pengunjung | Memberi nilai 1–5 bintang. | `POST /api/rate` dengan `port_id`, `score`, CSRF → cek duplikat hash IP+UA → transaksi insert + update counter. | Skor invalid → 422; sudah menilai → `ok:false, error:already`; port tidak ada → 404. |
| UC-05 | Kirim komentar / pertanyaan | Pengunjung | Berdiskusi di halaman port. | `POST /port/{slug}/comment` → honeypot, tipe, isi minimal 2 karakter → simpan `pending` bila moderasi aktif, atau `approved`. | Honeypot terisi / isi terlalu pendek → flash error dan redirect. |
| UC-06 | Unduh lewat gate | Pengunjung | Mendapatkan file melalui countdown dan token sekali pakai. | `GET /download/{port}/{link}` → buat token + render gate → countdown → `GET /go/{token}` → validasi → redirect file. | Link/port invalid → 404; token kedaluwarsa/terpakai → flash error dan kembali ke detail port. |
| UC-07 | Baca halaman statis dan kirim form | Pengunjung | Membaca About/Guide/DMCA/Privacy/Terms/Disclaimer dan mengirim Contact, Authors, Requests. | `GET /{slug}` → render halaman + form bila ada; `POST` → validasi + honeypot → simpan ke tabel inbox. | Field wajib kosong/email invalid → flash error; slug tidak dikenal → 404. |
| UC-08 | Berlangganan newsletter | Pengunjung | Mendaftarkan email untuk update. | `POST /subscribe` → validasi email → simpan ke `subscribers` bila belum ada. | Email invalid → flash error; email duplikat dianggap sudah terdaftar. |
| UC-09 | Login admin | Admin | Masuk ke panel admin. | `GET/POST /admin/login` → cek blokir sesi → verifikasi username + password → regenerasi session ID → redirect dashboard. | 5 kali gagal → blokir 120 detik; kredensial salah → pesan error. |
| UC-10 | Lihat dashboard | Admin | Melihat ringkasan operasional. | `GET /admin` → hitung statistik konten, komentar pending, inbox baru, impresi/klik iklan, CTR, port populer, aktivitas terbaru. | Belum login → redirect ke `/admin/login`. |
| UC-11 | Kelola port | Admin | Menambah, mengubah, menghapus, publish/draft, featured, dan mengatur link/artwork port. | `GET /admin/ports` (filter/cari) → `edit` → validasi + upload cover/screenshot + link → simpan; toggle status/featured; delete via POST. | Validasi gagal → flash error; cover/screenshot kosong → generate SVG otomatis; slug bentrok → suffix angka; delete/toggle non-POST diabaikan. |
| UC-12 | Kelola genre | Admin | Menambah, mengubah, menghapus genre. | `POST /admin/genres/save` → validasi slug unik, warna hex, ikon → simpan; `POST /admin/genres/delete`. | Slug bentrok → suffix angka; hapus genre → `ports.genre_id` menjadi `NULL`. |
| UC-13 | Kelola iklan | Admin | Mengelola kreatif iklan di 12 slot. | `GET /admin/ads` → `edit` → pilih slot/format image atau HTML, upload/URL, tujuan, aktif → simpan; toggle; delete via POST. | Validasi gagal → flash error; HTML dirender apa adanya hanya oleh admin tepercaya. |
| UC-14 | Moderasi komentar | Admin | Menyetujui, menahan, menandai spam, atau menghapus komentar. | `GET /admin/comments?status=&type=&q=` → filter; `POST /admin/comments/status` atau `/delete`. | Status tidak valid diabaikan; hanya method POST yang diproses. |
| UC-15 | Kelola halaman statis | Admin | Mengubah judul dan konten HTML 9 halaman statis. | `GET /admin/pages` → pilih slug → `POST` simpan judul + body + `updated_at`. | Slug tidak dikenal → 404; judul kosong memakai judul default. |
| UC-16 | Kelola inbox | Admin | Menindaklanjuti aplikasi kreator, request port, pesan kontak, dan subscriber. | `GET /admin/inbox?type=` → filter tipe; `POST /admin/inbox/status` (new/handled) atau `/delete`. | Tipe tidak dikenal → 404; subscriber tidak memiliki status. |
| UC-17 | Pengaturan situs dan akun | Admin | Mengubah identitas situs, monetisasi, tampilan, integrasi, dan kredensial admin. | `POST /admin/settings/save` untuk setting; `POST /admin/settings/password` untuk akun. | Password lama salah, password baru < 8 karakter, atau konfirmasi tidak cocok → flash error; username bentrok tidak diubah. |
| UC-18 | Sitemap dan robots | Sistem / Pengunjung | Menyediakan `sitemap.xml` dan `robots.txt` untuk SEO. | `GET /sitemap.xml` → daftar beranda, katalog, genre ber-port, port published, halaman; `GET /robots.txt` → aturan crawl + sitemap. | Hanya port published dan halaman yang ada yang dimasukkan. |
| UC-19 | Tracking impresi dan klik iklan | Sistem / Pengunjung | Menghitung performa iklan. | Impresi: `POST /api/ad-impression` dengan CSRF → increment bila iklan aktif. Klik: `GET /ads/click/{id}` → increment → redirect 302 ke tujuan. | Iklan tidak ada pada klik → 404; iklan nonaktif tidak dihitung impresinya. |
| UC-20 | Operasional CLI | Admin / Pengembang | Menyiapkan database, seed demo, dan membersihkan cache. | `php yii migrate --interactive=0`, `php yii seed`, `php yii assets/clear`. | `seed` mengosongkan tabel konten; jangan dijalankan di database produksi berisi konten. |

### 14.4 Detail UC-06 — Unduh Lewat Gate

| Bagian | Penjelasan |
|---|---|
| **Aktor** | Pengunjung (utama), Sistem, host file eksternal. |
| **Prasyarat** | Port berstatus `published`; link unduhan milik port tersebut ada. |
| **Pemicu** | Pengunjung menekan tombol download pada halaman port. |
| **Alur utama** | 1) `GET /download/{port}/{link}`. 2) Controller memvalidasi port dan link. 3) Sistem membuat token acak 160-bit dengan masa berlaku 30 menit. 4) Sistem merender gate berisi countdown, iklan, dan sponsored offers. 5) Setelah countdown selesai, pengunjung menekan tombol menuju `/go/{token}`. 6) Sistem memvalidasi token, port, link, status `used`, dan waktu kedaluwarsa. 7) Sistem mengonsumsi token secara atomik (`used = 1`), menambah counter klik link dan unduhan port. 8) Sistem redirect 302 ke URL file (eksternal atau path internal). |
| **Alur alternatif** | Port/link tidak valid → 404. Token tidak ada → 404. Token sudah dipakai atau kedaluwarsa → flash error dan redirect ke detail port. URL file kosong/`#` → redirect ke halaman port. |
| **Pascakondisi** | Token tidak dapat dipakai ulang; counter klik dan unduhan bertambah; pengunjung diarahkan ke file. |

### 14.5 Matriks Aktor dan Use Case

| Use Case | Pengunjung | Admin | Sistem |
|---|---|---|---|
| UC-01 s.d. UC-08 (publik) | Ya | Bisa menguji | Pendukung |
| UC-09 s.d. UC-17 (admin) | Tidak | Ya | Pendukung |
| UC-18 s.d. UC-19 (SEO & tracking) | Tidak langsung | Memantau | Ya |
| UC-20 (CLI) | Tidak | Ya | Pendukung |

---

## 15. Lisensi dan Kontribusi

> **License notice (English summary):** PortForge is **proprietary, source-available software**. You may **not** sell, resell, redistribute, reverse-engineer, scrape, use for AI/ML training or reconstruction, or create derivative works from any part of the source code without the copyright owner's prior written permission. Contributions require prior written approval. The full terms below are in Indonesian and prevail.

### 15.1 Ringkasan

PortForge — termasuk Source Code, dokumentasi, diagram, desain, dan aset orisinalnya — adalah karya berhak cipta milik **esnpendosa** ("Pemilik"). **Copyright © 2026 esnpendosa. All rights reserved.**

Proyek ini **source-available, bukan open source**. Melihat kode di repositori publik tidak memberikan hak untuk menjual, menyalin, mendistribusikan ulang, merekayasa balik, atau memakainya secara komersial. Hak apa pun yang tidak diberikan secara tegas dalam lisensi ini tetap milik Pemilik.

Repositori resmi: **https://github.com/esnpendosa/Situ-Port-APK**

### 15.2 Definisi

| Istilah | Arti |
|---|---|
| **Source Code** | Seluruh kode sumber PortForge di repositori resmi dan turunannya, termasuk PHP, JavaScript, CSS, SQL, view, konfigurasi, migration, command, dokumentasi, diagram, serta aset orisinal. |
| **Karya Turunan** | Modifikasi, terjemahan, porting, refactor, fork, gabungan, rewrite, atau karya lain yang meniru secara substansial Source Code atau bagian penting darinya. |
| **Penggunaan Komersial** | Penjualan, penawaran jual, lelang, persewaan, lisensi, sublisensi, penagihan akses, monetisasi Source Code atau Karya Turunan, termasuk menjadikannya template, script, bundle, kelas, atau layanan berbayar. |
| **Pemilik** | esnpendosa, pemegang hak cipta PortForge. |

### 15.3 Hal yang Dilarang

Tanpa izin tertulis sebelumnya dari Pemilik, Anda **DILARANG**:

1. **Menjual, menawarkan untuk dijual, memperjualbelikan, melelang, menyewakan, melepas, melisensikan, mensublisensikan, atau mengalihkan** Source Code atau Karya Turunan, sebagian atau seluruhnya, dalam bentuk apa pun — termasuk sebagai script, template, source code, paket, bundle, kursus, SaaS, atau jasa instalasi.
2. **Mendistribusikan ulang, mengunggah, mem-publish, mencerminkan (mirror), membuat fork publik, atau membagikan** Source Code di repositori lain, platform, marketplace, forum, grup chat, atau layanan hosting file.
3. **Melakukan rekayasa balik (reverse engineering)** dalam bentuk apa pun, termasuk dekompilasi, disassembling, deobfuscation, decoding, scraping, ekstraksi otomatis, atau memakai alat AI/LLM/code assistant untuk mengekstrak, merekonstruksi, menyalin, meringkas menjadi kode, atau membuat Karya Turunan yang substansial mirip.
4. **Menggunakan Source Code sebagai dataset** pelatihan, fine-tuning, embedding, RAG, prompt, atau bahan pengembangan model AI/ML lainnya.
5. **Menghapus, mengubah, menutupi, atau memalsukan** copyright, lisensi, atribusi, watermark, riwayat commit, atau notice kepemilikan lainnya.
6. **Mengklaim Source Code sebagai karya sendiri**, mendaftarkan hak cipta/merek atas Karya Turunan, atau menjual akses ke Source Code.
7. **Menggunakan nama, logo, atau merek PortForge** untuk produk atau layanan tanpa izin tertulis.
8. **Menggunakan Source Code untuk aktivitas melanggar hukum**, malware, penipuan, atau merugikan Pemilik maupun pihak lain.
9. **Membantu, menyuruh, atau memfasilitasi pihak lain** melakukan hal-hal yang dilarang di atas.

### 15.4 Hal yang Diizinkan

- **Melihat Source Code** di repositori resmi untuk keperluan evaluasi pribadi dan transparansi, tanpa menyalin, memodifikasi, atau memakainya.
- **Menjalankan, memodifikasi, men-deploy, atau memakai Source Code** hanya jika Anda adalah Pemilik atau telah memperoleh izin tertulis (misalnya perjanjian lisensi terpisah). Panduan instalasi di README ini bukan pemberian lisensi.
- **Komponen pihak ketiga** di `vendor/` tetap mengikuti lisensi masing-masing sebagaimana dijelaskan di bagian 15.7.

### 15.5 Proteksi Anti-Rekayasa Balik dan AI

Perlindungan diterapkan berlapis — hukum, arsitektur, keamanan aplikasi, dan operasional:

| Lapisan | Kontrol yang diterapkan | Fungsi |
|---|---|---|
| **Hukum** | Larangan di bagian 15.3, hak cipta, jejak commit, dan hak atribusi. | Memberikan dasar klaim dan efek jera. |
| **Arsitektur** | Logika bisnis sepenuhnya di PHP server; JavaScript hanya presentasi; token dan validasi di server. | Tidak ada rahasia bisnis yang ditaruh di browser. |
| **Keamanan aplikasi** | CSRF, `AccessControl` admin, rate limit login, honeypot, validasi MIME upload, blokir eksekusi upload, blokir folder internal, token 160-bit sekali pakai. | Mencegah eksploitasi dan penyalahgunaan alur. |
| **Isolasi data** | Kredensial DB melalui environment variable; `config/`, `vendor/`, `runtime/`, `install/` tidak dapat diakses via web; debug nonaktif di domain publik. | Mengurangi permukaan serangan. |
| **Rilis** | Obfuscation/encoder PHP dan minify JS/CSS untuk build produksi (opsional, di luar repositori); tanpa source map. | Menyulitkan pembacaan otomatis. |
| **Akses repositori** | Gunakan repositori privat untuk kode produksi; akses hanya untuk kontributor terverifikasi; tinjau akses secara berkala. | Membatasi siapa yang dapat melihat kode. |
| **Kontrak** | NDA/perjanjian kontributor; perjanjian lisensi tertulis untuk penggunaan komersial; watermark build. | Kontrol hukum tambahan. |

> **Catatan jujur:** Tidak ada lisensi, README, atau teknik obfuscation yang dapat 100% mencegah orang membaca kode yang tersedia publik atau memakai AI untuk memahaminya. Lisensi memberi **dasar hukum dan efek jera**; perlindungan teknis sejati bergantung pada kontrol akses (repositori privat, server aman, kredensial tidak bocor, build terproteksi). Jika Source Code tidak boleh dibaca pihak lain, **jangan simpan di repositori publik** — jadikan privat dan berikan akses hanya kepada kontributor terverifikasi.

### 15.6 Aturan Kontribusi

Kontribusi **hanya diterima melalui persetujuan tertulis terlebih dahulu** dari Pemilik.

1. **Hubungi Pemilik terlebih dahulu** melalui email **aadscreet@gmail.com** atau GitHub **https://github.com/esnpendosa** dengan subjek `[Kontribusi PortForge] Nama — Ringkasan Perubahan`.
2. Sertakan dalam pesan: latar belakang, rencana perubahan, file yang akan disentuh, estimasi waktu, dan cara pengujian.
3. **Tunggu persetujuan tertulis.** Sebelum disetujui, jangan membuat fork publik, mem-publish kode, atau mengirim pull request.
4. Setelah disetujui, Pemilik menentukan kanal kerja: branch di repositori resmi, salinan/fork privat yang disetujui, atau patch melalui email.
5. Kontributor wajib mematuhi lisensi ini dan tidak boleh menjual atau mendistribusikan ulang Source Code.
6. Kontribusi yang di-merge: kontributor tetap memegang hak cipta atas karyanya dan memberikan kepada Pemilik lisensi non-eksklusif, perpetual, worldwide, royalty-free, dan irrevocable untuk menggunakan, memodifikasi, mendistribusikan, serta melisensikan kontribusi tersebut sebagai bagian dari PortForge, kecuali disepakati lain secara tertulis.
7. Pemilik melakukan review, pengujian, dan merge. **Push ke branch utama repositori resmi `https://github.com/esnpendosa/Situ-Port-APK` hanya dilakukan oleh Pemilik atau kontributor yang diberi izin tertulis.**
8. Kredit kontributor dicantumkan pada commit/README bila relevan.

Checklist kontribusi yang disetujui:

- Jalankan `php -l` pada file PHP yang diubah dan uji alur utama secara manual.
- Jangan menyertakan kredensial, token, data pribadi, atau file `runtime/`/upload pengguna.
- Sertakan migration baru bila mengubah skema; jangan mengubah migration lama yang sudah dirilis.
- Jangan menambahkan kode pihak ketiga dengan lisensi yang tidak kompatibel.
- Perbarui README/dokumentasi bila perilaku aplikasi berubah.

### 15.7 Pihak Ketiga

- `vendor/yiisoft/yii2` dan `vendor/yiisoft/yii2-composer`: **BSD-3-Clause**.
- `vendor/bower-asset/jquery`, `inputmask`, `punycode`, `yii2-pjax`, dan `vendor/cebe/markdown`: **MIT**.
- `vendor/ezyang/htmlpurifier`: **LGPL-2.1-or-later**.
- Daftar lengkap dan versi dapat dilihat di `composer.lock` serta file lisensi di masing-masing folder `vendor/`.
- Lisensi PortForge tidak mengubah, mengurangi, atau menggantikan lisensi pihak ketiga. Jangan menjual atau mendistribusikan ulang komponen vendor terpisah di luar kepatuhan lisensinya.
- Aset visual bawaan (`assets/covers/`, `assets/screens/`, `assets/ads/`) adalah artwork fiksi orisinal yang di-generate secara programatis dan tidak memuat aset pihak ketiga.

### 15.8 Penegakan, Jaminan, dan Hukum yang Berlaku

- Pelanggaran terhadap lisensi ini merupakan pelanggaran hak cipta dan/atau pelanggaran kontrak lisensi. Pemilik berhak menuntut penghentian, penghapusan konten, ganti rugi, dan upaya hukum lain yang tersedia.
- Source Code disediakan **"AS IS"**, tanpa jaminan apa pun, baik tersurat maupun tersirat. Pemilik tidak bertanggung jawab atas kerugian langsung maupun tidak langsung yang timbul dari penggunaan Source Code.
- Jika salah satu ketentuan tidak dapat ditegakkan, ketentuan lain tetap berlaku.
- Lisensi ini tunduk pada hukum **Republik Indonesia**, tanpa mengurangi hak Pemilik untuk menuntut di yurisdiksi lain yang berwenang.
- Pemilik dapat memperbarui ketentuan ini untuk versi rilis berikutnya; versi yang telah dirilis tetap tunduk pada lisensi yang berlaku saat rilis, kecuali disepakati lain secara tertulis.

### 15.9 Kontak

| Keperluan | Kontak |
|---|---|
| Kontribusi kode | **aadscreet@gmail.com** — subjek `[Kontribusi PortForge] Nama — Ringkasan` |
| Perizinan komersial / lisensi tertulis | **aadscreet@gmail.com** |
| Laporan pelanggaran lisensi | **aadscreet@gmail.com** |
| GitHub | **https://github.com/esnpendosa** |
| Repositori resmi | **https://github.com/esnpendosa/Situ-Port-APK** |
