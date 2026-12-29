<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
$jadwalList    = $jadwal ?? [];
$totalTugas    = count($jadwalList);
$countMenunggu = 0;
$countProses   = 0;
$countSelesai  = 0;
foreach ($jadwalList as $j) {
    $st = $j['status'] ?? '';
    if ($st === 'Menunggu') {
        $countMenunggu++;
    } elseif ($st === 'Proses') {
        $countProses++;
    } elseif ($st === 'Selesai') {
        $countSelesai++;
    }
}
?>

<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Jadwal Tugas Harian</h1>
    <p class="bp-page-subtitle">Daftar pengerjaan servis kendaraan yang ditugaskan kepada Anda.</p>
    <ul class="bp-breadcrumb">
      <li class="active">Jadwal Tugas</li>
    </ul>
  </div>
  <a href="<?= base_url('teknisi/profil') ?>" class="btn btn-light-outline px-3 py-2">
    <i class="bi bi-person-badge me-1"></i> Update Kehadiran
  </a>
</div>

<?php if (session()->getFlashdata('pesan')) : ?>
  <div class="alert alert-success bp-alert auto-dismiss alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('pesan')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>

<!-- Summary Counters -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Total Tugas</div>
        <div class="bp-stat-value tabular-nums"><?= $totalTugas ?></div>
      </div>
      <div class="bp-stat-icon blue"><i class="bi bi-clipboard2-check-fill"></i></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Menunggu</div>
        <div class="bp-stat-value tabular-nums text-warning"><?= $countMenunggu ?></div>
      </div>
      <div class="bp-stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Dikerjakan</div>
        <div class="bp-stat-value tabular-nums text-info"><?= $countProses ?></div>
      </div>
      <div class="bp-stat-icon sky"><i class="bi bi-gear-wide-connected"></i></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="bp-stat-card">
      <div>
        <div class="bp-stat-label">Selesai</div>
        <div class="bp-stat-value tabular-nums text-success"><?= $countSelesai ?></div>
      </div>
      <div class="bp-stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
    </div>
  </div>
</div>

<div class="bp-card">
  <div class="bp-card-header" data-table-filter="#teknisiJadwalTable">
    <div class="bp-filter-chips">
      <button type="button" class="bp-chip active" data-filter-status="all">Semua</button>
      <button type="button" class="bp-chip" data-filter-status="menunggu">Menunggu</button>
      <button type="button" class="bp-chip" data-filter-status="proses">Proses</button>
      <button type="button" class="bp-chip" data-filter-status="selesai">Selesai</button>
    </div>

    <div class="bp-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="form-control" data-filter-search placeholder="Cari pelanggan atau layanan...">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table bp-table" id="teknisiJadwalTable">
      <thead>
        <tr>
          <th>Jam &amp; Tanggal</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($jadwalList)) : ?>
          <?php foreach ($jadwalList as $j) : ?>
            <tr data-filter-row data-status="<?= esc(strtolower($j['status'])) ?>">
              <td class="tabular-nums">
                <div class="fw-bold text-primary"><?= date('H:i', strtotime($j['jam_booking'])) ?> WIB</div>
                <?php if (!empty($j['tanggal_booking'])) : ?>
                  <small class="text-muted"><?= date('d M Y', strtotime($j['tanggal_booking'])) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="bp-avatar bp-avatar-sm bp-avatar-soft"><?= esc(strtoupper(substr($j['nama_pelanggan'] ?? 'P', 0, 1))) ?></span>
                  <span class="fw-semibold text-dark"><?= esc($j['nama_pelanggan']) ?></span>
                </div>
              </td>
              <td class="fw-medium"><?= esc($j['nama_layanan']) ?></td>
              <td>
                <?php if ($j['status'] === 'Menunggu') : ?>
                  <span class="bp-badge bp-badge-warning">Menunggu</span>
                <?php elseif ($j['status'] === 'Proses') : ?>
                  <span class="bp-badge bp-badge-info">Proses</span>
                <?php elseif ($j['status'] === 'Selesai') : ?>
                  <span class="bp-badge bp-badge-success">Selesai</span>
                <?php else : ?>
                  <span class="bp-badge bp-badge-secondary"><?= esc($j['status']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <?php if ($j['status'] === 'Menunggu') : ?>
                  <form action="<?= base_url('teknisi/kerjakan/' . ($j['id_booking'] ?? $j['id'])) ?>" method="post" class="d-inline">
                    <button type="submit" class="btn btn-sm btn-primary px-3">
                      <i class="bi bi-play-fill me-1"></i> Mulai Kerjakan
                    </button>
                  </form>
                <?php elseif ($j['status'] === 'Proses') : ?>
                  <form action="<?= base_url('teknisi/selesai/' . ($j['id_booking'] ?? $j['id'])) ?>" method="post" class="d-inline">
                    <button type="submit" class="btn btn-sm btn-success px-3" onclick="return confirm('Apakah pekerjaan ini sudah selesai?');">
                      <i class="bi bi-check2-circle me-1"></i> Selesaikan
                    </button>
                  </form>
                <?php else : ?>
                  <span class="text-muted small"><i class="bi bi-check-all text-success me-1"></i>Tuntas</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr data-empty-filter class="d-none">
            <td colspan="5" class="text-center py-5 text-muted">
              Tidak ada tugas yang sesuai dengan filter.
            </td>
          </tr>
        <?php else : ?>
          <tr>
            <td colspan="5">
              <div class="bp-empty-state">
                <div class="bp-empty-icon"><i class="bi bi-calendar-check"></i></div>
                <h6 class="fw-bold text-dark">Tidak ada jadwal tugas saat ini</h6>
                <p class="text-muted small mb-0">Tugas servis yang ditugaskan admin akan tampil di sini.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
