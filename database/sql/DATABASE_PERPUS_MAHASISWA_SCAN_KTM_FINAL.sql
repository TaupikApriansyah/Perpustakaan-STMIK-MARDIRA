-- DATABASE FINAL SISTEM PERPUSTAKAAN MAHASISWA
-- Fitur: login admin, login mahasiswa berbasis scan KTM/barcode/RFID, katalog buku,
-- absensi pengunjung, peminjaman, pengembalian, denda otomatis, laporan pengunjung bulanan.
-- Hasil scan KTM dapat berupa NIM, kode_ktm, nomor_ktm, NIM|Nama, atau JSON {"nim":"...","nama":"..."}.
-- Data mahasiswa dapat diimpor admin melalui file CSV/XLS/XLSX dengan kolom sesuai template import.
-- Target: MySQL / MariaDB.

CREATE DATABASE IF NOT EXISTS perpus_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpus_mahasiswa;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE anggotas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    nim VARCHAR(50) NULL UNIQUE,
    nomor_ktm VARCHAR(100) NULL UNIQUE,
    kode_ktm VARCHAR(150) NULL UNIQUE,
    program_studi VARCHAR(150) NULL,
    fakultas VARCHAR(150) NULL,
    alamat TEXT NOT NULL,
    no_telp VARCHAR(20) NOT NULL,
    status_mahasiswa ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_anggotas_ktm (nim, nomor_ktm),
    INDEX idx_anggotas_prodi (program_studi)
);

CREATE TABLE books (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    induk VARCHAR(20) NOT NULL UNIQUE,
    penerbit VARCHAR(255) NOT NULL,
    tgl_masuk DATE NOT NULL,
    tahun INT NOT NULL,
    kategori ENUM('dongeng','cerpen','novel','komik','lainnya') NOT NULL DEFAULT 'lainnya',
    jumlah_eksemplar INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_books_search (judul, penulis, induk)
);

CREATE TABLE loans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    anggota_id BIGINT UNSIGNED NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    tanggal_pengembalian DATE NULL,
    denda DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam',
    returned_by ENUM('admin','mahasiswa') NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_loans_anggota FOREIGN KEY (anggota_id) REFERENCES anggotas(id) ON DELETE CASCADE,
    INDEX idx_loans_status (status),
    INDEX idx_loans_dates (tanggal_pinjam, tanggal_kembali, tanggal_pengembalian)
);

CREATE TABLE loan_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loan_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_loan_details_loan FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE,
    CONSTRAINT fk_loan_details_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

CREATE TABLE return_books (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loan_id BIGINT UNSIGNED NOT NULL,
    tanggal_pengembalian DATE NOT NULL,
    denda DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_return_books_loan FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE
);

CREATE TABLE visitor_attendances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    anggota_id BIGINT UNSIGNED NULL,
    nim VARCHAR(30) NOT NULL,
    nama VARCHAR(255) NOT NULL,
    program_studi VARCHAR(150) NULL,
    foto_verifikasi VARCHAR(255) NULL,
    metode_verifikasi ENUM('data_mahasiswa','foto','data_dan_foto') NOT NULL DEFAULT 'data_mahasiswa',
    status_verifikasi ENUM('valid','tidak_valid') NOT NULL DEFAULT 'valid',
    waktu_absen TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_visitor_attendances_anggota FOREIGN KEY (anggota_id) REFERENCES anggotas(id) ON DELETE SET NULL,
    INDEX idx_attendance_month (waktu_absen),
    INDEX idx_attendance_nim (nim),
    INDEX idx_attendance_prodi (program_studi)
);

-- Password hash dibuat oleh Laravel seeder. Hash di bawah ini hanya contoh hasil bcrypt untuk password: 123.
INSERT INTO users (name, email, email_verified_at, password, remember_token, created_at, updated_at)
VALUES ('Admin', 'admin@gmail.com', NULL, '$2y$12$5GGfaw/osYPUDq5MuESaQuDPWJ8yvE/nAcrIGO5ITF3rcjwc6AcIG', NULL, NOW(), NOW());

INSERT INTO anggotas (nama, nim, nomor_ktm, kode_ktm, program_studi, fakultas, alamat, no_telp, status_mahasiswa, created_at, updated_at)
VALUES
('Asep Mahendra', '2310123456', 'KTM-2310123456', '2310123456', 'Sistem Informasi', 'Ilmu Komputer', 'Pekanbaru', '08123456789', 'aktif', NOW(), NOW()),
('Ujang Pratama', '2310123457', 'KTM-2310123457', '2310123457', 'Teknik Informatika', 'Ilmu Komputer', 'Kopo', '08123456788', 'aktif', NOW(), NOW());

INSERT INTO books (judul, penulis, induk, penerbit, tgl_masuk, tahun, kategori, jumlah_eksemplar, created_at, updated_at)
VALUES
('Pemrograman Web', 'Budi Santoso', '150735', 'Ilham Media', '2026-06-01', 2024, 'lainnya', 10, NOW(), NOW()),
('Dasar Sistem Informasi', 'Siti Rahma', '150736', 'Penerbit Kampus', '2026-06-01', 2023, 'lainnya', 7, NOW(), NOW());
