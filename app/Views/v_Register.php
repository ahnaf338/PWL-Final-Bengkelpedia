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
            Buat Akun &amp; Nikmati Servis Tanpa Antre
          </h2>
          <p class="mb-4" style="color: rgba(255,255,255,0.78); font-size: 0.92rem;">
            Daftar hanya dalam beberapa detik untuk mulai memesan jadwal perawatan kendaraan favorit Anda.
          </p>

          <div class="mt-4">
            <div class="bp-auth-feature">
              <span class="bp-auth-feature-icon"><i class="bi bi-lightning-charge"></i></span>
              <div>
                <div class="fw-bold small">Registrasi Instan</div>
                <div class="small" style="color: rgba(255,255,255,0.72);">Langsung bisa memesan setelah akun aktif.</div>
              </div>
            </div>
            <div class="bp-auth-feature mb-0">
              <span class="bp-auth-feature-icon"><i class="bi bi-clock-history"></i></span>
              <div>
                <div class="fw-bold small">Riwayat Servis Lengkap</div>
                <div class="small" style="color: rgba(255,255,255,0.72);">Pantau jadwal, teknisi, dan status pembayaran.</div>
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
          <h3 class="fw-bold text-dark mb-1">Buat Akun Baru</h3>
          <p class="text-muted mb-0">Lengkapi data diri Anda untuk mendaftar sebagai pelanggan.</p>
        </div>

        <form action="<?= base_url('register/process') ?>" method="post">
          <div class="row g-3">
            <div class="col-12">
              <label for="regNama" class="form-label">Nama Lengkap</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                <input type="text" id="regNama" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
              </div>
            </div>

            <div class="col-md-6">
              <label for="regTelp" class="form-label">No. WhatsApp / Telepon</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                <input type="tel" id="regTelp" name="no_telp" class="form-control" placeholder="081234567890" required>
              </div>
            </div>

            <div class="col-md-6">
              <label for="regUsername" class="form-label">Username</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-at"></i></span>
                <input type="text" id="regUsername" name="username" class="form-control" placeholder="Pilih username unik" required>
              </div>
            </div>

            <div class="col-12">
              <label for="regPassword" class="form-label">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="regPassword" name="password" class="form-control border-end-0" placeholder="Buat password yang kuat" required>
                <button
                  type="button"
                  class="input-group-text bp-password-toggle"
                  data-toggle-password="regPassword"
                  aria-label="Tampilkan password"
                >
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-12 mt-4">
              <button type="submit" class="btn btn-primary w-100 py-2 fs-6">
                <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang
              </button>
            </div>
          </div>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
          <span class="text-muted small">Sudah punya akun?</span>
          <a href="<?= base_url('login') ?>" class="fw-bold small ms-1">Login di sini</a>
        </div>
      </div>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
