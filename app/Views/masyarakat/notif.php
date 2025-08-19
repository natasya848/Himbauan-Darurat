<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Notifikasi Saya | Himbauan Darurat</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css'); ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap">

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff;
    }

    .section-title {
      color: #c1121f;
      font-weight: bold;
      margin-top: 3rem;
      margin-bottom: 1rem;
    }

    .footer {
      background-color: #d32f2f;
      color: white;
      padding: 1rem;
      text-align: center;
      margin-top: 3rem;
    }

    .logo-navbar {
      height: 80px;
      object-fit: contain;
    }

    .notifikasi-item {
      border-bottom: 1px solid #eee;
      padding: 1rem 0;
    }

    .notifikasi-item:last-child {
      border-bottom: none;
    }

    .notifikasi-title {
      font-weight: bold;
      color: #000;
      margin-bottom: 0.25rem;
    }

    .notifikasi-text {
      color: #555;
      margin-bottom: 0.25rem;
    }

    .notifikasi-time {
      font-size: 0.85rem;
      color: #999;
    }
  </style>
</head>
<body>

<?= view('masyarakat/navbar'); ?>

<!-- Header -->
<section class="hero">
  <div class="container">
    <h2 class="section-title"><i class="bi bi-bell-fill"></i> Notifikasi Saya</h2>

    <?php if (!empty($notifikasi)): ?>
      <div class="list-group">
        <?php foreach ($notifikasi as $n): ?>
          <a href="<?= base_url('laporan/detail/' . $n['id_laporan']) ?>" class="list-group-item list-group-item-action notifikasi-item">
            <div class="notifikasi-title"><?= esc($n['judul'] ?? 'Notifikasi') ?></div>
            <div class="notifikasi-text"><?= character_limiter(strip_tags($n['pesan']), 80) ?></div>
            <div class="notifikasi-time"><?= date('d/m/Y H:i', strtotime($n['dikirim_pada'])) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-info mt-3">Belum ada notifikasi.</div>
    <?php endif; ?>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  &copy; <?= date('Y') ?> Himbauan Darurat. Indonesia Tangguh, Indonesia Tumbuh.
</footer>

</body>
</html>
