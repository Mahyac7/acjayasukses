import situs from '../data/situs.json';

export { situs };

export function formatRupiah(n?: number): string {
  if (n === undefined || n === null || n === 0) return 'Hubungi kami';
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(n);
}

export function waLink(pesan?: string): string {
  const nomor = situs.whatsapp.replace(/\D/g, '');
  const teks = pesan ?? `Halo ${situs.nama}, saya ingin bertanya tentang produk AC.`;
  return `https://wa.me/${nomor}?text=${encodeURIComponent(teks)}`;
}

export function slugKategori(k: string): string {
  return k.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
}
