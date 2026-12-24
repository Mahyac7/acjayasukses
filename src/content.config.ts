import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import { z } from 'astro/zod';

export const KATEGORI = [
  'AC Split',
  'AC Inverter',
  'AC Cassette',
  'AC Floor Standing',
  'AC Split Duct',
  'AC VRV / VRF',
  'Chiller',
  'Sistem Ventilasi',
] as const;

const produk = defineCollection({
  loader: glob({ base: './src/content/produk', pattern: '**/*.md' }),
  schema: z.object({
    nama: z.string(),
    merek: z.string(),
    kategori: z.enum(KATEGORI),
    kapasitas: z.string().optional(),
    harga: z.number().nonnegative().optional(),
    gambar: z.string().optional(),
    ringkasan: z.string(),
    spesifikasi: z
      .array(z.object({ label: z.string(), nilai: z.string() }))
      .default([]),
    unggulan: z.boolean().default(false),
    tampil: z.boolean().default(true),
    urutan: z.number().default(100),
  }),
});

export const collections = { produk };
