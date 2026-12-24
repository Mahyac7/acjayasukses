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

## Deploy ke Netlify (disarankan)

Netlify dipakai karena menyediakan login GitHub untuk panel admin tanpa server tambahan.

1. Login ke [Netlify](https://app.netlify.com) → **Add new site → Import an existing project** → pilih repo ini.
   Build command: `npm run build`, publish directory: `dist`.
2. Buat OAuth App di GitHub: **Settings → Developer settings → OAuth Apps → New OAuth App**.
   - Homepage URL: URL situs Netlify Anda
   - Authorization callback URL: `https://api.netlify.com/auth/done`
3. Di Netlify: **Site configuration → Access & security → OAuth → Install provider** → pilih GitHub, isi Client ID dan Client Secret dari langkah 2.
4. Buka `https://<situs-anda>/admin/` dan login dengan akun GitHub yang punya akses tulis ke repo ini.

Jika nama repo berbeda dari `Mahyac7/ac-jaya-sukses-web`, ubah `backend.repo` di `public/admin/config.yml`.

## Cara update katalog

1. Buka `/admin/` → login.
2. **Produk → New Produk**, isi nama, merek, kategori, harga, foto, dan spesifikasi → **Publish**.
3. Netlify otomatis build ulang. Perubahan tampil di website dalam 1–2 menit.

Tips:
- Kosongkan **Harga** untuk menampilkan "Hubungi kami" (cocok untuk produk proyek seperti VRV dan chiller).
- Matikan **Tampilkan di website** untuk menyembunyikan produk tanpa menghapusnya.
- Nyalakan **Tampilkan di beranda** untuk memasukkan produk ke bagian Produk Unggulan.
- Nomor WhatsApp diubah di **Pengaturan Situs → Info Perusahaan & Kontak**.
