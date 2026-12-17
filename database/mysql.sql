CREATE DATABASE IF NOT EXISTS probite_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE probite_crud;

CREATE TABLE IF NOT EXISTS menu_nutrisi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    workspace_id CHAR(32) NOT NULL,
    nama_menu VARCHAR(64) NOT NULL,
    deskripsi VARCHAR(255) NOT NULL,
    kategori VARCHAR(64) NOT NULL,
    tujuan_diet VARCHAR(64) NOT NULL,
    bahan_utama VARCHAR(64) NOT NULL,
    protein_gram INT UNSIGNED NOT NULL,
    kalori_kkal INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_workspace_created (workspace_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
