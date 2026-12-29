<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$totalBooking    = $total_booking ?? 0;
$bookingMenunggu = $booking_menunggu ?? 0;
$bookingProses   = $booking_proses ?? 0;
$bookingSelesai  = $booking_selesai ?? 0;
$totalLayanan    = $total_layanan ?? 0;
$totalTeknisi    = $total_teknisi ?? 0;
$teknisiHadir    = $teknisi_hadir ?? 0;
$bookingTerbaru  = $booking_terbaru ?? [];
$aiInsight       = $ai_insight ?? '';
?>

<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Dashboard Admin</h1>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li class="active">Dashboard</li>
    </ul>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/layanan/tambah') ?>" class="btn btn-light-outline btn-sm px-3 py-2">
      <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
    </a>
    <a href="<?= base_url('admin/booking') ?>" class="btn btn-primary btn-sm px-3 py-2">
      <i class="bi bi-calendar2-check me-1"></i> Kelola Booking
    </a>
  </div>
</div>

<!-- Hero Welcome Banner -->
<div class="bp-hero mb-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-8">
      <div class="bp-hero-badge">
        <i class="bi bi-stars"></i>
        <span>Panel Manajemen Bengkelpedia</span>
      </div>
      <h2>Selamat datang kembali, <?= esc(session()->get('username') ?? 'Admin') ?>!</h2>
      <p>
        Pantau pesanan servis masuk, tugaskan teknisi terbaik, dan kelola katalog layanan bengkel dengan mudah dari satu dashboard.
      </p>
    </div>
    <div class="col-lg-4 text-lg-end">
      <a href="<?= base_url('admin/booking') ?>" class="btn btn-accent px-4 py-2">
        <i class="bi bi-arrow-right-circle me-1"></i> Lihat Pesanan Masuk
      </a>
    </div>
  </div>
</div>

<?php if (!empty($aiInsight)) : ?>
  <div class="bp-ai-card mb-4">
    <div class="bp-ai-icon">
      <i class="bi bi-robot"></i>
    </div>
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="fw-bold text-dark small">Insight &amp; Tips Hari Ini</span>
        <span class="bp-badge bp-badge-primary no-dot" style="font-size: 0.68rem;">AI Assistant</span>
      </div>
      <p class="mb-0 text-secondary"><?= esc($aiInsight) ?></p>
    </div>
  </div>
<?php endif; ?>

<!-- KPI Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Total Booking</div>
        <div class="bp-stat-value tabular-nums"><?= $totalBooking ?></div>
        <div class="bp-stat-sub"><?= $bookingSelesai ?> servis telah selesai</div>
      </div>
      <div class="bp-stat-icon blue">
        <i class="bi bi-calendar2-check-fill"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Menunggu Konfirmasi</div>
        <div class="bp-stat-value tabular-nums"><?= $bookingMenunggu ?></div>
        <div class="bp-stat-sub">Perlu penugasan teknisi</div>
      </div>
      <div class="bp-stat-icon amber">
        <i class="bi bi-hourglass-split"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Sedang Diproses</div>
        <div class="bp-stat-value tabular-nums"><?= $bookingProses ?></div>
        <div class="bp-stat-sub">Dalam pengerjaan teknisi</div>
      </div>
      <div class="bp-stat-icon sky">
        <i class="bi bi-gear-wide-connected"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Teknisi Hadir</div>
        <div class="bp-stat-value tabular-nums"><?= $teknisiHadir ?><span class="fs-6 text-muted fw-semibold"> / <?= $totalTeknisi ?></span></div>
        <div class="bp-stat-sub"><?= $totalLayanan ?> layanan aktif</div>
      </div>
      <div class="bp-stat-icon green">
        <i class="bi bi-people-fill"></i>
      </div>
    </div>
  </div>
</div>

<!-- Main Grid: Recent Bookings + Quick Actions -->
<div class="row g-4">
  <div class="col-lg-8">
    <div class="bp-card h-100">
      <div class="bp-card-header">
        <h5 class="bp-card-title">
          <i class="bi bi-clock-history text-primary"></i>
          <span>Booking Terbaru</span>
        </h5>
        <a href="<?= base_url('admin/booking') ?>" class="btn btn-soft-primary btn-sm">
          Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

      <?php if (!empty($bookingTerbaru)) : ?>
        <div class="table-responsive">
          <table class="table bp-table">
            <thead>
              <tr>
                <th>Jadwal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Teknisi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($bookingTerbaru as $b) : ?>
                <tr>
                  <td class="tabular-nums">
                    <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($b['tanggal_booking'])) ?></div>
                    <small class="text-muted"><?= date('H:i', strtotime($b['jam_booking'])) ?> WIB</small>
                  </td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <span class="bp-avatar bp-avatar-sm bp-avatar-soft"><?= esc(strtoupper(substr($b['nama_pelanggan'] ?? 'P', 0, 1))) ?></span>
                      <span class="fw-semibold"><?= esc($b['nama_pelanggan']) ?></span>
                    </div>
                  </td>
                  <td><?= esc($b['nama_layanan']) ?></td>
                  <td>
                    <?php if (!empty($b['nama_teknisi'])) : ?>
                      <span class="fw-medium text-primary"><i class="bi bi-person-check me-1"></i><?= esc($b['nama_teknisi']) ?></span>
                    <?php else : ?>
                      <span class="text-muted fst-italic small">Belum ditugaskan</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($b['status'] === 'Menunggu') : ?>
                      <span class="bp-badge bp-badge-warning">Menunggu</span>
                    <?php elseif ($b['status'] === 'Proses') : ?>
                      <span class="bp-badge bp-badge-info">Diproses</span>
                    <?php elseif ($b['status'] === 'Selesai') : ?>
                      <span class="bp-badge bp-badge-success">Selesai</span>
                    <?php else : ?>
                      <span class="bp-badge bp-badge-secondary"><?= esc($b['status']) ?></span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else : ?>
        <div class="bp-empty-state">
          <div class="bp-empty-icon"><i class="bi bi-inbox"></i></div>
          <h6 class="fw-bold text-dark">Belum ada pesanan masuk</h6>
          <p class="text-muted small mb-0">Booking pelanggan terbaru akan muncul secara otomatis di sini.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="bp-card h-100">
      <div class="bp-card-header">
        <h5 class="bp-card-title">
          <i class="bi bi-lightning-charge-fill text-warning"></i>
          <span>Aksi Cepat</span>
        </h5>
      </div>
      <div class="bp-card-body d-flex flex-column gap-3">
        <a href="<?= base_url('admin/booking') ?>" class="bp-quick-action">
          <div class="icon-box"><i class="bi bi-calendar2-check"></i></div>
          <div>
            <div class="fw-bold small">Kelola Booking</div>
            <div class="text-muted" style="font-size: 0.78rem;">Tugaskan teknisi ke pesanan baru</div>
          </div>
        </a>

        <a href="<?= base_url('admin/layanan') ?>" class="bp-quick-action">
          <div class="icon-box"><i class="bi bi-tools"></i></div>
          <div>
            <div class="fw-bold small">Katalog Layanan</div>
            <div class="text-muted" style="font-size: 0.78rem;"><?= $totalLayanan ?> layanan tersedia</div>
          </div>
        </a>

        <a href="<?= base_url('admin/teknisi') ?>" class="bp-quick-action">
          <div class="icon-box"><i class="bi bi-people"></i></div>
          <div>
            <div class="fw-bold small">Data Teknisi</div>
            <div class="text-muted" style="font-size: 0.78rem;">Pantau kehadiran <?= $totalTeknisi ?> teknisi</div>
          </div>
        </a>

        <a href="<?= base_url('admin/teknisi/tambah') ?>" class="bp-quick-action">
          <div class="icon-box"><i class="bi bi-person-plus"></i></div>
          <div>
            <div class="fw-bold small">Tambah Teknisi Baru</div>
            <div class="text-muted" style="font-size: 0.78rem;">Daftarkan akun staf bengkel</div>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
