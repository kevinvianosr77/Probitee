<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/database.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect_303('list-menu.php');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false || $id < 1) {
    flash_set('warning', 'ID menu tidak valid.');
    redirect_303('list-menu.php');
}

$token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!verify_csrf($token)) {
    flash_set('danger', 'Token CSRF tidak valid. Silakan coba lagi.');
    redirect_303('form-edit.php?id=' . urlencode((string) $id));
}

$pdo = db();
$checkStmt = $pdo->prepare('SELECT id FROM menu_nutrisi WHERE id = ? AND workspace_id = ?');
$checkStmt->execute([$id, workspace_id()]);
if (!$checkStmt->fetch()) {
    flash_set('warning', 'Data menu tidak ditemukan.');
    redirect_303('list-menu.php');
}

[$data, $errors] = validate_menu_input($_POST);
if (count($errors) > 0) {
    set_old_form('edit_menu_' . $id, $data, $errors);
    redirect_303('form-edit.php?id=' . urlencode((string) $id));
}

$updateStmt = $pdo->prepare(
    'UPDATE menu_nutrisi
     SET nama_menu = ?, deskripsi = ?, kategori = ?, tujuan_diet = ?, bahan_utama = ?, protein_gram = ?, kalori_kkal = ?
     WHERE id = ? AND workspace_id = ?'
);
$updateStmt->execute([
    $data['nama_menu'],
    $data['deskripsi'],
    $data['kategori'],
    $data['tujuan_diet'],
    $data['bahan_utama'],
    (int) $data['protein_gram'],
    (int) $data['kalori_kkal'],
    $id,
    workspace_id(),
]);

flash_set('success', 'Data menu #' . $id . ' berhasil diperbarui.');
redirect_303('detail.php?id=' . urlencode((string) $id));
