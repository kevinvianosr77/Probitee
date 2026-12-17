<?php
declare(strict_types=1);

/**
 * Shared form partial for Create and Edit.
 * Expects $actionUrl, $submitLabel, $formData, $errors.
 */
$categories = allowed_categories();
$goals = allowed_goals();
?>
<form method="post" action="<?= h($actionUrl) ?>" novalidate>
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <label for="nama_menu" class="form-label fw-medium">Nama Menu / Paket <span class="text-danger">*</span></label>
      <input
        type="text"
        class="form-control <?= isset($errors['nama_menu']) ? 'is-invalid' : '' ?>"
        id="nama_menu"
        name="nama_menu"
        maxlength="64"
        required
        value="<?= h($formData['nama_menu'] ?? '') ?>"
        placeholder="Contoh: ProShake Vanilla Oat"
      >
      <?php if (isset($errors['nama_menu'])): ?>
        <div class="invalid-feedback"><?= h($errors['nama_menu']) ?></div>
      <?php endif; ?>
    </div>

    <div class="col-md-6">
      <label for="bahan_utama" class="form-label fw-medium">Sumber Bahan Utama <span class="text-danger">*</span></label>
      <input
        type="text"
        class="form-control <?= isset($errors['bahan_utama']) ? 'is-invalid' : '' ?>"
        id="bahan_utama"
        name="bahan_utama"
        maxlength="64"
        required
        value="<?= h($formData['bahan_utama'] ?? '') ?>"
        placeholder="Contoh: Whey Protein, Dada Ayam, Tempe"
      >
      <?php if (isset($errors['bahan_utama'])): ?>
        <div class="invalid-feedback"><?= h($errors['bahan_utama']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <label for="kategori" class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
      <select
        class="form-select <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>"
        id="kategori"
        name="kategori"
        required
      >
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= h($cat) ?>" <?= (($formData['kategori'] ?? '') === $cat) ? 'selected' : '' ?>>
            <?= h($cat) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['kategori'])): ?>
        <div class="invalid-feedback"><?= h($errors['kategori']) ?></div>
      <?php endif; ?>
    </div>

    <div class="col-md-6">
      <label for="tujuan_diet" class="form-label fw-medium">Tujuan Nutrisi <span class="text-danger">*</span></label>
      <select
        class="form-select <?= isset($errors['tujuan_diet']) ? 'is-invalid' : '' ?>"
        id="tujuan_diet"
        name="tujuan_diet"
        required
      >
        <option value="">-- Pilih Tujuan --</option>
        <?php foreach ($goals as $goal): ?>
          <option value="<?= h($goal) ?>" <?= (($formData['tujuan_diet'] ?? '') === $goal) ? 'selected' : '' ?>>
            <?= h($goal) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['tujuan_diet'])): ?>
        <div class="invalid-feedback"><?= h($errors['tujuan_diet']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-sm-6">
      <label for="protein_gram" class="form-label fw-medium">Kandungan Protein (gram) <span class="text-danger">*</span></label>
      <input
        type="number"
        min="1"
        max="200"
        class="form-control <?= isset($errors['protein_gram']) ? 'is-invalid' : '' ?>"
        id="protein_gram"
        name="protein_gram"
        required
        value="<?= h($formData['protein_gram'] ?? '') ?>"
        placeholder="Contoh: 30"
      >
      <?php if (isset($errors['protein_gram'])): ?>
        <div class="invalid-feedback"><?= h($errors['protein_gram']) ?></div>
      <?php endif; ?>
    </div>

    <div class="col-sm-6">
      <label for="kalori_kkal" class="form-label fw-medium">Energi / Kalori (kkal) <span class="text-danger">*</span></label>
      <input
        type="number"
        min="10"
        max="3000"
        class="form-control <?= isset($errors['kalori_kkal']) ? 'is-invalid' : '' ?>"
        id="kalori_kkal"
        name="kalori_kkal"
        required
        value="<?= h($formData['kalori_kkal'] ?? '') ?>"
        placeholder="Contoh: 380"
      >
      <?php if (isset($errors['kalori_kkal'])): ?>
        <div class="invalid-feedback"><?= h($errors['kalori_kkal']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="mb-4">
    <label for="deskripsi" class="form-label fw-medium">Deskripsi &amp; Catatan Penyajian <span class="text-danger">*</span></label>
    <textarea
      class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>"
      id="deskripsi"
      name="deskripsi"
      rows="3"
      maxlength="255"
      required
      placeholder="Jelaskan komposisi atau waktu konsumsi terbaik (5-255 karakter)..."
    ><?= h($formData['deskripsi'] ?? '') ?></textarea>
    <?php if (isset($errors['deskripsi'])): ?>
      <div class="invalid-feedback"><?= h($errors['deskripsi']) ?></div>
    <?php endif; ?>
  </div>

  <div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-emerald px-4"><?= h($submitLabel) ?></button>
    <a href="list-menu.php" class="btn btn-outline-secondary">Kembali ke Daftar</a>
  </div>
</form>
