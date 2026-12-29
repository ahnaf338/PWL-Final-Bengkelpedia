<?php
$role     = session()->get('role') ?? '';
$username = session()->get('username') ?? 'Pengguna';
$initial  = strtoupper(substr($username, 0, 1));
$roleLabel = [
    'admin'     => 'Administrator',
    'teknisi'   => 'Teknisi',
    'pelanggan' => 'Pelanggan',
][$role] ?? ucfirst($role);
?>
<aside id="sidebar" class="bp-sidebar">
  <div>
    <?php if ($role === 'admin') : ?>
      <div class="bp-nav-heading">Manajemen Bengkel</div>
      <ul class="bp-nav">
        <li>
          <a class="bp-nav-link <?= url_is('admin/dashboard') ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
          </a>
        </li>
        <li>
          <a class="bp-nav-link <?= url_is('admin/booking*') ? 'active' : '' ?>" href="<?= base_url('admin/booking') ?>">
            <i class="bi bi-calendar2-check-fill"></i><span>Daftar Booking</span>
          </a>
        </li>
        <li>
          <a class="bp-nav-link <?= url_is('admin/layanan*') ? 'active' : '' ?>" href="<?= base_url('admin/layanan') ?>">
            <i class="bi bi-tools"></i><span>Kelola Layanan</span>
          </a>
        </li>
        <li>
          <a class="bp-nav-link <?= url_is('admin/teknisi*') ? 'active' : '' ?>" href="<?= base_url('admin/teknisi') ?>">
            <i class="bi bi-people-fill"></i><span>Data Teknisi</span>
          </a>
        </li>
      </ul>

    <?php elseif ($role === 'teknisi') : ?>
      <div class="bp-nav-heading">Area Teknisi</div>
      <ul class="bp-nav">
        <li>
          <a class="bp-nav-link <?= url_is('teknisi/jadwal*') ? 'active' : '' ?>" href="<?= base_url('teknisi/jadwal') ?>">
            <i class="bi bi-calendar-event-fill"></i><span>Jadwal Tugas Harian</span>
          </a>
        </li>
        <li>
          <a class="bp-nav-link <?= url_is('teknisi/profil*') ? 'active' : '' ?>" href="<?= base_url('teknisi/profil') ?>">
            <i class="bi bi-person-badge-fill"></i><span>Profil &amp; Absensi</span>
          </a>
        </li>
      </ul>

    <?php elseif ($role === 'pelanggan') : ?>
      <div class="bp-nav-heading">Layanan Pelanggan</div>
      <ul class="bp-nav">
        <li>
          <a class="bp-nav-link <?= url_is('pelanggan/home') ? 'active' : '' ?>" href="<?= base_url('pelanggan/home') ?>">
            <i class="bi bi-house-door-fill"></i><span>Halaman Utama</span>
          </a>
        </li>
        <li>
          <a class="bp-nav-link <?= url_is('pelanggan/pesan*') ? 'active' : '' ?>" href="<?= base_url('pelanggan/pesan') ?>">
            <i class="bi bi-calendar-plus-fill"></i><span>Pesan Layanan</span>
          </a>
        </li>
        <li>
          <a class="bp-nav-link <?= (url_is('pelanggan/riwayat*') || url_is('pelanggan/bayar*')) ? 'active' : '' ?>" href="<?= base_url('pelanggan/riwayat') ?>">
            <i class="bi bi-clock-history"></i><span>Riwayat Booking</span>
          </a>
        </li>
      </ul>
    <?php endif; ?>
  </div>

  <div class="bp-sidebar-footer">
    <div class="bp-role-card">
      <span class="bp-avatar bp-avatar-sm"><?= esc($initial) ?></span>
      <div class="overflow-hidden">
        <div class="fw-bold small text-dark text-truncate"><?= esc($username) ?></div>
        <div class="text-muted" style="font-size: 0.72rem;"><?= esc($roleLabel) ?></div>
      </div>
    </div>

    <ul class="bp-nav">
      <li>
        <a class="bp-nav-link logout" href="<?= base_url('logout') ?>">
          <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>
      </li>
    </ul>
  </div>
</aside>
