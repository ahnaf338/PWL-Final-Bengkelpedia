<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Tambah Teknisi Baru</h1>
    <p class="bp-page-subtitle">Daftarkan akun teknisi untuk mengakses jadwal tugas harian bengkel.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li><a href="<?= base_url('admin/teknisi') ?>">Data Teknisi</a></li>
      <li class="active">Tambah</li>
    </ul>
  </div>
  <a href="<?= base_url('admin/teknisi') ?>" class="btn btn-light-outline px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="bp-card">
      <div class="bp-card-header">
        <h5 class="bp-card-title">
          <i class="bi bi-person-plus-fill text-primary"></i>
          <span>Informasi Akun &amp; Spesialisasi</span>
        </h5>
      </div>
      <div class="bp-card-body">
        <form action="<?= base_url('admin/teknisi/simpan') ?>" method="post">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="tekNama" class="form-label">Nama Lengkap</label>
              <input type="text" id="tekNama" name="nama_lengkap" class="form-control" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="col-md-6">
              <label for="tekTelp" class="form-label">Nomor WhatsApp / Telepon</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>
                <input type="tel" id="tekTelp" name="no_telp" class="form-control" placeholder="081234567890" required>
              </div>
            </div>

            <div class="col-md-6">
              <label for="tekUsername" class="form-label">Username (Untuk Login)</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-at"></i></span>
                <input type="text" id="tekUsername" name="username" class="form-control" placeholder="budi.teknisi" required>
              </div>
            </div>

            <div class="col-md-6">
              <label for="tekPassword" class="form-label">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="tekPassword" name="password" class="form-control border-end-0" placeholder="Minimal 6 karakter" required>
                <button type="button" class="input-group-text bp-password-toggle" data-toggle-password="tekPassword" aria-label="Tampilkan password">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-12">
              <label for="tekSpesialisasi" class="form-label">Spesialisasi</label>
              <select id="tekSpesialisasi" name="spesialisasi" class="form-select" required>
                <option value="">-- Pilih Spesialisasi --</option>
                <option value="Mesin">Mesin</option>
                <option value="Kelistrikan">Kelistrikan</option>
                <option value="Ban &amp; Velg">Ban &amp; Velg</option>
                <option value="AC &amp; Pendingin">AC &amp; Pendingin</option>
                <option value="Umum">Umum</option>
              </select>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="<?= base_url('admin/teknisi') ?>" class="btn btn-light-outline px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
              <i class="bi bi-check2-circle me-1"></i> Simpan Data Teknisi
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
