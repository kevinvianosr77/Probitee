<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/database.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect_303('form-tambah.php');
}

$token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!verify_csrf($token)) {
    flash_set('danger', 'Token CSRF tidak valid atau sesi telah berakhir. Silakan coba lagi.');
    redirect_303('form-tambah.php');
}

[$data, $errors] = validate_menu_input($_POST);

if (count($errors) > 0) {
    set_old_form('create_menu', $data, $errors);
    redirect_303('form-tambah.php');
}

$pdo = db();
$stmt = $pdo->prepare(
    'INSERT INTO menu_nutrisi
        (workspace_id, nama_menu, deskripsi, kategori, tujuan_diet, bahan_utama, protein_gram, kalori_kkal, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    workspace_id(),
    $data['nama_menu'],
    $data['deskripsi'],
    $data['kategori'],
    $data['tujuan_diet'],
    $data['bahan_utama'],
    (int) $data['protein_gram'],
    (int) $data['kalori_kkal'],
    date('Y-m-d H:i:s'),
]);

flash_set('success', 'Data menu "' . $data['nama_menu'] . '" berhasil disimpan ke database.');
redirect_303('list-menu.php');
