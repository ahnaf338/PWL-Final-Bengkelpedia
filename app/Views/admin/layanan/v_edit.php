<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="bp-page-header">
  <div>
    <h1 class="bp-page-title">Edit Layanan</h1>
    <p class="bp-page-subtitle">Perbarui informasi, tarif, durasi, atau foto layanan.</p>
    <ul class="bp-breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
      <li><a href="<?= base_url('admin/layanan') ?>">Kelola Layanan</a></li>
      <li class="active">Edit</li>
    </ul>
  </div>
  <a href="<?= base_url('admin/layanan') ?>" class="btn btn-light-outline px-3 py-2">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<form action="<?= base_url('admin/layanan/update/' . $layanan['id']) ?>" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="foto_lama" value="<?= esc($layanan['foto']) ?>">

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="bp-card">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <i class="bi bi-pencil-square text-primary"></i>
            <span>Detail Layanan</span>
          </h5>
        </div>
        <div class="bp-card-body">
          <div class="mb-3">
            <label for="editNama" class="form-label">Nama Layanan</label>
            <input type="text" id="editNama" name="nama_layanan" class="form-control" value="<?= esc($layanan['nama_layanan']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="editDeskripsi" class="form-label">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
            <textarea id="editDeskripsi" name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan singkat cakupan pengerjaan layanan ini..."><?= esc($layanan['deskripsi'] ?? '') ?></textarea>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="editHarga" class="form-label">Harga</label>
              <div class="input-group">
                <span class="input-group-text fw-semibold">Rp</span>
                <input type="number" id="editHarga" name="harga" class="form-control tabular-nums" value="<?= esc($layanan['harga']) ?>" min="0" required>
              </div>
            </div>

            <div class="col-md-6">
              <label for="editDurasi" class="form-label">Estimasi Durasi</label>
              <div class="input-group">
                <input type="number" id="editDurasi" name="durasi" class="form-control tabular-nums" value="<?= esc($layanan['durasi']) ?>" min="1" required>
                <span class="input-group-text">Menit</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="bp-card h-100">
        <div class="bp-card-header">
          <h5 class="bp-card-title">
            <i class="bi bi-image text-primary"></i>
            <span>Foto Layanan</span>
          </h5>
        </div>
        <div class="bp-card-body d-flex flex-column justify-content-between gap-3">
          <div class="bp-upload-zone">
            <?php if (!empty($layanan['foto'])) : ?>
              <img id="previewFotoEdit" src="<?= base_url('assets/img/layanan/' . $layanan['foto']) ?>" alt="<?= esc($layanan['nama_layanan']) ?>" class="bp-upload-preview mb-2">
            <?php else : ?>
              <img id="previewFotoEdit" src="" alt="Preview" class="bp-upload-preview d-none mb-2">
            <?php endif; ?>
            <div class="text-muted" style="font-size: 0.76rem;">Biarkan kosong jika tidak ingin mengganti foto.</div>
            <input
              type="file"
              name="foto"
              class="form-control form-control-sm mt-2"
              accept="image/jpeg,image/png,image/jpg"
              data-preview-target="#previewFotoEdit"
            >
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2">
              <i class="bi bi-check2-circle me-1"></i> Update Layanan
            </button>
            <a href="<?= base_url('admin/layanan') ?>" class="btn btn-light-outline">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
