<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda | Himbauan Darurat</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css'); ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff;
    }

    .hero {
      background: linear-gradient(to bottom right, #e53935, #fff);
      color: white;
      padding: 3rem 2rem;
      text-align: center;
    }

    .section-title {
      color: #c1121f;
      font-weight: bold;
      margin-top: 3rem;
    }

    .card-himbauan {
      border-left: 6px solid #c1121f;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 1rem;
    }

    .footer {
      background-color: #d32f2f;
      color: white;
      padding: 1rem;
      text-align: center;
      margin-top: 3rem;
    }

    .no-himbauan {
      font-style: italic;
      color: gray;
    }

    .logo-navbar {
        height: 80px; 
        object-fit: contain;
    }
  </style>
</head>
<body>
<?= view('masyarakat/navbar'); ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1>Halo, <?= session('nama') ?>!</h1>
      <p class="lead">Berikut himbauan penting untuk wilayah <?= $nama_kabupaten ?>, <?= $nama_provinsi ?>.</p>
    </div>
  </section>

    <div class="container">
        <h3 class="section-title">Himbauan di Sekitar Anda</h3>

        <?php if (empty($himbauan)): ?>
            <p>Tidak ada himbauan saat ini.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($himbauan as $item): ?>
                    <?php 
                        $fotoArray = json_decode($item['foto_bukti'], true);
                        $fotoPertama = !empty($fotoArray) && is_array($fotoArray) ? $fotoArray[0] : 'no-image.png';
                        $gambarUrl = base_url('uploads/foto_bukti/' . $fotoPertama);
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="<?= $gambarUrl ?>" class="card-img-top" alt="Foto Himbauan" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= esc($item['judul']) ?></h5>
                                <p class="card-text">
                                    <?= esc($item['kategori'] === 'Lainnya' ? $item['kategori_lainnya'] : $item['kategori']) ?><br>
                                    <?= esc($item['deskripsi']) ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Status: <?= esc($item['status_tindak']) ?> | 
                                Tanggal: <?= date('d-m-Y H:i', strtotime($item['waktu_tindak'])) ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>

    <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="section-title mb-4">Laporkan Kejadian Darurat</h3>
            <p class="mb-4">Jika Anda menyaksikan kejadian darurat seperti kebakaran, kecelakaan, atau tindakan kriminal, segera laporkan agar dapat segera ditangani!</p>
            <a href="<?= base_url('laporan/darurat') ?>" class="btn btn-danger btn-lg">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Laporkan Sekarang
            </a>
        </div>
    </section>

    <footer class="footer">
      &copy; <?= date('Y') ?> Himbauan Darurat. Indonesia Tangguh, Indonesia Tumbuh.
    </footer>

</body>
</html>
