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

render_header('Detail Menu', 'list');
?>

<section class="card card-modern p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
      <span class="badge badge-soft-emerald mb-2"><?= h($item['kategori']) ?></span>
      <h1 class="h3 fw-bold mb-1"><?= h($item['nama_menu']) ?></h1>
      <p class="text-muted small mb-0">Dibuat pada: <?= h($item['created_at']) ?> &bull; ID #<?= h((string) $item['id']) ?></p>
    </div>
    <div class="d-flex gap-2">
      <a href="form-edit.php?id=<?= urlencode((string) $item['id']) ?>" class="btn btn-outline-emerald btn-sm">Edit</a>
      <a href="hapus.php?id=<?= urlencode((string) $item['id']) ?>" class="btn btn-outline-danger btn-sm">Hapus</a>
    </div>
  </div>

  <p class="mb-4"><?= h($item['deskripsi']) ?></p>

  <dl class="row mb-4">
    <dt class="col-sm-4 text-muted">Sumber Bahan Utama</dt>
    <dd class="col-sm-8 fw-medium"><?= h($item['bahan_utama']) ?></dd>

    <dt class="col-sm-4 text-muted">Tujuan Nutrisi</dt>
    <dd class="col-sm-8"><?= h($item['tujuan_diet']) ?></dd>

    <dt class="col-sm-4 text-muted">Kandungan Protein</dt>
    <dd class="col-sm-8 fw-bold text-success"><?= h((string) $item['protein_gram']) ?> gram</dd>

    <dt class="col-sm-4 text-muted">Energi / Kalori</dt>
    <dd class="col-sm-8"><?= h((string) $item['kalori_kkal']) ?> kkal</dd>
  </dl>

  <a href="list-menu.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Menu</a>
</section>

<?php
render_footer();
