<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

render_header('Arsitektur & Panduan', 'guide');
?>

<section class="card card-modern p-4">
  <h1 class="h4 fw-bold mb-3">Arsitektur Backend PHP &amp; Keamanan</h1>

  <h2 class="h6 fw-bold text-success mt-3">1. Pola Post / Redirect / Get (303)</h2>
  <p class="text-muted small">
    Setiap aksi perubahan data (<code>proses-tambah.php</code>, <code>proses-edit.php</code>, <code>hapus.php</code>) menerima request <code>POST</code>, memvalidasi input &amp; CSRF, menjalankan query PDO, menyimpan pesan flash di sesi, lalu melakukan redirect <code>303 See Other</code> ke halaman <code>GET</code>. Reload halaman tidak akan mengirim ulang form secara ganda.
  </p>

  <h2 class="h6 fw-bold text-success mt-3">2. Proteksi CSRF, SQL Injection, &amp; XSS</h2>
  <ul class="text-muted small mb-3">
    <li><strong>CSRF:</strong> Token acak 32-byte disimpan di <code>$_SESSION</code> dan diverifikasi menggunakan <code>hash_equals()</code> pada setiap request <code>POST</code>.</li>
    <li><strong>SQL Injection &amp; Isolasi Workspace:</strong> Semua query memakai PDO prepared statement dengan <code>ATTR_EMULATE_PREPARES => false</code> serta membatasi <code>workspace_id</code> per sesi pengunjung. Pencarian <code>LIKE</code> juga meng-escape karakter <code>%</code>, <code>_</code>, dan <code>\</code>.</li>
    <li><strong>XSS:</strong> Seluruh output HTML melewati fungsi helper <code>h()</code> berbasis <code>htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')</code>.</li>
  </ul>

  <h2 class="h6 fw-bold text-success mt-3">3. Menjalankan Secara Lokal</h2>
  <pre class="bg-dark text-light p-3 rounded small mb-0"><code>php -S localhost:8000 -t public</code></pre>
</section>

<?php
render_footer();
