-- Revisi 27 Juli 2026
-- Tambahkan metadata skripsi pada tabel books.
-- Jalankan hanya jika kolom nim dan program_studi belum tersedia.

ALTER TABLE books
    ADD COLUMN nim VARCHAR(30) NULL AFTER penulis,
    ADD COLUMN program_studi VARCHAR(150) NULL AFTER nim;
