-- DATABASE FINAL PERPUSTAKAAN STMIK MARDIRA INDONESIA
-- Fitur: login admin, login mahasiswa berbasis scan KTM melalui kamera, katalog buku,
-- absensi pengunjung, peminjaman, pengembalian, denda otomatis, laporan pengunjung bulanan,
-- serta kategori buku dinamis yang dikelola admin.
-- Catatan: kategori awal sengaja kosong. Admin menambahkan kategori terlebih dahulu,
-- kemudian buku disimpan dengan category_id sesuai kategori yang dipilih.
-- Target: MySQL / MariaDB.

CREATE DATABASE IF NOT EXISTS perpustakaan_stmik_mardira CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_stmik_mardira;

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
    kelas VARCHAR(100) NULL,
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

CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE,
    deskripsi TEXT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE books (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    induk VARCHAR(20) NOT NULL UNIQUE,
    penerbit VARCHAR(255) NOT NULL,
    tgl_masuk DATE NOT NULL,
    tahun INT NOT NULL,
    kategori VARCHAR(120) NULL DEFAULT 'lainnya',
    category_id BIGINT UNSIGNED NULL,
    jumlah_eksemplar INT NOT NULL DEFAULT 1,
    cover_image VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_books_search (judul, penulis, induk),
    INDEX idx_books_category (category_id)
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

-- Data mahasiswa contoh untuk uji scan KTM. Kategori dan buku sengaja dikosongkan.
INSERT INTO anggotas (nama, nim, kelas, nomor_ktm, kode_ktm, program_studi, fakultas, alamat, no_telp, status_mahasiswa, created_at, updated_at)
VALUES
('Asep Mahendra', '2310123456', 'SI-1A', 'KTM-2310123456', '2310123456', 'Sistem Informasi', 'Ilmu Komputer', 'Pekanbaru', '08123456789', 'aktif', NOW(), NOW()),
('Ujang Pratama', '2310123457', 'TI-1A', 'KTM-2310123457', '2310123457', 'Teknik Informatika', 'Ilmu Komputer', 'Kopo', '08123456788', 'aktif', NOW(), NOW()),
('Taupik Apriansyah', '23110528', 'TI-1A', '23110528', '23110528', 'Teknik Informatika S1', '-', '-', '-', 'aktif', NOW(), NOW());
