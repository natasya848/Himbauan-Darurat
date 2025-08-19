<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <title>Himbauan Darurat | Instansi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #fff;
    }

    header {
      background-color: #d32f2f;
      color: white;
      padding: 2rem 0;
    }

    .hero {
      padding: 4rem 2rem;
      background: linear-gradient(to bottom, #f44336, #fff);
      color: #fff;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .btn-primary {
      background-color: #d32f2f;
      border: none;
    }

    .btn-primary:hover {
      background-color: #b71c1c;
    }

    .feature-box {
      text-align: center;
      padding: 2rem 1rem;
    }

    .footer {
      background-color: #d32f2f;
      color: white;
      padding: 1rem;
      text-align: center;
      margin-top: 2rem;
    }

    .auth-logo img {
        max-width: 420px;
        max-height: 400px;
        display: block;
        margin: 0 auto 20px;
        object-fit: contain;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="text-center">
    <div class="container">
        <h6 class="auth-logo">
            <img src="<?= base_url('assets2/img/hbpi.png') ?>" alt="PetShop Logo">
        </h6>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1>Selamat Datang</h1>
      <p class="lead">Layanan koordinasi darurat untuk instansi publik seperti Damkar, Polisi, dan Rumah Sakit.</p>
      <a href="<?= base_url('login') ?>" class="btn btn-light btn-lg mt-3">Masuk</a>
    </div>
  </section>

  <!-- Fitur Utama -->
  <section class="container mt-5">
    <div class="row">
      <div class="col-md-4 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/ffffff/fire-station.png" alt="Damkar" class="bg-danger rounded-circle p-3">
        <h5 class="mt-3">Pemadam Kebakaran</h5>
        <p>Respon cepat atas laporan kebakaran di wilayah Anda.</p>
      </div>
      <div class="col-md-4 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/ffffff/police-badge.png" alt="Polisi" class="bg-danger rounded-circle p-3">
        <h5 class="mt-3">Kepolisian</h5>
        <p>Koordinasi kejadian kriminal, kecelakaan, dan keramaian publik.</p>
      </div>
      <div class="col-md-4 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/ffffff/hospital.png" alt="RS" class="bg-danger rounded-circle p-3">
        <h5 class="mt-3">Rumah Sakit</h5>
        <p>Tanggap darurat medis dan evakuasi korban.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      &copy; <?= date('Y') ?> Sistem Himbauan Darurat. Semua Hak Dilindungi.
    </div>
  </footer>

</body>
</html>
