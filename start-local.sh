#!/usr/bin/env bash
set -e

echo "Mengecek database..."
php artisan perpus:check-db

echo "Membersihkan cache konfigurasi..."
php artisan optimize:clear

echo "Menyalakan project..."
php artisan serve
