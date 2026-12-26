// Dijalankan setelah build: memperkecil foto besar di dist/images/uploads.
// File asli di public/ (dan di repo) tidak diubah.
import { readdir, stat, rename, unlink } from 'node:fs/promises';
import sharp from 'sharp';

const DIR = 'dist/images/uploads';
const MAKS_LEBAR = 1200;
let jumlah = 0;

for (const nama of await readdir(DIR)) {
  if (!/\.(jpe?g|png|webp)$/i.test(nama)) continue;
  const path = `${DIR}/${nama}`;
  const sebelum = (await stat(path)).size;
  if (sebelum < 300 * 1024) continue; // sudah kecil
  const img = sharp(path).rotate().resize({ width: MAKS_LEBAR, withoutEnlargement: true });
  const ext = nama.split('.').pop().toLowerCase();
  if (ext === 'png') img.png({ compressionLevel: 9, palette: true, quality: 85 });
  else if (ext === 'webp') img.webp({ quality: 82 });
  else img.jpeg({ quality: 82, mozjpeg: true });
  await img.toFile(`${path}.tmp`);
  const sesudah = (await stat(`${path}.tmp`)).size;
  if (sesudah < sebelum) {
    await rename(`${path}.tmp`, path);
    jumlah++;
    console.log(`${nama}: ${Math.round(sebelum / 1024)} KB -> ${Math.round(sesudah / 1024)} KB`);
  } else {
    await unlink(`${path}.tmp`); // hasil tidak lebih kecil, pakai yang asli
  }
}
console.log(`Foto diperkecil: ${jumlah}`);
