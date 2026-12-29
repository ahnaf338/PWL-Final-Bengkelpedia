<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$riwayatList   = $riwayat ?? [];
$totalBooking  = count($riwayatList);
$countMenunggu = 0;
$countSelesai  = 0;
foreach ($riwayatList as $item) {
    $st = $item['status'] ?? '';
    if ($st === 'Menunggu') {
        $countMenunggu++;
    } elseif ($st === 'Selesai' || $st === 'Lunas') {
        $countSelesai++;
    }
}
?>

<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Beranda Pelanggan</h1>
    <ul class="bp-breadcrumb">
      <li class="active">Halaman Utama</li>
    </ul>
  </div>
  <a href="<?= base_url('pelanggan/pesan') ?>" class="btn btn-primary px-3 py-2">
    <i class="bi bi-calendar-plus-fill me-1"></i> Booking Layanan
  </a>
</div>

<?php if (session()->getFlashdata('pesan')) : ?>
  <div class="alert alert-success bp-alert auto-dismiss alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('pesan')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>

<!-- Hero Banner -->
<div class="bp-hero mb-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-8">
      <div class="bp-hero-badge">
        <i class="bi bi-wrench-adjustable"></i>
        <span>Halo, <?= esc(session()->get('username') ?? 'Pelanggan') ?>!</span>
      </div>
      <h2>Butuh Servis Kendaraan Hari Ini?</h2>
      <p>
        Pesan jadwal perawatan secara online tanpa harus mengantre di bengkel. Pilih layanan, tentukan waktu kedatangan, dan pantau progresnya dengan mudah.
      </p>
      <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="<?= base_url('pelanggan/pesan') ?>" class="btn btn-accent px-4 py-2">
          <i class="bi bi-calendar-plus me-1"></i> Booking Sekarang
        </a>
        <a href="<?= base_url('pelanggan/riwayat') ?>" class="btn btn-outline-light px-4 py-2">
          <i class="bi bi-clock-history me-1"></i> Lihat Riwayat
        </a>
      </div>
    </div>
    <div class="col-lg-4 d-none d-lg-flex justify-content-end">
      <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 140px; height: 140px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
        <i class="bi bi-car-front-fill" style="font-size: 4rem; color: #fbbf24;"></i>
      </div>
    </div>
  </div>
</div>

<!-- Mini Summary Stats -->
<div class="row g-3 mb-4">
  <div class="col-sm-4">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Total Booking</div>
        <div class="bp-stat-value tabular-nums"><?= $totalBooking ?></div>
      </div>
      <div class="bp-stat-icon blue"><i class="bi bi-calendar2-check-fill"></i></div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Menunggu</div>
        <div class="bp-stat-value tabular-nums text-warning"><?= $countMenunggu ?></div>
      </div>
      <div class="bp-stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Selesai</div>
        <div class="bp-stat-value tabular-nums text-success"><?= $countSelesai ?></div>
      </div>
      <div class="bp-stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
    </div>
  </div>
</div>

<!-- Recent Bookings -->
<div class="bp-card">
  <div class="bp-card-header">
    <h5 class="bp-card-title">
      <i class="bi bi-clock-history text-primary"></i>
      <span>Riwayat Booking Terakhir</span>
    </h5>
    <?php if (!empty($riwayatList)) : ?>
      <a href="<?= base_url('pelanggan/riwayat') ?>" class="btn btn-soft-primary btn-sm">
        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
      </a>
    <?php endif; ?>
  </div>

  <?php if (!empty($riwayatList)) : ?>
    <div class="table-responsive">
      <table class="table bp-table">
        <thead>
          <tr>
            <th>Tanggal &amp; Jam</th>
            <th>Layanan</th>
            <th>Harga</th>
            <th>Teknisi</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $riwayatTerbaru = array_slice($riwayatList, 0, 3); ?>
          <?php foreach ($riwayatTerbaru as $item) : ?>
            <tr>
              <td class="tabular-nums">
                <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($item['tanggal_booking'])) ?></div>
                <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($item['jam_booking'])) ?> WIB</small>
              </td>
              <td class="fw-medium"><?= esc($item['nama_layanan'] ?? '-') ?></td>
              <td class="tabular-nums fw-bold text-primary">
                Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.') ?>
              </td>
              <td>
                <?php if (!empty($item['nama_teknisi'])) : ?>
                  <span class="fw-medium"><i class="bi bi-person-check text-primary me-1"></i><?= esc($item['nama_teknisi']) ?></span>
                <?php else : ?>
                  <span class="text-muted fst-italic small">Menunggu Admin</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($item['status'] === 'Menunggu') : ?>
                  <span class="bp-badge bp-badge-warning">Menunggu</span>
                <?php elseif ($item['status'] === 'Proses') : ?>
                  <span class="bp-badge bp-badge-info">Diproses</span>
                <?php elseif ($item['status'] === 'Selesai' || $item['status'] === 'Lunas') : ?>
                  <span class="bp-badge bp-badge-success"><?= esc($item['status']) ?></span>
                <?php else : ?>
                  <span class="bp-badge bp-badge-secondary"><?= esc($item['status']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <?php if ($item['status'] === 'Menunggu') : ?>
                  <a href="<?= base_url('pelanggan/bayar/' . ($item['id_booking'] ?? $item['id'])) ?>" class="btn btn-sm btn-success px-3">
                    <i class="bi bi-wallet2 me-1"></i> Bayar
                  </a>
                <?php else : ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else : ?>
    <div class="bp-empty-state">
      <div class="bp-empty-icon"><i class="bi bi-calendar-plus"></i></div>
      <h6 class="fw-bold text-dark">Belum ada riwayat servis</h6>
      <p class="text-muted small mb-3">Mulai jaga performa kendaraan Anda dengan melakukan booking servis pertama.</p>
      <a href="<?= base_url('pelanggan/pesan') ?>" class="btn btn-primary btn-sm px-4">
        <i class="bi bi-calendar-plus me-1"></i> Pesan Layanan Sekarang
      </a>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
