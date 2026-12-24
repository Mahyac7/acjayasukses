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

Setiap ada perubahan di branch `main` (termasuk dari panel admin), GitHub Actions otomatis build website dan meng-upload isi folder `dist/` ke hosting lewat FTP. Workflow-nya ada di `.github/workflows/deploy.yml`.

### 1. Buat akun FTP di cPanel

cPanel → **Files → FTP Accounts** → buat akun baru, isi **Directory** dengan `public_html` (hapus teks lain yang terisi otomatis). Catat username lengkap (mis. `deploy@domainanda.com`), password, dan server FTP (biasanya `ftp.domainanda.com`).

### 2. Simpan kredensial di GitHub

Repo → **Settings → Secrets and variables → Actions**:

| Tab | Nama | Isi |
| --- | --- | --- |
| Secrets | `FTP_SERVER` | `ftp.domainanda.com` |
| Secrets | `FTP_USERNAME` | username FTP lengkap |
| Secrets | `FTP_PASSWORD` | password FTP |
| Variables (opsional) | `FTP_PROTOCOL` | `ftps` (default). Ganti `ftp` jika upload gagal karena TLS |
| Variables (opsional) | `FTP_SERVER_DIR` | `./` (default). Isi `public_html/` jika akun FTP tidak diarahkan ke `public_html` |

Lalu buka tab **Actions → Deploy ke Dewaweb → Run workflow** untuk deploy pertama. Deploy berikutnya berjalan otomatis.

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
