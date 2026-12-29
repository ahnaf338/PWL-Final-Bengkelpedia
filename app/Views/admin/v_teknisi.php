<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$totalTeknisi = count($teknisi ?? []);
$countHadir   = 0;
$countIzin    = 0;
$countOff     = 0;
foreach (($teknisi ?? []) as $t) {
    $st = $t['status_kehadiran'] ?? 'Off';
    if ($st === 'Hadir') {
        $countHadir++;
    } elseif ($st === 'Izin' || $st === 'Sakit') {
        $countIzin++;
    } else {
        $countOff++;
    }
}
?>

<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Data Teknisi</h1>
    <p class="bp-page-subtitle">Kelola tim mekanik dan pantau status kehadiran hari ini.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li class="active">Data Teknisi</li>
    </ul>
  </div>
  <a href="<?= base_url('admin/teknisi/tambah') ?>" class="btn btn-primary px-3 py-2">
    <i class="bi bi-person-plus-fill me-1"></i> Tambah Teknisi
  </a>
</div>

<?php if (session()->getFlashdata('pesan')) : ?>
  <div class="alert alert-success bp-alert auto-dismiss alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('pesan')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>

<!-- Mini Summary Counters -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Total Teknisi</div>
        <div class="bp-stat-value tabular-nums"><?= $totalTeknisi ?></div>
      </div>
      <div class="bp-stat-icon blue"><i class="bi bi-people-fill"></i></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Hadir</div>
        <div class="bp-stat-value tabular-nums text-success"><?= $countHadir ?></div>
      </div>
      <div class="bp-stat-icon green"><i class="bi bi-person-check-fill"></i></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Izin / Sakit</div>
        <div class="bp-stat-value tabular-nums text-warning"><?= $countIzin ?></div>
      </div>
      <div class="bp-stat-icon amber"><i class="bi bi-bandaid"></i></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Off / Libur</div>
        <div class="bp-stat-value tabular-nums text-danger"><?= $countOff ?></div>
      </div>
      <div class="bp-stat-icon red"><i class="bi bi-person-dash-fill"></i></div>
    </div>
  </div>
</div>

<div class="bp-card">
  <div class="bp-card-header" data-table-filter="#adminTeknisiTable">
    <h5 class="bp-card-title">
      <i class="bi bi-list-ul text-primary"></i>
      <span>Daftar Teknisi Bengkel</span>
    </h5>
    <div class="bp-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="form-control" data-filter-search placeholder="Cari nama atau spesialisasi...">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table bp-table" id="adminTeknisiTable">
      <thead>
        <tr>
          <th style="width: 60px;">No</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th>Kontak</th>
          <th>Spesialisasi</th>
          <th>Status Kehadiran</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($teknisi)) : ?>
          <?php $no = 1; foreach ($teknisi as $t) : ?>
            <tr data-filter-row>
              <td class="text-muted tabular-nums"><?= $no++ ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="bp-avatar bp-avatar-sm"><?= esc(strtoupper(substr($t['nama_lengkap'] ?? 'T', 0, 1))) ?></span>
                  <span class="fw-semibold text-dark"><?= esc($t['nama_lengkap']) ?></span>
                </div>
              </td>
              <td><span class="text-muted">@<?= esc($t['username']) ?></span></td>
              <td class="tabular-nums">
                <?php if (!empty($t['no_telp'])) : ?>
                  <i class="bi bi-whatsapp text-success me-1"></i><?= esc($t['no_telp']) ?>
                <?php else : ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (!empty($t['spesialisasi'])) : ?>
                  <span class="bp-badge bp-badge-primary no-dot">
                    <i class="bi bi-wrench-adjustable"></i> <?= esc($t['spesialisasi']) ?>
                  </span>
                <?php else : ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($t['status_kehadiran'] === 'Hadir') : ?>
                  <span class="bp-badge bp-badge-success">Hadir</span>
                <?php elseif ($t['status_kehadiran'] === 'Izin') : ?>
                  <span class="bp-badge bp-badge-warning">Izin</span>
                <?php elseif ($t['status_kehadiran'] === 'Sakit') : ?>
                  <span class="bp-badge bp-badge-warning">Sakit</span>
                <?php else : ?>
                  <span class="bp-badge bp-badge-danger">Off</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr data-empty-filter class="d-none">
            <td colspan="6" class="text-center py-5 text-muted">
              Tidak ada teknisi yang sesuai dengan pencarian.
            </td>
          </tr>
        <?php else : ?>
          <tr>
            <td colspan="6">
              <div class="bp-empty-state">
                <div class="bp-empty-icon"><i class="bi bi-people"></i></div>
                <h6 class="fw-bold text-dark">Belum ada staf teknisi</h6>
                <p class="text-muted small mb-3">Tambahkan akun teknisi pertama agar dapat menerima tugas servis.</p>
                <a href="<?= base_url('admin/teknisi/tambah') ?>" class="btn btn-primary btn-sm px-3">
                  <i class="bi bi-plus-lg me-1"></i> Tambah Teknisi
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
