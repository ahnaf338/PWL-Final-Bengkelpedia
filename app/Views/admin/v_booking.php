<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Daftar Booking</h1>
    <p class="bp-page-subtitle">Pantau semua pesanan servis dan tugaskan teknisi yang tersedia.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li class="active">Daftar Booking</li>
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

<div class="bp-card">
  <div class="bp-card-header" data-table-filter="#adminBookingTable">
    <div class="bp-filter-chips">
      <button type="button" class="bp-chip active" data-filter-status="all">Semua</button>
      <button type="button" class="bp-chip" data-filter-status="menunggu">Menunggu</button>
      <button type="button" class="bp-chip" data-filter-status="proses">Diproses</button>
      <button type="button" class="bp-chip" data-filter-status="selesai">Selesai</button>
    </div>

    <div class="bp-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="form-control" data-filter-search placeholder="Cari pelanggan atau layanan...">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table bp-table" id="adminBookingTable">
      <thead>
        <tr>
          <th>Kode &amp; Jadwal</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Status</th>
          <th style="min-width: 280px;">Teknisi Bertugas</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($booking)) : ?>
          <?php foreach ($booking as $b) : ?>
            <tr data-filter-row data-status="<?= esc(strtolower($b['status'])) ?>">
              <td class="tabular-nums">
                <div class="fw-bold text-primary small">BENGKEL-<?= esc($b['id_booking'] ?? $b['id']) ?></div>
                <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($b['tanggal_booking'])) ?></div>
                <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($b['jam_booking'])) ?> WIB</small>
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="bp-avatar bp-avatar-sm bp-avatar-soft"><?= esc(strtoupper(substr($b['nama_pelanggan'] ?? 'P', 0, 1))) ?></span>
                  <span class="fw-semibold text-dark"><?= esc($b['nama_pelanggan']) ?></span>
                </div>
              </td>
              <td>
                <span class="fw-medium"><?= esc($b['nama_layanan']) ?></span>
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
              <td>
                <?php if (empty($b['id_teknisi'])) : ?>
                  <form action="<?= base_url('admin/booking/assign/' . ($b['id_booking'] ?? $b['id'])) ?>" method="post" class="d-flex gap-2">
                    <select name="id_teknisi" class="form-select form-select-sm" required>
                      <option value="">-- Pilih Teknisi --</option>
                      <?php foreach ($teknisi as $t) : ?>
                        <option value="<?= esc($t['id']) ?>">
                          <?= esc($t['nama_lengkap']) ?> (<?= esc($t['status_kehadiran']) ?>)
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary text-nowrap px-3">
                      <i class="bi bi-person-plus me-1"></i> Tugaskan
                    </button>
                  </form>
                <?php else : ?>
                  <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill" style="background: var(--bp-primary-soft); color: var(--bp-primary);">
                    <i class="bi bi-person-check-fill"></i>
                    <span class="fw-semibold small"><?= esc($b['nama_teknisi']) ?></span>
                  </div>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr data-empty-filter class="d-none">
            <td colspan="5" class="text-center py-5 text-muted">
              <i class="bi bi-search fs-3 d-block mb-2"></i>
              Tidak ada booking yang sesuai dengan filter.
            </td>
          </tr>
        <?php else : ?>
          <tr>
            <td colspan="5">
              <div class="bp-empty-state">
                <div class="bp-empty-icon"><i class="bi bi-calendar-x"></i></div>
                <h6 class="fw-bold text-dark">Belum ada pesanan masuk</h6>
                <p class="text-muted small mb-0">Pesanan dari pelanggan akan muncul di tabel ini.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
