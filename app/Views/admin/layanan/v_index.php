<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Kelola Layanan</h1>
    <p class="bp-page-subtitle">Atur daftar jasa servis, estimasi durasi, tarif, dan foto layanan.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li class="active">Kelola Layanan</li>
    </ul>
  </div>
  <a href="<?= base_url('admin/layanan/tambah') ?>" class="btn btn-primary px-3 py-2">
    <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
  </a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success bp-alert auto-dismiss alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('success')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>

<div class="bp-card">
  <div class="bp-card-header" data-table-filter="#adminLayananTable">
    <h5 class="bp-card-title">
      <i class="bi bi-tools text-primary"></i>
      <span>Katalog Layanan Bengkel</span>
      <span class="bp-badge bp-badge-primary no-dot ms-1"><?= count($layanan ?? []) ?></span>
    </h5>
    <div class="bp-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="form-control" data-filter-search placeholder="Cari nama layanan...">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table bp-table" id="adminLayananTable">
      <thead>
        <tr>
          <th style="width: 90px;">Foto</th>
          <th>Nama Layanan</th>
          <th>Harga</th>
          <th>Estimasi Durasi</th>
          <th class="text-end" style="width: 170px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($layanan)) : ?>
          <?php foreach ($layanan as $l) : ?>
            <tr data-filter-row>
              <td>
                <?php if (!empty($l['foto'])) : ?>
                  <img src="<?= base_url('assets/img/layanan/' . $l['foto']) ?>" alt="<?= esc($l['nama_layanan']) ?>" class="bp-service-thumb">
                <?php else : ?>
                  <div class="bp-service-thumb d-flex align-items-center justify-content-center text-muted">
                    <i class="bi bi-image"></i>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold text-dark"><?= esc($l['nama_layanan']) ?></div>
                <?php if (!empty($l['deskripsi'])) : ?>
                  <div class="text-muted small text-truncate" style="max-width: 340px;"><?= esc($l['deskripsi']) ?></div>
                <?php endif; ?>
              </td>
              <td class="tabular-nums fw-bold text-primary">
                Rp <?= number_format($l['harga'], 0, ',', '.') ?>
              </td>
              <td>
                <span class="bp-badge bp-badge-secondary no-dot">
                  <i class="bi bi-clock"></i> <?= esc($l['durasi']) ?> Menit
                </span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="<?= base_url('admin/layanan/edit/' . $l['id']) ?>" class="btn btn-soft-warning btn-sm" title="Edit Layanan">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                  </a>
                  <a href="<?= base_url('admin/layanan/hapus/' . $l['id']) ?>" class="btn btn-soft-danger btn-sm" title="Hapus Layanan" onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr data-empty-filter class="d-none">
            <td colspan="5" class="text-center py-5 text-muted">
              Tidak ada layanan yang sesuai dengan pencarian.
            </td>
          </tr>
        <?php else : ?>
          <tr>
            <td colspan="5">
              <div class="bp-empty-state">
                <div class="bp-empty-icon"><i class="bi bi-tools"></i></div>
                <h6 class="fw-bold text-dark">Belum ada data layanan</h6>
                <p class="text-muted small mb-3">Tambahkan layanan bengkel agar pelanggan dapat melakukan booking.</p>
                <a href="<?= base_url('admin/layanan/tambah') ?>" class="btn btn-primary btn-sm px-3">
                  <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
                </a>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
