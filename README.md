# Website AC Jaya Sukses

Website company profile dan katalog produk AC Jaya Sukses. Dibuat dengan [Astro](https://astro.build) (website statis) dan [Decap CMS](https://decapcms.org) untuk panel admin di `/admin`.

Semua teks, nomor kontak, alamat, statistik, dan produk saat ini masih **placeholder**. Ganti lewat panel admin atau edit file langsung.

## Halaman

| URL | Isi |
| --- | --- |
| `/` | Beranda: hero, statistik, tentang, layanan, kategori, produk unggulan, merek, CTA |
| `/produk/` | Katalog dengan filter kategori dan pencarian |
| `/produk/<id>/` | Detail produk, spesifikasi, tombol WhatsApp dengan pesan otomatis |
| `/kontak/` | Alamat, telepon, email, peta |
| `/admin/` | Panel admin untuk mengelola produk dan info perusahaan |

## Struktur konten

- `src/content/produk/*.md`: satu file per produk.
- `src/data/situs.json`: nama perusahaan, kontak, WhatsApp, statistik, daftar merek.
- `public/images/uploads/`: foto yang diunggah lewat admin.

## Menjalankan di komputer

```bash
npm install
npm run dev          # buka http://localhost:4321
```

Untuk mencoba panel admin secara lokal (tanpa login GitHub):

```bash
npx decap-server     # terminal 1
npm run dev          # terminal 2, lalu buka http://localhost:4321/admin/
```

## Publish ke hosting Dewaweb (cPanel)

Setiap ada perubahan di branch `main` (termasuk dari panel admin), GitHub Actions otomatis build website dan meng-upload isi folder `dist/` ke hosting lewat SSH (arsip tar, karena server tanpa rsync). Workflow-nya ada di `.github/workflows/deploy.yml`.

### 1. Buat SSH key di cPanel

Upload lewat FTP tidak dipakai karena firewall hosting menutup port data FTP dari luar (upload timeout). Deploy memakai rsync lewat SSH (port 22).

cPanel → **SSH Access → Manage SSH Keys → Generate a New Key**. Beri nama `github_deploy`, isi passphrase memakai **Password Generator** (cPanel mewajibkannya) dan simpan, lalu **Generate Key**. Di daftar Public Keys klik **Manage → Authorize**. Di daftar Private Keys klik **View/Download** dan salin seluruh isinya.

### 2. Simpan kredensial di GitHub

Repo → **Settings → Secrets and variables → Actions → New repository secret**:

| Secret | Isi |
| --- | --- |
| `SSH_PRIVATE_KEY` | Seluruh isi private key dari langkah 1 (termasuk baris `-----BEGIN` dan `-----END`) |
| `SSH_KEY_PASSPHRASE` | Passphrase yang diisi saat membuat key |
| `SSH_USER` | `rajaacco` (username cPanel) |

Host dan folder tujuan ada di `.github/workflows/deploy.yml` (`SSH_HOST`, `REMOTE_DIR`). Host key server dipasang tetap di workflow. Jika Dewaweb memindahkan server, deploy akan gagal dengan peringatan host key dan nilainya perlu diperbarui.

Lalu buka **Actions → Deploy ke Dewaweb → Run workflow**. Deploy berikutnya berjalan otomatis setiap ada perubahan di `main`. File `.well-known/` dan `cgi-bin/` di server tidak dihapus oleh deploy.

Pastikan SSL aktif di cPanel (**Security → SSL/TLS Status → Run AutoSSL**), karena `.htaccess` memaksa HTTPS.

### 3. Login admin

Panel admin login pakai akun GitHub lewat skrip PHP kecil di `/oauth/` (sudah ikut ter-upload).

1. Buat OAuth App di GitHub: **Settings → Developer settings → OAuth Apps → New OAuth App**.
   - Homepage URL: `https://domainanda.com`
   - Authorization callback URL: `https://domainanda.com/oauth/callback.php`
2. Salin **Client ID**, lalu klik **Generate a new client secret** dan salin secret-nya.
3. Di cPanel **File Manager**, buka folder home (satu tingkat **di atas** `public_html`), buat file `decap-oauth.php`:

   ```php
   <?php
   return [
     'client_id'     => 'ISI_CLIENT_ID',
     'client_secret' => 'ISI_CLIENT_SECRET',
     'site_url'      => 'https://domainanda.com',
   ];
   ```

   File ini sengaja di luar `public_html` supaya tidak bisa diakses dari internet dan tidak tertimpa saat deploy. Jangan commit file ini ke repo.
4. Buka `https://domainanda.com/admin/` → **Login with GitHub**. Akun yang login harus punya akses tulis ke repo ini.

Jika repo diubah jadi private, tambahkan `'scope' => 'repo,read:user',` di `decap-oauth.php`.

## Cara update katalog

1. Buka `/admin/` → login.
2. **Produk → New Produk**, isi nama, merek, kategori, harga, foto, dan spesifikasi → **Publish**.
3. GitHub Actions otomatis build dan upload ulang ke hosting. Perubahan tampil di website dalam 1–2 menit.

Tips:
- Kosongkan **Harga** untuk menampilkan "Hubungi kami" (cocok untuk produk proyek seperti VRV dan chiller).
- Matikan **Tampilkan di website** untuk menyembunyikan produk tanpa menghapusnya.
- Nyalakan **Tampilkan di beranda** untuk memasukkan produk ke bagian Produk Unggulan.
- Nomor WhatsApp diubah di **Pengaturan Situs → Info Perusahaan & Kontak**.

## Foto produk

Satu foto dipakai untuk semua kapasitas dalam satu seri. Upload ke `public/images/uploads/` dengan nama berikut (`.jpg`, `.png`, atau `.webp`):

| Seri | Nama file |
| --- | --- |
| Daikin Standard (FTC) | `daikin-ftc` |
| Daikin Beta Inverter (FTKE) | `daikin-ftke` |
| Daikin Alpha Inverter (FTKH) | `daikin-ftkh` |
| Gree Deluxe Standard (GWC-N1A) | `gree-n1a` |
| Gree Inverter F5S | `gree-f5s` |
| Flife FLOO | `flife-floo` |
| Midea MSFQ-CRN8 | `midea-crn8` |
| Sharp Garuda (AH-BEY) | `sharp-bey` |
| Hisense AN-CDG | `hisense-cdg` |
| Bestlife QAR3 | `bestlife-qar3` |
| Mitsubishi Heavy Duty SRK-CXP | `mhi-cxp` |

Seri tanpa foto memakai ilustrasi AC. Foto yang diisi di kolom **Foto produk** di admin menggantikan foto seri untuk produk itu saja. Foto di atas 300 KB otomatis diperkecil saat deploy; file asli di repo tidak diubah. Pemetaan model ke seri ada di `src/lib/foto.ts`.
