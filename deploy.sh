#!/usr/bin/env bash
#
# Deploy sederhana dari GitHub ke VPS (Opsi A).
# Jalankan di server, di folder project:
#
#   bash deploy.sh                  # tarik kode terbaru + bangun cache
#   bash deploy.sh --composer       # sekaligus composer install
#   bash deploy.sh --migrate        # sekaligus migrate (BACKUP DATABASE DULU!)
#   bash deploy.sh --composer --migrate
#   bash deploy.sh --branch=main    # ganti branch
#   bash deploy.sh --force          # lanjut walau ada perubahan lokal di server
#
# Syarat di server: git, php 8.3, composer (jika pakai --composer), .env sudah ada.
#
set -euo pipefail

BRANCH="${DEPLOY_BRANCH:-main}"
RUN_COMPOSER=false
RUN_MIGRATIONS=false
FORCE=false

for arg in "$@"; do
  case "$arg" in
    --composer) RUN_COMPOSER=true ;;
    --migrate)  RUN_MIGRATIONS=true ;;
    --force)    FORCE=true ;;
    --branch=*) BRANCH="${arg#*=}" ;;
    -h|--help)
      cat <<'HELP'
Deploy dari GitHub ke VPS.
  bash deploy.sh                  tarik kode terbaru + bangun cache
  bash deploy.sh --composer       sekaligus composer install
  bash deploy.sh --migrate        sekaligus migrate (BACKUP DATABASE DULU!)
  bash deploy.sh --composer --migrate
  bash deploy.sh --branch=main    ganti branch
  bash deploy.sh --force          lanjut walau ada perubahan lokal di server
HELP
      exit 0 ;;
    *) echo "Opsi tidak dikenal: $arg (gunakan --help)" >&2; exit 1 ;;
  esac
done

cd "$(dirname "$0")"

echo "==> Deploy branch '$BRANCH' di $(pwd)"

if [ ! -d .git ]; then
  echo "ERROR: folder ini bukan repo git." >&2
  exit 1
fi

if [ ! -f .env ]; then
  echo "ERROR: .env tidak ditemukan. Deploy dibatalkan." >&2
  exit 1
fi

# Jangan menimpa perubahan yang dibuat langsung di server.
if [ "$FORCE" != true ] && [ -n "$(git status --porcelain --untracked-files=no)" ]; then
  echo "PERINGATAN: ada file ter-track yang berubah di server dan belum di-commit:" >&2
  git status --short --untracked-files=no >&2
  echo "Deploy dibatalkan agar perubahan itu tidak hilang." >&2
  echo "Simpan/periksa dulu, atau jalankan ulang dengan --force." >&2
  exit 1
fi

# Mode maintenance; situs selalu dinyalakan lagi walau deploy gagal.
php artisan down --retry=60 || true
trap 'php artisan up || true' EXIT

echo "==> Ambil kode terbaru dari GitHub"
git fetch origin "$BRANCH"
git checkout "$BRANCH"
git pull --ff-only origin "$BRANCH"

if [ "$RUN_COMPOSER" = true ]; then
  echo "==> composer install"
  composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

if [ "$RUN_MIGRATIONS" = true ]; then
  echo "PERINGATAN: migrate akan mengubah struktur database." >&2
  echo "Pastikan backup database sudah dibuat!" >&2
  sleep 3
  php artisan migrate --force
fi

echo "==> Bangun cache"
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link || true
php artisan queue:restart || true

# Pastikan folder tulis tetap bisa ditulis web server.
chmod -R ug+rwx storage bootstrap/cache || true

php artisan up
echo "==> Selesai. Website sudah aktif kembali."
