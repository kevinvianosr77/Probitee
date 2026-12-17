<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

$old = take_old_form('create_menu');
$formData = $old['data'] ?? [
    'nama_menu' => '',
    'bahan_utama' => '',
    'kategori' => '',
    'tujuan_diet' => '',
    'protein_gram' => '',
    'kalori_kkal' => '',
    'deskripsi' => '',
];
$errors = $old['errors'] ?? [];

render_header('Tambah Menu', 'create');
?>

<section class="card card-modern p-4">
  <h1 class="h4 fw-bold mb-1">Tambah Data Menu Nutrisi</h1>
  <p class="text-muted small mb-4">Formulir dikirim dengan metode <code>POST</code> ke <code>proses-tambah.php</code> dan diarahkan kembali via redirect <code>303</code>.</p>

  <?php if (count($errors) > 0): ?>
    <div class="alert alert-danger" role="alert">
      Terdapat kesalahan pada isian formulir. Silakan periksa kolom yang ditandai merah.
    </div>
  <?php endif; ?>

  <?php
  $actionUrl = 'proses-tambah.php';
  $submitLabel = 'Simpan Menu';
  require dirname(__DIR__) . '/app/menu-form.php';
  ?>
</section>

<?php
render_footer();
