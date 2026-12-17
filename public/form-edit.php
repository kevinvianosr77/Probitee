<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/database.php';
require_once dirname(__DIR__) . '/app/layout.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false || $id < 1) {
    flash_set('warning', 'ID menu tidak valid.');
    redirect_303('list-menu.php');
}

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM menu_nutrisi WHERE id = ? AND workspace_id = ?');
$stmt->execute([$id, workspace_id()]);
$item = $stmt->fetch();

if (!$item) {
    flash_set('warning', 'Data menu tidak ditemukan pada workspace Anda.');
    redirect_303('list-menu.php');
}

$formKey = 'edit_menu_' . $id;
$old = take_old_form($formKey);
$formData = $old['data'] ?? [
    'nama_menu' => (string) $item['nama_menu'],
    'bahan_utama' => (string) $item['bahan_utama'],
    'kategori' => (string) $item['kategori'],
    'tujuan_diet' => (string) $item['tujuan_diet'],
    'protein_gram' => (string) $item['protein_gram'],
    'kalori_kkal' => (string) $item['kalori_kkal'],
    'deskripsi' => (string) $item['deskripsi'],
];
$errors = $old['errors'] ?? [];

render_header('Edit Menu', 'list');
?>

<section class="card card-modern p-4">
  <h1 class="h4 fw-bold mb-1">Edit Data Menu #<?= h((string) $id) ?></h1>
  <p class="text-muted small mb-4">Perubahan akan diperbarui pada record yang sesuai dengan <code>id</code> dan <code>workspace_id</code> aktif.</p>

  <?php if (count($errors) > 0): ?>
    <div class="alert alert-danger" role="alert">
      Periksa kembali kolom yang tidak valid sebelum menyimpan perubahan.
    </div>
  <?php endif; ?>

  <?php
  $actionUrl = 'proses-edit.php?id=' . urlencode((string) $id);
  $submitLabel = 'Simpan Perubahan';
  require dirname(__DIR__) . '/app/menu-form.php';
  ?>
</section>

<?php
render_footer();
