set -euo pipefail
DEST="${1%/}"
# Pengaman: tujuan harus sub-folder di dalam home, bukan home itu sendiri atau public_html
case "$DEST" in "$HOME"/?*) ;; *) echo "Tujuan tidak aman: $DEST"; exit 1;; esac
if [ "$DEST" = "$HOME/public_html" ]; then echo "Tujuan tidak aman: $DEST"; exit 1; fi
[ -d "$DEST" ] || { echo "Folder tujuan tidak ada: $DEST"; exit 1; }
[ -s "$HOME/deploy.tgz" ] || { echo "Arsip deploy tidak ditemukan"; exit 1; }
# Hapus isi lama (kecuali .well-known untuk SSL, cgi-bin, error_log), lalu ekstrak versi baru
find "$DEST" -mindepth 1 -maxdepth 1 ! -name .well-known ! -name cgi-bin ! -name error_log -exec rm -rf -- {} +
tar -xzf "$HOME/deploy.tgz" -C "$DEST" --no-same-owner
rm -f "$HOME/deploy.tgz"
echo "Deploy selesai: $(find "$DEST" -type f | wc -l) file di $DEST"
