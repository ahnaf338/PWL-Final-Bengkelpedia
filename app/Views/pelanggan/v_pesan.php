<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Pesan Layanan Bengkel</h1>
    <p class="bp-page-subtitle">Pilih layanan yang Anda butuhkan dan tentukan jadwal kedatangan.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('pelanggan/home') ?>">Home</a></li>
      <li class="active">Pesan Layanan</li>
    </ul>
  </div>
</div>

<form action="<?= base_url('pelanggan/simpan-pesan') ?>" method="post" id="formBooking">
  <div class="row g-4">
    <!-- Left: Interactive Service Card Grid -->
    <div class="col-lg-8">
      <div class="bp-card mb-4">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <span class="bp-badge bp-badge-primary no-dot">1</span>
            <span>Pilih Layanan Servis</span>
          </h5>
          <span class="text-muted small"><?= count($layanan ?? []) ?> layanan tersedia</span>
        </div>

        <div class="bp-card-body">
          <?php if (!empty($layanan)) : ?>
            <input type="hidden" name="id_layanan" id="selectedLayananId" required>

            <div class="row g-3" id="serviceGrid">
              <?php foreach ($layanan as $l) : ?>
                <div class="col-sm-6 col-xl-4">
                  <div
                    class="bp-service-option"
                    role="button"
                    tabindex="0"
                    data-id="<?= esc($l['id']) ?>"
                    data-name="<?= esc($l['nama_layanan']) ?>"
                    data-price="<?= esc($l['harga']) ?>"
                    data-price-formatted="Rp <?= number_format($l['harga'], 0, ',', '.') ?>"
                    data-duration="<?= esc($l['durasi']) ?> Menit"
                  >
                    <span class="bp-service-check"><i class="bi bi-check-lg"></i></span>
                    <?php if (!empty($l['foto'])) : ?>
                      <img src="<?= base_url('assets/img/layanan/' . $l['foto']) ?>" alt="<?= esc($l['nama_layanan']) ?>" class="bp-service-option-img">
                    <?php else : ?>
                      <div class="bp-service-option-img d-flex align-items-center justify-content-center text-muted">
                        <i class="bi bi-tools fs-1"></i>
                      </div>
                    <?php endif; ?>

                    <div class="bp-service-option-body">
                      <h6 class="fw-bold text-dark mb-1"><?= esc($l['nama_layanan']) ?></h6>
                      <?php if (!empty($l['deskripsi'])) : ?>
                        <p class="text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                          <?= esc($l['deskripsi']) ?>
                        </p>
                      <?php else : ?>
                        <p class="text-muted small mb-3">Perawatan kendaraan profesional oleh teknisi berpengalaman.</p>
                      <?php endif; ?>

                      <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                        <span class="fw-bold text-primary tabular-nums">Rp <?= number_format($l['harga'], 0, ',', '.') ?></span>
                        <span class="text-muted small text-nowrap"><i class="bi bi-clock me-1"></i><?= esc($l['durasi']) ?> mnt</span>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <div id="serviceError" class="text-danger small mt-2 d-none">
              <i class="bi bi-exclamation-circle me-1"></i> Silakan pilih salah satu layanan terlebih dahulu.
            </div>
          <?php else : ?>
            <div class="bp-empty-state">
              <div class="bp-empty-icon"><i class="bi bi-tools"></i></div>
              <h6 class="fw-bold text-dark">Belum ada layanan tersedia</h6>
              <p class="text-muted small mb-0">Silakan hubungi admin bengkel untuk informasi lebih lanjut.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Step 2: Schedule Selection -->
      <div class="bp-card">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <span class="bp-badge bp-badge-primary no-dot">2</span>
            <span>Tentukan Jadwal Kedatangan</span>
          </h5>
        </div>
        <div class="bp-card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="tanggalBooking" class="form-label">Tanggal Booking</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-calendar-date text-primary"></i></span>
                <input
                  type="date"
                  id="tanggalBooking"
                  name="tanggal_booking"
                  class="form-control"
                  min="<?= date('Y-m-d') ?>"
                  value="<?= date('Y-m-d') ?>"
                  required
                >
              </div>
            </div>
            <div class="col-md-6">
              <label for="jamBooking" class="form-label">Jam Kedatangan</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-clock text-primary"></i></span>
                <input
                  type="time"
                  id="jamBooking"
                  name="jam_booking"
                  class="form-control"
                  value="09:00"
                  required
                >
              </div>
            </div>
          </div>
          <div class="form-text mt-2">
            <i class="bi bi-info-circle me-1"></i> Pastikan datang 10 menit sebelum jadwal yang dipilih.
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Sticky Booking Summary -->
    <div class="col-lg-4">
      <div class="bp-card bp-sticky-summary">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <i class="bi bi-receipt text-primary"></i>
            <span>Ringkasan Booking</span>
          </h5>
        </div>
        <div class="bp-card-body">
          <div id="summaryEmpty" class="text-center py-4">
            <i class="bi bi-hand-index-thumb fs-2 text-muted d-block mb-2"></i>
            <div class="small text-muted">Klik salah satu kartu layanan di sebelah kiri untuk melihat ringkasan harga.</div>
          </div>

          <div id="summaryDetails" class="d-none">
            <div class="mb-3 pb-3 border-bottom">
              <div class="text-muted small mb-1">Layanan Dipilih</div>
              <div class="fw-bold text-dark fs-6" id="summaryName">-</div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 small">
              <span class="text-muted">Estimasi Durasi</span>
              <span class="fw-semibold text-dark" id="summaryDuration">-</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 small">
              <span class="text-muted">Tanggal</span>
              <span class="fw-semibold text-dark tabular-nums" id="summaryDate">-</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom small">
              <span class="text-muted">Jam Kedatangan</span>
              <span class="fw-semibold text-dark tabular-nums" id="summaryTime">-</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <span class="fw-bold text-dark">Estimasi Total</span>
              <span class="fw-bold text-primary fs-5 tabular-nums" id="summaryPrice">Rp 0</span>
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2 fs-6" <?= empty($layanan) ? 'disabled' : '' ?>>
            <i class="bi bi-send-check me-1"></i> Kirim Pesanan Booking
          </button>

          <div class="text-center text-muted mt-3" style="font-size: 0.78rem;">
            <i class="bi bi-shield-check text-success me-1"></i> Pembayaran dapat dilakukan setelah booking dibuat.
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.bp-service-option');
  const hiddenInput = document.getElementById('selectedLayananId');
  const errorBox = document.getElementById('serviceError');
  const summaryEmpty = document.getElementById('summaryEmpty');
  const summaryDetails = document.getElementById('summaryDetails');
  const summaryName = document.getElementById('summaryName');
  const summaryDuration = document.getElementById('summaryDuration');
  const summaryPrice = document.getElementById('summaryPrice');
  const summaryDate = document.getElementById('summaryDate');
  const summaryTime = document.getElementById('summaryTime');
  const dateInput = document.getElementById('tanggalBooking');
  const timeInput = document.getElementById('jamBooking');
  const form = document.getElementById('formBooking');

  const updateScheduleSummary = () => {
    if (dateInput && dateInput.value) {
      const d = new Date(dateInput.value + 'T00:00:00');
      summaryDate.textContent = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }
    if (timeInput && timeInput.value) {
      summaryTime.textContent = timeInput.value + ' WIB';
    }
  };

  const selectCard = (card) => {
    cards.forEach((c) => c.classList.remove('selected'));
    card.classList.add('selected');
    hiddenInput.value = card.dataset.id;
    summaryName.textContent = card.dataset.name;
    summaryDuration.textContent = card.dataset.duration;
    summaryPrice.textContent = card.dataset.priceFormatted;
    summaryEmpty.classList.add('d-none');
    summaryDetails.classList.remove('d-none');
    if (errorBox) errorBox.classList.add('d-none');
    updateScheduleSummary();
  };

  cards.forEach((card) => {
    card.addEventListener('click', () => selectCard(card));
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        selectCard(card);
      }
    });
  });

  if (dateInput) dateInput.addEventListener('change', updateScheduleSummary);
  if (timeInput) timeInput.addEventListener('change', updateScheduleSummary);

  if (form) {
    form.addEventListener('submit', (e) => {
      if (hiddenInput && !hiddenInput.value) {
        e.preventDefault();
        if (errorBox) errorBox.classList.remove('d-none');
        document.getElementById('serviceGrid')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
  }
});
</script>
<?= $this->endSection() ?>
