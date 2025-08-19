<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Saya | Himbauan Darurat</title>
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

    .badge-status {
      padding: 0.4em 0.6em;
      font-size: 0.75rem;
    }

    .table td, .table th {
      vertical-align: middle;
    }
  </style>
</head>
<body>

<?= view('masyarakat/navbar'); ?>

<!-- Header -->
<section class="hero">
  <div class="container">
  </div>
</section>

<!-- Tabel Laporan -->
<div class="container mb-5">
  <h3 class="section-title">Riwayat Laporan</h3>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="text-center table-danger">
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Status</th>
          <th>Waktu Lapor</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($laporan)) : ?>
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada laporan yang dikirim.</td>
          </tr>
        <?php else : ?>
          <?php $no = 1; foreach ($laporan as $l) : ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>
              <td><?= esc($l['judul']) ?></td>
              <td><?= esc($l['kategori'] === 'Lainnya' ? $l['kategori_lainnya'] : $l['kategori']) ?></td>
              <td class="text-center">
                <span class="badge badge-status 
                  <?= match($l['status']) {
                    'Menunggu' => 'bg-warning text-dark',
                    'Ditolak' => 'bg-danger',
                    'Diproses' => 'bg-info text-white',
                    'Selesai' => 'bg-success',
                    default => 'bg-secondary'
                  } ?>">
                  <?= esc($l['status']) ?>
                </span>
              </td>
              <td><?= date('d M Y H:i', strtotime($l['waktu_lapor'])) ?></td>
              <td class="text-center">
                <a href="<?= base_url('masyarakat/detail/' . $l['id_laporan']) ?>" class="btn btn-sm btn-primary">
                  <i class="bi bi-eye"></i> Detail
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Footer -->
<footer class="footer">
  &copy; <?= date('Y') ?> Himbauan Darurat. Indonesia Tangguh, Indonesia Tumbuh.
</footer>

</body>
</html>
