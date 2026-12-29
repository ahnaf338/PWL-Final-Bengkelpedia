<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Tambah Layanan</h1>
    <p class="bp-page-subtitle">Tambahkan jenis servis baru ke katalog Bengkelpedia.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li><a href="<?= base_url('admin/layanan') ?>">Kelola Layanan</a></li>
      <li class="active">Tambah</li>
    </ul>
  </div>
  <a href="<?= base_url('admin/layanan') ?>" class="btn btn-light-outline px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<?php if (session()->getFlashdata('errors')) : ?>
  <div class="alert alert-danger bp-alert alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
    <div class="flex-grow-1">
      <div class="fw-bold mb-1">Periksa kembali input Anda:</div>
      <ul class="mb-0 ps-3 small">
        <?php foreach (session()->getFlashdata('errors') as $err) : ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>

<form action="<?= base_url('admin/layanan/simpan') ?>" method="POST" enctype="multipart/form-data">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="bp-card">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <i class="bi bi-card-text text-primary"></i>
            <span>Detail Layanan</span>
          </h5>
        </div>
        <div class="bp-card-body">
          <div class="mb-3">
            <label for="namaLayanan" class="form-label">Nama Layanan</label>
            <input type="text" id="namaLayanan" name="nama_layanan" class="form-control" value="<?= old('nama_layanan') ?>" placeholder="Contoh: Ganti Oli Mesin & Filter" required>
          </div>

          <div class="mb-3">
            <label for="deskripsiLayanan" class="form-label">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
            <textarea id="deskripsiLayanan" name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan singkat cakupan pengerjaan layanan ini..."><?= old('deskripsi') ?></textarea>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="hargaLayanan" class="form-label">Harga</label>
              <div class="input-group">
                <span class="input-group-text fw-semibold">Rp</span>
                <input type="number" id="hargaLayanan" name="harga" class="form-control tabular-nums" value="<?= old('harga') ?>" placeholder="150000" min="0" required>
              </div>
            </div>

            <div class="col-md-6">
              <label for="durasiLayanan" class="form-label">Estimasi Durasi</label>
              <div class="input-group">
                <input type="number" id="durasiLayanan" name="durasi" class="form-control tabular-nums" value="<?= old('durasi') ?>" placeholder="60" min="1" required>
                <span class="input-group-text">Menit</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="bp-card h-100">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <i class="bi bi-image text-primary"></i>
            <span>Foto Layanan</span>
          </h5>
        </div>
        <div class="bp-card-body d-flex flex-column justify-content-between gap-3">
          <div class="bp-upload-zone">
            <img id="previewFotoBaru" src="" alt="Preview" class="bp-upload-preview d-none mb-2">
            <div id="placeholderFotoBaru" class="py-3">
              <i class="bi bi-cloud-arrow-up text-primary fs-1 d-block mb-2"></i>
              <div class="fw-semibold small text-dark">Pilih foto layanan</div>
              <div class="text-muted" style="font-size: 0.75rem;">JPG, JPEG, atau PNG (maks. 2MB)</div>
            </div>
            <input
              type="file"
              name="foto"
              class="form-control form-control-sm mt-2"
              accept="image/jpeg,image/png,image/jpg"
              data-preview-target="#previewFotoBaru"
              data-preview-placeholder="#placeholderFotoBaru"
              required
            >
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2">
              <i class="bi bi-check2-circle me-1"></i> Simpan Layanan
            </button>
            <a href="<?= base_url('admin/layanan') ?>" class="btn btn-light-outline">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
