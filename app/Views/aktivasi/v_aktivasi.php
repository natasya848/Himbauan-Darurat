<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>" />
  <title>Aktivasi Akun - Himbauan Darurat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css'); ?>" />
  <style>
    body {
      background: linear-gradient(to right, rgba(134, 0, 0, 0.85), rgba(230, 57, 70, 0.85)),
        url('<?= base_url("uploads/bg/bg.png") ?>') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Nunito', sans-serif;
    }

    #auth {
      max-width: 450px;
      width: 100%;
      background: rgba(255, 255, 255, 0.96);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(179, 0, 0, 0.3);
    }

    .auth-logo img {
      max-width: 180px;
      display: block;
      margin: 0 auto 20px;
    }

    .form-control {
      border-radius: 30px;
      border: 1px solid #e63946;
      padding-left: 40px;
    }

    .form-control:focus {
      border-color: #b30000;
      box-shadow: 0 0 5px rgba(179, 0, 0, 0.4);
    }

    .form-group {
      position: relative;
    }

    .form-group .bi {
      position: absolute;
      top: 10px;
      left: 15px;
      font-size: 18px;
      color: #c1121f;
    }

    .btn-success {
      border-radius: 30px;
      background-color: #c1121f;
      border: none;
      transition: 0.3s ease-in-out;
    }

    .btn-success:hover {
      background-color: #9b0c18;
    }

    .text-gray-600 a {
      color: #c1121f;
      font-weight: 600;
      text-decoration: underline;
    }

    .alert-danger {
      border-radius: 10px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div id="auth">
    <h5 class="auth-logo">
      <img src="<?= base_url('assets2/img/hb.png') ?>" alt="Logo">
    </h5>

    <?php if(session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('aktivasi/cek') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="form-group mb-3">
            <i class="bi bi-shield-lock"></i>
            <input type="text" name="kode" class="form-control" placeholder="Masukkan Kode Aktivasi" required>
        </div>
        <button type="submit" class="btn btn-success w-100 mt-2">Aktifkan Akun</button>
        </form>

    <form action="<?= base_url('aktivasi/kirimulang') ?>" method="POST" class="mt-3">
        <?= csrf_field(); ?>
            <button type="submit" class="btn btn-secondary w-100" id="btnKirimUlang" disabled>Kirim Ulang Kode</button>
            <div class="text-center mt-1">
                <small id="timerInfo" class="text-muted"></small>
            </div>
    </form>

    <div class="text-center mt-4 text-lg fs-6">
      <p class='text-gray-600'>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
  </div>
</body>
</html>

<script>
  const btn = document.getElementById('btnKirimUlang');
  const timerInfo = document.getElementById('timerInfo');

  let sisa = 60;
  btn.disabled = true;

  const interval = setInterval(() => {
    sisa--;
    timerInfo.textContent = `Tunggu ${sisa} detik untuk kirim ulang kode`;
    if (sisa <= 0) {
      clearInterval(interval);
      btn.disabled = false;
      timerInfo.textContent = '';
    }
  }, 1000);
</script>
