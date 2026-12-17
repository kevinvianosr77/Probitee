<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/database.php';
require_once dirname(__DIR__) . '/app/layout.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($postId === null || $postId === false || $postId < 1) {
        flash_set('warning', 'ID data tidak valid.');
        redirect_303('list-menu.php');
    }

    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
    if (!verify_csrf($token)) {
        flash_set('danger', 'Token CSRF tidak valid saat menghapus data.');
        redirect_303('hapus.php?id=' . urlencode((string) $postId));
    }

    $pdo = db();
    $delStmt = $pdo->prepare('DELETE FROM menu_nutrisi WHERE id = ? AND workspace_id = ?');
    $delStmt->execute([$postId, workspace_id()]);

    if ($delStmt->rowCount() > 0) {
        flash_set('success', 'Data menu #' . $postId . ' telah dihapus.');
    } else {
        flash_set('warning', 'Data tidak ditemukan atau sudah dihapus.');
    }
    redirect_303('list-menu.php');
}

if ($id === null || $id === false || $id < 1) {
    flash_set('warning', 'ID menu tidak valid.');
    redirect_303('list-menu.php');
}

$pdo = db();
$stmt = $pdo->prepare('SELECT id, nama_menu, kategori, protein_gram, kalori_kkal FROM menu_nutrisi WHERE id = ? AND workspace_id = ?');
$stmt->execute([$id, workspace_id()]);
$item = $stmt->fetch();

if (!$item) {
    flash_set('warning', 'Data menu tidak ditemukan pada workspace Anda.');
    redirect_303('list-menu.php');
}

render_header('Konfirmasi Hapus', 'list');
?>

<section class="card card-modern p-4 border-danger-subtle">
  <h1 class="h4 fw-bold text-danger mb-2">Konfirmasi Penghapusan Data</h1>
  <p class="text-muted">Apakah Anda yakin ingin menghapus data menu berikut secara permanen?</p>

  <div class="bg-light rounded p-3 mb-4">
    <div class="fw-bold"><?= h($item['nama_menu']) ?></div>
    <div class="small text-muted"><?= h($item['kategori']) ?> &bull; <?= h((string) $item['protein_gram']) ?> g protein &bull; <?= h((string) $item['kalori_kkal']) ?> kkal</div>
  </div>

  <form method="post" action="hapus.php" class="d-flex flex-wrap gap-2">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= h((string) $item['id']) ?>">
    <button type="submit" class="btn btn-danger px-4">Ya, Hapus Data</button>
    <a href="detail.php?id=<?= urlencode((string) $item['id']) ?>" class="btn btn-outline-secondary">Batal</a>
  </form>
</section>

<?php
render_footer();
