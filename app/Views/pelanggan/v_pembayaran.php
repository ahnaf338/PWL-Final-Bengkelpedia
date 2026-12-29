<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Pembayaran Layanan</h1>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('pelanggan/home') ?>">Home</a></li>
      <li><a href="<?= base_url('pelanggan/riwayat') ?>">Riwayat Booking</a></li>
      <li class="active">Pembayaran</li>
    </ul>
  </div>
  <a href="<?= base_url('pelanggan/riwayat') ?>" class="btn btn-light-outline px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
  </a>
</div>

<div class="py-2">
  <div class="bp-checkout-card">
    <div class="bp-checkout-header">
      <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px; background: rgba(255,255,255,0.14);">
        <i class="bi bi-wallet2 fs-2 text-warning"></i>
      </div>
      <div class="text-uppercase small fw-semibold mb-1" style="color: rgba(255,255,255,0.72); letter-spacing: 0.08em;">
        Total Tagihan
      </div>
      <div class="bp-checkout-amount tabular-nums">
        Rp <?= number_format($harga, 0, ',', '.') ?>
      </div>
      <div class="mt-2">
        <span class="bp-badge no-dot" style="background: rgba(255,255,255,0.15); color: #fff;">
          <i class="bi bi-receipt"></i> ID Booking: BENGKEL-<?= esc($id_booking) ?>
        </span>
      </div>
    </div>

    <div class="p-4">
      <div id="paymentStatusAlert" class="alert bp-alert d-none mb-3" role="alert"></div>

      <p class="text-center text-muted small mb-4">
        Klik tombol di bawah ini untuk membuka jendela pembayaran Midtrans yang mendukung Virtual Account, QRIS, e-Wallet, dan Kartu Kredit.
      </p>

      <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
        <span class="bp-badge bp-badge-secondary no-dot"><i class="bi bi-qr-code"></i> QRIS</span>
        <span class="bp-badge bp-badge-secondary no-dot"><i class="bi bi-bank"></i> Virtual Account</span>
        <span class="bp-badge bp-badge-secondary no-dot"><i class="bi bi-phone"></i> E-Wallet</span>
        <span class="bp-badge bp-badge-secondary no-dot"><i class="bi bi-credit-card"></i> Kartu</span>
      </div>

      <button id="pay-button" type="button" class="btn btn-primary btn-lg w-100 rounded-3 shadow-sm">
        <i class="bi bi-lock-fill me-2"></i> Bayar Sekarang
      </button>

      <div class="text-center mt-3 text-muted small">
        <i class="bi bi-shield-fill-check text-success me-1"></i>
        Transaksi aman &amp; terenkripsi oleh <strong>Midtrans</strong>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Library JavaScript Midtrans Mode Sandbox -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey) ?>"></script>

<script type="text/javascript">
  const payBtn = document.getElementById('pay-button');
  const statusAlert = document.getElementById('paymentStatusAlert');

  const showPaymentStatus = (type, icon, message) => {
    statusAlert.className = 'alert bp-alert alert-' + type + ' mb-3';
    statusAlert.innerHTML = '<i class="bi ' + icon + ' fs-5 flex-shrink-0"></i><div>' + message + '</div>';
  };

  payBtn.addEventListener('click', function () {
    payBtn.disabled = true;
    payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Membuka Pembayaran...';

    snap.pay('<?= esc($snapToken) ?>', {
      onSuccess: function () {
        showPaymentStatus('success', 'bi-check-circle-fill', 'Pembayaran berhasil! Mengalihkan ke riwayat booking...');
        setTimeout(() => {
          window.location.href = "<?= base_url('pelanggan/riwayat') ?>";
        }, 1200);
      },
      onPending: function () {
        showPaymentStatus('warning', 'bi-hourglass-split', 'Menunggu pembayaran Anda diselesaikan. Mengalihkan ke riwayat booking...');
        setTimeout(() => {
          window.location.href = "<?= base_url('pelanggan/riwayat') ?>";
        }, 1500);
      },
      onError: function () {
        payBtn.disabled = false;
        payBtn.innerHTML = '<i class="bi bi-lock-fill me-2"></i> Coba Bayar Lagi';
        showPaymentStatus('danger', 'bi-exclamation-triangle-fill', 'Maaf, pembayaran gagal diproses. Silakan coba lagi.');
      },
      onClose: function () {
        payBtn.disabled = false;
        payBtn.innerHTML = '<i class="bi bi-lock-fill me-2"></i> Bayar Sekarang';
        showPaymentStatus('info', 'bi-info-circle-fill', 'Jendela pembayaran ditutup sebelum transaksi selesai.');
      }
    });
  });
</script>
<?= $this->endSection() ?>
