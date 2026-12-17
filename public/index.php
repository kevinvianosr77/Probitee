<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/database.php';
require_once dirname(__DIR__) . '/app/layout.php';

$wsId = workspace_id();
$pdo = db();

$statStmt = $pdo->prepare(
    'SELECT
        COUNT(*) AS total_items,
        COALESCE(AVG(protein_gram), 0) AS avg_protein,
        COALESCE(AVG(kalori_kkal), 0) AS avg_kalori
     FROM menu_nutrisi
     WHERE workspace_id = ?'
);
$statStmt->execute([$wsId]);
$stats = $statStmt->fetch() ?: ['total_items' => 0, 'avg_protein' => 0, 'avg_kalori' => 0];

$recentStmt = $pdo->prepare(
    'SELECT id, nama_menu, kategori, tujuan_diet, protein_gram, kalori_kkal, created_at
     FROM menu_nutrisi
     WHERE workspace_id = ?
     ORDER BY created_at DESC, id DESC
     LIMIT 6'
);
$recentStmt->execute([$wsId]);
$recentItems = $recentStmt->fetchAll();

render_header('Ringkasan', 'dashboard');
?>

<section class="card card-modern hero-banner p-4 mb-4">
  <span class="badge bg-white text-success rounded-pill px-3 py-2 mb-2 align-self-start">Backend PHP + PDO</span>
  <h1 class="h2 fw-bold mb-2">Manajemen Menu &amp; Target Nutrisi ProBite</h1>
  <p class="mb-3 opacity-90">
    Aplikasi CRUD fullstack berbasis PHP server-side dengan validasi input, token CSRF, pola Post/Redirect/Get (303), serta isolasi data per sesi pengunjung.
  </p>
  <div class="d-flex flex-wrap gap-2">
    <a href="form-tambah.php" class="btn btn-light text-success fw-semibold">Tambah Menu Baru</a>
    <a href="list-menu.php" class="btn btn-outline-light">Lihat Semua Data</a>
  </div>
</section>

<section class="row g-3 mb-4">
  <div class="col-sm-4">
    <div class="card card-modern p-3 h-100">
      <div class="text-muted small">Total Item di Workspace</div>
      <div class="fs-3 fw-bold text-success"><?= h((string) ($stats['total_items'] ?? 0)) ?></div>
      <div class="small text-muted">Tersimpan di database</div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="card card-modern p-3 h-100">
      <div class="text-muted small">Rata-rata Protein</div>
      <div class="fs-3 fw-bold"><?= h((string) round((float) ($stats['avg_protein'] ?? 0), 1)) ?> g</div>
      <div class="small text-muted">Per porsi terdaftar</div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="card card-modern p-3 h-100">
      <div class="text-muted small">Rata-rata Energi</div>
      <div class="fs-3 fw-bold"><?= h((string) round((float) ($stats['avg_kalori'] ?? 0))) ?> kkal</div>
      <div class="small text-muted">Kalkulasi server PHP</div>
    </div>
  </div>
</section>

<section class="row g-3 mb-4">
  <?php foreach (allowed_categories() as $cat): ?>
    <div class="col-md-4">
      <div class="card card-modern p-3 h-100">
        <span class="badge badge-soft-emerald mb-2 align-self-start">Kategori</span>
        <h3 class="h6 fw-bold mb-1"><?= h($cat) ?></h3>
        <p class="small text-muted mb-3">Filter daftar menu berdasarkan kategori ini.</p>
        <a href="list-menu.php?kategori=<?= urlencode($cat) ?>" class="btn btn-sm btn-outline-emerald mt-auto align-self-start">Buka Filter</a>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<section class="card card-modern p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 fw-bold mb-0">6 Entri Terbaru</h2>
    <a href="list-menu.php" class="small text-success fw-semibold text-decoration-none">Semua data &rarr;</a>
  </div>

  <?php if (count($recentItems) === 0): ?>
    <p class="text-muted mb-0">Belum ada data menu di workspace ini. Silakan klik <strong>Tambah Menu Baru</strong>.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Protein</th>
            <th>Kalori</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentItems as $item): ?>
            <tr>
              <td class="fw-medium"><?= h($item['nama_menu']) ?></td>
              <td><span class="badge bg-light text-dark border"><?= h($item['kategori']) ?></span></td>
              <td><?= h((string) $item['protein_gram']) ?> g</td>
              <td><?= h((string) $item['kalori_kkal']) ?> kkal</td>
              <td class="text-end">
                <a href="detail.php?id=<?= urlencode((string) $item['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php
render_footer();
