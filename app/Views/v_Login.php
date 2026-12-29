<?= $this->extend('layout_clear') ?>

<?= $this->section('content') ?>
<section class="bp-auth-page">
  <div class="bp-auth-shell">
    <div class="row g-0">

      <!-- Left Brand Panel -->
      <div class="col-lg-5 bp-auth-aside d-none d-lg-flex">
        <div>
          <a href="<?= base_url('/') ?>" class="d-inline-flex align-items-center gap-2 text-white mb-5">
            <span class="bp-brand-icon" style="background: rgba(255,255,255,0.16); box-shadow: none;">
              <i class="bi bi-wrench-adjustable-circle-fill fs-5"></i>
            </span>
            <span class="fs-4 fw-bold tracking-tight">Bengkel<span style="color: #fbbf24;">pedia</span></span>
          </a>

          <h2 class="fw-bold mb-3" style="font-size: 1.75rem; line-height: 1.25;">
            Servis Kendaraan Jadi Lebih Mudah &amp; Terjadwal
          </h2>
          <p class="mb-4" style="color: rgba(255,255,255,0.78); font-size: 0.92rem;">
            Platform manajemen &amp; booking bengkel modern untuk pelanggan, teknisi, dan admin dalam satu tempat.
          </p>

          <div class="mt-4">
            <div class="bp-auth-feature">
              <span class="bp-auth-feature-icon"><i class="bi bi-calendar2-check"></i></span>
              <div>
                <div class="fw-bold small">Booking Online Cepat</div>
                <div class="small" style="color: rgba(255,255,255,0.72);">Pilih layanan, tanggal, dan jam tanpa antre.</div>
              </div>
            </div>
            <div class="bp-auth-feature">
              <span class="bp-auth-feature-icon"><i class="bi bi-person-gear"></i></span>
              <div>
                <div class="fw-bold small">Teknisi Berpengalaman</div>
                <div class="small" style="color: rgba(255,255,255,0.72);">Progres pengerjaan terpantau secara real-time.</div>
              </div>
            </div>
            <div class="bp-auth-feature mb-0">
              <span class="bp-auth-feature-icon"><i class="bi bi-shield-check"></i></span>
              <div>
                <div class="fw-bold small">Pembayaran Aman</div>
                <div class="small" style="color: rgba(255,255,255,0.72);">Transaksi praktis terintegrasi Midtrans.</div>
              </div>
            </div>
          </div>
        </div>

        <div class="small pt-4 mt-4" style="color: rgba(255,255,255,0.55); border-top: 1px solid rgba(255,255,255,0.12);">
          &copy; <?= date('Y') ?> Bengkelpedia. All rights reserved.
        </div>
      </div>

      <!-- Right Form Panel -->
      <div class="col-lg-7 bp-auth-form-panel d-flex flex-column justify-content-center">
        <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
          <span class="bp-brand-icon">
            <i class="bi bi-wrench-adjustable-circle-fill fs-5"></i>
          </span>
          <span class="fs-4 fw-bold text-dark">Bengkel<span class="text-primary">pedia</span></span>
        </div>

        <div class="mb-4">
          <h3 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h3>
          <p class="text-muted mb-0">Masuk menggunakan username dan password akun Anda.</p>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
          <div class="alert alert-success bp-alert alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
            <div class="flex-grow-1"><?= esc(session()->getFlashdata('success')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        <?php endif; ?>

        <?php $errorMsg = session()->getFlashdata('failed') ?? session()->getFlashdata('error'); ?>
        <?php if ($errorMsg) : ?>
          <div class="alert alert-danger bp-alert alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
            <div class="flex-grow-1"><?= esc($errorMsg) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        <?php endif; ?>

        <?= form_open('login', ['class' => 'needs-validation']) ?>

          <div class="mb-3">
            <label for="yourUsername" class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input
                type="text"
                name="username"
                id="yourUsername"
                class="form-control"
                placeholder="Masukkan username"
                required
                autofocus
              >
            </div>
          </div>

          <div class="mb-4">
            <label for="yourPassword" class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input
                type="password"
                name="password"
                id="yourPassword"
                class="form-control border-end-0"
                placeholder="Masukkan password"
                required
              >
              <button
                type="button"
                class="input-group-text bp-password-toggle"
                data-toggle-password="yourPassword"
                aria-label="Tampilkan password"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <button class="btn btn-primary w-100 py-2 fs-6" type="submit">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun
          </button>

        <?= form_close() ?>

        <div class="text-center mt-4 pt-3 border-top">
          <span class="text-muted small">Belum punya akun pelanggan?</span>
          <a href="<?= base_url('register') ?>" class="fw-bold small ms-1">Daftar Sekarang</a>
        </div>
      </div>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
