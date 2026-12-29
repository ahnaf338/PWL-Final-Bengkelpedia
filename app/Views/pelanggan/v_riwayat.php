<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Riwayat Booking</h1>
    <p class="bp-page-subtitle">Pantau seluruh status pemesanan servis dan lakukan pembayaran Anda di sini.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('pelanggan/home') ?>">Home</a></li>
      <li class="active">Riwayat Booking</li>
    </ul>
  </div>
  <a href="<?= base_url('pelanggan/pesan') ?>" class="btn btn-primary px-3 py-2">
    <i class="bi bi-plus-lg me-1"></i> Booking Baru
  </a>
</div>

<div class="bp-card">
  <div class="bp-card-header" data-table-filter="#riwayatPelangganTable">
    <div class="bp-filter-chips">
      <button type="button" class="bp-chip active" data-filter-status="all">Semua</button>
      <button type="button" class="bp-chip" data-filter-status="menunggu">Menunggu</button>
      <button type="button" class="bp-chip" data-filter-status="proses">Diproses</button>
      <button type="button" class="bp-chip" data-filter-status="selesai">Selesai</button>
    </div>

    <div class="bp-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="form-control" data-filter-search placeholder="Cari layanan atau teknisi...">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table bp-table" id="riwayatPelangganTable">
      <thead>
        <tr>
          <th style="width: 60px;">No</th>
          <th>Kode &amp; Jadwal</th>
          <th>Layanan</th>
          <th>Harga</th>
          <th>Teknisi</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($riwayat)) : ?>
          <?php $no = 1; foreach ($riwayat as $r) : ?>
            <tr data-filter-row data-status="<?= esc(strtolower($r['status'])) ?>">
              <td class="text-muted tabular-nums"><?= $no++ ?></td>
              <td class="tabular-nums">
                <div class="fw-bold text-primary small">BENGKEL-<?= esc($r['id_booking']) ?></div>
                <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($r['tanggal_booking'])) ?></div>
                <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($r['jam_booking'])) ?> WIB</small>
              </td>
              <td class="fw-medium"><?= esc($r['nama_layanan']) ?></td>
              <td class="tabular-nums fw-bold text-dark">
                Rp <?= number_format($r['harga'], 0, ',', '.') ?>
              </td>
              <td>
                <?php if (!empty($r['nama_teknisi'])) : ?>
                  <div class="d-flex align-items-center gap-2">
                    <span class="bp-avatar bp-avatar-sm bp-avatar-soft"><?= esc(strtoupper(substr($r['nama_teknisi'], 0, 1))) ?></span>
                    <span class="fw-medium"><?= esc($r['nama_teknisi']) ?></span>
                  </div>
                <?php else : ?>
                  <span class="text-muted fst-italic small">Menunggu Konfirmasi Admin</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($r['status'] === 'Menunggu') : ?>
                  <span class="bp-badge bp-badge-warning">Menunggu</span>
                <?php elseif ($r['status'] === 'Proses') : ?>
                  <span class="bp-badge bp-badge-info">Diproses</span>
                <?php elseif ($r['status'] === 'Selesai' || $r['status'] === 'Lunas') : ?>
                  <span class="bp-badge bp-badge-success"><?= esc($r['status']) ?></span>
                <?php else : ?>
                  <span class="bp-badge bp-badge-secondary"><?= esc($r['status']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <?php if ($r['status'] === 'Menunggu') : ?>
                  <a href="<?= base_url('pelanggan/bayar/' . $r['id_booking']) ?>" class="btn btn-sm btn-success px-3">
                    <i class="bi bi-wallet2 me-1"></i> Bayar
                  </a>
                <?php else : ?>
                  <span class="text-muted small"><i class="bi bi-check2-all text-success me-1"></i>Terkonfirmasi</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr data-empty-filter class="d-none">
            <td colspan="7" class="text-center py-5 text-muted">
              Tidak ada riwayat booking yang sesuai dengan filter.
            </td>
          </tr>
        <?php else : ?>
          <tr>
            <td colspan="7">
              <div class="bp-empty-state">
                <div class="bp-empty-icon"><i class="bi bi-clock-history"></i></div>
                <h6 class="fw-bold text-dark">Belum ada riwayat pemesanan</h6>
                <p class="text-muted small mb-3">Anda belum pernah melakukan booking layanan servis kendaraan.</p>
                <a href="<?= base_url('pelanggan/pesan') ?>" class="btn btn-primary btn-sm px-4">
                  <i class="bi bi-calendar-plus me-1"></i> Pesan Layanan Sekarang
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
