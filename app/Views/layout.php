<?php
$hlm = 'Dashboard';
if (uri_string() !== '') {
    $segments = explode('/', uri_string());
    $hlm = ucwords(str_replace(['-', '_'], ' ', end($segments)));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Bengkelpedia &mdash; <?= esc($hlm) ?></title>
  <meta content="Sistem booking dan manajemen layanan bengkel modern" name="description">

  <!-- Favicons -->
  <link href="<?= base_url('NiceAdmin/assets/img/favicon.png') ?>" rel="icon">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Bengkelpedia Custom Design System -->
  <link href="<?= base_url('assets/css/bengkelpedia.css') ?>" rel="stylesheet">
</head>

<body>

  <?= $this->include('Components/header') ?>
  <?= $this->include('Components/sidebar') ?>
  <div id="bpSidebarBackdrop" class="bp-sidebar-backdrop"></div>

  <main id="main" class="bp-main">
    <div class="container-fluid px-0">
      <?= $this->renderSection('content') ?>
    </div>
  </main>

  <?= $this->include('Components/footer') ?>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bengkelpedia UI Helpers -->
  <script src="<?= base_url('assets/js/bengkelpedia.js') ?>"></script>
  <?= $this->renderSection('scripts') ?>

</body>

</html>
