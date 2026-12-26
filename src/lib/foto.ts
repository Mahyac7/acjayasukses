import { existsSync } from 'node:fs';
import type { CollectionEntry } from 'astro:content';

// Satu foto per seri. Upload ke public/images/uploads/ dengan nama di bawah (.jpg, .png, atau .webp).
const SERI: [RegExp, string][] = [
  [/^FTC\d/i, 'daikin-ftc'],
  [/^FTKE\d/i, 'daikin-ftke'],
  [/^FTKH\d/i, 'daikin-ftkh'],
  [/^GWC-\d+N1A/i, 'gree-n1a'],
  [/^GWC-\d+F5S/i, 'gree-f5s'],
  [/^FAC-\d+FLOO/i, 'flife-floo'],
  [/^MSFQ-/i, 'midea-crn8'],
  [/^AH-A\d+BEY/i, 'sharp-bey'],
  [/^AN\d+CDG/i, 'hisense-cdg'],
  [/^BEST-/i, 'bestlife-qar3'],
  [/^SRK\d+CXP/i, 'mhi-cxp'],
];
const EKSTENSI = ['jpg', 'jpeg', 'png', 'webp'];

/** Foto produk: dari admin (kolom "Foto produk") dulu, lalu foto seri, lalu kosong (ilustrasi). */
export function fotoProduk(p: CollectionEntry<'produk'>): string | undefined {
  if (p.data.gambar) return p.data.gambar;
  const model = p.data.spesifikasi.find((s) => s.label === 'Model')?.nilai ?? '';
  const seri = SERI.find(([re]) => re.test(model))?.[1];
  if (!seri) return undefined;
  for (const ext of EKSTENSI) {
    if (existsSync(`public/images/uploads/${seri}.${ext}`)) return `/images/uploads/${seri}.${ext}`;
  }
  return undefined;
}
