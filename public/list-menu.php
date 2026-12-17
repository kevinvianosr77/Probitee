<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/database.php';
require_once dirname(__DIR__) . '/app/layout.php';

$wsId = workspace_id();
$pdo = db();

$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['kategori']) && is_string($_GET['kategori']) ? trim($_GET['kategori']) : '';
if ($category !== '' && !in_array($category, allowed_categories(), true)) {
    $category = '';
}

$page = 1;
if (isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT) !== false) {
    $page = max(1, (int) $_GET['page']);
}
$perPage = 8;

$where = ['workspace_id = ?'];
$params = [$wsId];

if ($search !== '') {
    $escaped = '%' . escape_like($search) . '%';
    $where[] = "(nama_menu LIKE ? ESCAPE '\\' OR bahan_utama LIKE ? ESCAPE '\\')";
    $params[] = $escaped;
    $params[] = $escaped;
}

if ($category !== '') {
    $where[] = 'kategori = ?';
    $params[] = $category;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM menu_nutrisi WHERE {$whereSql}");
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$listStmt = $pdo->prepare(
    "SELECT id, nama_menu, kategori, tujuan_diet, bahan_utama, protein_gram, kalori_kkal, created_at
     FROM menu_nutrisi
     WHERE {$whereSql}
     ORDER BY created_at DESC, id DESC
     LIMIT ? OFFSET ?"
);
$listParams = array_merge($params, [$perPage, $offset]);
$listStmt->execute($listParams);
$items = $listStmt->fetchAll();

$buildPageUrl = static function (int $p) use ($search, $category): string {
    $q = ['page' => $p];
    if ($search !== '') {
        $q['q'] = $search;
    }
    if ($category !== '') {
        $q['kategori'] = $category;
    }
    return 'list-menu.php?' . http_build_query($q);
};

render_header('Data Menu', 'list');
?>

<section class="card card-modern p-4 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h1 class="h4 fw-bold mb-1">Daftar Menu &amp; Entri Nutrisi</h1>
      <p class="text-muted small mb-0">Menampilkan <?= h((string) $totalRows) ?> data pada workspace Anda (maksimal <?= h((string) $perPage) ?> baris per halaman).</p>
    </div>
    <a href="form-tambah.php" class="btn btn-emerald btn-sm">+ Tambah Data</a>
  </div>

  <form method="get" action="list-menu.php" class="row g-2 mb-3">
    <div class="col-md-5">
      <input
        type="text"
        name="q"
        class="form-control"
        value="<?= h($search) ?>"
        placeholder="Cari nama menu atau bahan utama..."
        aria-label="Cari nama menu atau bahan utama"
      >
    </div>
    <div class="col-md-4">
      <select name="kategori" class="form-select" aria-label="Filter kategori">
        <option value="">Semua Kategori</option>
        <?php foreach (allowed_categories() as $cat): ?>
          <option value="<?= h($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= h($cat) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-emerald flex-grow-1">Filter</button>
      <?php if ($search !== '' || $category !== ''): ?>
        <a href="list-menu.php" class="btn btn-outline-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if (count($items) === 0): ?>
    <div class="alert alert-light border text-muted mb-0">
      Tidak ada data yang cocok dengan filter saat ini.
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Nama Menu</th>
            <th>Bahan Utama</th>
            <th>Kategori</th>
            <th>Protein</th>
            <th>Kalori</th>
            <th class="text-end">Tindakan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $row): ?>
            <tr>
              <td class="fw-semibold"><?= h($row['nama_menu']) ?></td>
              <td><?= h($row['bahan_utama']) ?></td>
              <td><span class="badge bg-light text-dark border"><?= h($row['kategori']) ?></span></td>
              <td><?= h((string) $row['protein_gram']) ?> g</td>
              <td><?= h((string) $row['kalori_kkal']) ?> kkal</td>
              <td class="text-end text-nowrap">
                <a href="detail.php?id=<?= urlencode((string) $row['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                <a href="form-edit.php?id=<?= urlencode((string) $row['id']) ?>" class="btn btn-sm btn-outline-emerald">Edit</a>
                <a href="hapus.php?id=<?= urlencode((string) $row['id']) ?>" class="btn btn-sm btn-outline-danger">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($totalPages > 1): ?>
      <nav aria-label="Paginasi data menu" class="mt-3">
        <ul class="pagination pagination-sm mb-0 justify-content-end">
          <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= h($buildPageUrl(max(1, $page - 1))) ?>">Sebelumnya</a>
          </li>
          <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
              <a class="page-link" href="<?= h($buildPageUrl($p)) ?>"><?= h((string) $p) ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= h($buildPageUrl(min($totalPages, $page + 1))) ?>">Berikutnya</a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php
render_footer();
