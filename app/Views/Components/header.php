<?php
$username = session()->get('username') ?? 'Pengguna';
$role     = session()->get('role') ?? 'guest';
$initial  = strtoupper(substr($username, 0, 1));

$homeUrl = base_url('login');
if ($role === 'admin') {
    $homeUrl = base_url('admin/dashboard');
} elseif ($role === 'teknisi') {
    $homeUrl = base_url('teknisi/jadwal');
} elseif ($role === 'pelanggan') {
    $homeUrl = base_url('pelanggan/home');
}

$roleLabel = [
    'admin'     => 'Administrator',
    'teknisi'   => 'Teknisi Bengkel',
    'pelanggan' => 'Pelanggan',
][$role] ?? ucfirst($role);

$hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulanList = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tanggalSekarang = $hariList[(int) date('w')] . ', ' . date('d') . ' ' . $bulanList[(int) date('n')] . ' ' . date('Y');
?>
<header id="header" class="bp-header">
  <div class="bp-header-left">
    <a href="<?= $homeUrl ?>" class="bp-brand">
      <span class="bp-brand-icon" aria-hidden="true">
        <i class="bi bi-wrench-adjustable-circle-fill fs-5"></i>
      </span>
      <span class="bp-brand-text d-none d-sm-inline">Bengkel<span>pedia</span></span>
    </a>

    <button id="bpSidebarToggle" type="button" class="bp-sidebar-toggle" aria-label="Toggle menu">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <div class="bp-header-right">
    <div class="bp-date-pill d-none d-md-inline-flex">
      <i class="bi bi-calendar3 text-primary"></i>
      <span><?= $tanggalSekarang ?></span>
    </div>

    <div class="dropdown">
      <button class="bp-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="bp-avatar"><?= esc($initial) ?></span>
        <span class="bp-profile-meta d-none d-sm-block">
          <span class="bp-profile-name"><?= esc($username) ?></span>
          <span class="bp-profile-role"><?= esc($roleLabel) ?></span>
        </span>
      </button>

      <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 p-2" style="min-width: 220px;">
        <li class="px-3 py-2 mb-1 bg-light rounded-2">
          <div class="fw-bold text-dark small"><?= esc($username) ?></div>
          <div class="text-muted" style="font-size: 0.75rem;"><?= esc($roleLabel) ?></div>
        </li>
        <li>
          <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="<?= $homeUrl ?>">
            <i class="bi bi-grid text-primary"></i>
            <span>Beranda</span>
          </a>
        </li>
        <?php if ($role === 'teknisi') : ?>
          <li>
            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="<?= base_url('teknisi/profil') ?>">
              <i class="bi bi-person-badge text-primary"></i>
              <span>Profil &amp; Absensi</span>
            </a>
          </li>
        <?php elseif ($role === 'pelanggan') : ?>
          <li>
            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="<?= base_url('pelanggan/riwayat') ?>">
              <i class="bi bi-clock-history text-primary"></i>
              <span>Riwayat Booking</span>
            </a>
          </li>
        <?php endif; ?>
        <li><hr class="dropdown-divider my-2"></li>
        <li>
          <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 text-danger" href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</header>
