<?php
declare(strict_types=1);

function render_header(string $pageTitle, string $activeNav = 'dashboard'): void
{
    $flashes = flash_consume();
    ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?> — ProBite CRUD (PHP + PDO)</title>
  <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <a href="#main-content" class="skip-link rounded">Lewati ke konten utama</a>

  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container-xl">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
        <span class="brand-mark">P</span>
        <span>ProBite CRUD</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="topNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'dashboard' ? 'active fw-semibold text-success' : '' ?>" href="index.php">Ringkasan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'list' ? 'active fw-semibold text-success' : '' ?>" href="list-menu.php">Data Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'create' ? 'active fw-semibold text-success' : '' ?>" href="form-tambah.php">Tambah Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'guide' ? 'active fw-semibold text-success' : '' ?>" href="panduan.php">Arsitektur &amp; Panduan</a>
          </li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <span class="badge badge-soft-emerald rounded-pill px-3 py-2 d-none d-md-inline">
            Workspace: <?= h(substr(workspace_id(), 0, 8)) ?>
          </span>
          <a href="form-tambah.php" class="btn btn-emerald btn-sm px-3">+ Input Baru</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container-xl py-4">
    <div class="row g-4">
      <aside class="col-lg-3">
        <div class="card card-modern p-3">
          <h2 class="h6 text-uppercase text-muted fw-bold px-2 mb-2">Menu Backend PHP</h2>
          <div class="list-group list-group-flush">
            <a href="index.php" class="list-group-item list-group-item-action rounded <?= $activeNav === 'dashboard' ? 'active' : '' ?>">Ringkasan &amp; Statistik</a>
            <a href="list-menu.php" class="list-group-item list-group-item-action rounded <?= $activeNav === 'list' ? 'active' : '' ?>">Daftar &amp; Filter Menu</a>
            <a href="form-tambah.php" class="list-group-item list-group-item-action rounded <?= $activeNav === 'create' ? 'active' : '' ?>">Formulir Tambah (POST)</a>
            <a href="panduan.php" class="list-group-item list-group-item-action rounded <?= $activeNav === 'guide' ? 'active' : '' ?>">PRG, CSRF &amp; PDO</a>
          </div>
          <hr class="my-3">
          <p class="small text-muted mb-0 px-2">
            Semua perubahan data diproses di server PHP menggunakan <strong>PDO Prepared Statement</strong> dan terisolasi per sesi (<code>workspace_id</code>).
          </p>
        </div>
      </aside>

      <main id="main-content" class="col-lg-9">
        <?php foreach ($flashes as $flash): ?>
          <?php $type = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true) ? $flash['type'] : 'info'; ?>
          <div class="alert alert-<?= h($type) ?> alert-dismissible fade show card-modern" role="alert">
            <?= h((string) ($flash['message'] ?? '')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        <?php endforeach; ?>
    <?php
}

function render_footer(): void
{
    ?>
      </main>
    </div>
  </div>

  <footer class="border-top bg-white mt-5 py-4">
    <div class="container-xl d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted small">
      <span>ProBite CRUD — Fullstack PHP + PDO (SQLite &amp; MySQL).</span>
      <span>Pola PRG (303), CSRF Token, &amp; <code>htmlspecialchars()</code>.</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
    <?php
}
