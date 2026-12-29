<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$namaLengkap = $user['nama_lengkap'] ?? session()->get('username') ?? 'Teknisi';
$spesialisasi = $user['spesialisasi'] ?? '';
$statusSaatIni = $user['status_kehadiran'] ?? 'Off';
$initial = strtoupper(substr($namaLengkap, 0, 1));

$badgeMap = [
    'Hadir' => 'bp-badge-success',
    'Izin'  => 'bp-badge-warning',
    'Sakit' => 'bp-badge-warning',
    'Off'   => 'bp-badge-danger',
];
$badgeClass = $badgeMap[$statusSaatIni] ?? 'bp-badge-secondary';

$opsiKehadiran = [
    'Hadir' => ['color' => '#16a34a', 'label' => 'Hadir', 'desc' => 'Siap menerima tugas servis'],
    'Izin'  => ['color' => '#eab308', 'label' => 'Izin', 'desc' => 'Sedang berhalangan sementara'],
    'Sakit' => ['color' => '#f97316', 'label' => 'Sakit', 'desc' => 'Sedang dalam masa istirahat'],
    'Off'   => ['color' => '#dc2626', 'label' => 'Off / Libur', 'desc' => 'Tidak bertugas hari ini'],
];
?>

<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Profil &amp; Absensi</h1>
    <p class="bp-page-subtitle">Perbarui status kehadiran agar admin dapat menugaskan pekerjaan dengan tepat.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('teknisi/jadwal') ?>">Jadwal Tugas</a></li>
      <li class="active">Profil &amp; Absensi</li>
    </ul>
  </div>
</div>

<?php if (session()->getFlashdata('pesan')) : ?>
  <div class="alert alert-success bp-alert auto-dismiss alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('pesan')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>

<div class="row g-4">
  <!-- Profile Card -->
  <div class="col-lg-5">
    <div class="bp-card h-100">
      <div class="bp-card-body text-center p-4">
        <div class="bp-avatar bp-avatar-lg mx-auto mb-3 shadow-sm"><?= esc($initial) ?></div>
        <h4 class="fw-bold text-dark mb-1"><?= esc($namaLengkap) ?></h4>
        <div class="text-muted small mb-3">@<?= esc($user['username'] ?? '-') ?></div>

        <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
          <?php if ($spesialisasi) : ?>
            <span class="bp-badge bp-badge-primary no-dot">
              <i class="bi bi-wrench-adjustable"></i> <?= esc($spesialisasi) ?>
            </span>
          <?php else : ?>
            <span class="bp-badge bp-badge-danger no-dot">Spesialisasi Belum Diatur</span>
          <?php endif; ?>
          <span class="bp-badge <?= $badgeClass ?>"><?= esc($statusSaatIni) ?></span>
        </div>

        <div class="text-start border-top pt-3 d-flex flex-column gap-2 small">
          <div class="d-flex justify-content-between">
            <span class="text-muted"><i class="bi bi-person-badge me-1"></i> Peran</span>
            <span class="fw-semibold text-dark">Teknisi Bengkel</span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-muted"><i class="bi bi-whatsapp me-1"></i> Kontak</span>
            <span class="fw-semibold text-dark tabular-nums"><?= esc($user['no_telp'] ?? '-') ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Attendance Form Card -->
  <div class="col-lg-7">
    <div class="bp-card h-100">
      <div class="bp-card-header">
        <h5 class="bp-card-title">
          <i class="bi bi-calendar-check text-primary"></i>
          <span>Update Status Kehadiran Hari Ini</span>
        </h5>
      </div>
      <div class="bp-card-body">
        <form action="<?= base_url('teknisi/update-absen') ?>" method="post">
          <div class="row g-3 mb-4">
            <?php foreach ($opsiKehadiran as $val => $meta) : ?>
              <?php $id = 'absen_' . strtolower($val); ?>
              <div class="col-sm-6">
                <input
                  type="radio"
                  class="btn-check"
                  name="status_kehadiran"
                  id="<?= $id ?>"
                  value="<?= $val ?>"
                  <?= ($statusSaatIni === $val) ? 'checked' : '' ?>
                >
                <label class="bp-attendance-option w-100 h-100" for="<?= $id ?>">
                  <span class="bp-status-dot" style="background: <?= $meta['color'] ?>;"></span>
                  <div>
                    <div class="fw-bold text-dark small"><?= $meta['label'] ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= $meta['desc'] ?></div>
                  </div>
                </label>
              </div>
            <?php endforeach; ?>
          </div>

          <button type="submit" class="btn btn-primary px-4 py-2">
            <i class="bi bi-check2-circle me-1"></i> Simpan Status Kehadiran
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
