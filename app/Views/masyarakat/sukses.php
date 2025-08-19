<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Terkirim</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff8f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
      text-align: center;
    }

    .checkmark-circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      display: block;
      stroke-width: 2;
      stroke: #28a745;
      stroke-miterlimit: 10;
      box-shadow: inset 0px 0px 0px #28a745;
      animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
      position: relative;
      margin: 0 auto 20px auto;
    }

    .checkmark {
      width: 100px;
      height: 100px;
      stroke: white;
      stroke-width: 6;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-dasharray: 48;
      stroke-dashoffset: 48;
      animation: stroke 0.4s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }

    @keyframes stroke {
      100% {
        stroke-dashoffset: 0;
      }
    }

    @keyframes scale {
      0%, 100% {
        transform: none;
      }
      50% {
        transform: scale3d(1.1, 1.1, 1);
      }
    }

    @keyframes fill {
      100% {
        box-shadow: inset 0px 0px 0px 50px #28a745;
      }
    }

    h1 {
      color: #28a745;
      font-size: 24px;
      font-weight: bold;
    }

    p {
      color: #555;
      font-size: 16px;
    }

    .btn-home {
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <div class="checkmark-circle">
    <svg class="checkmark" viewBox="0 0 52 52">
      <path d="M14 27l7 7 16-16" fill="none"/>
    </svg>
  </div>

  <h1>Laporan Terkirim!</h1>
  <p>Terima kasih atas laporan Anda.<br>Petugas kami akan segera memproses laporan tersebut.</p>

  <a href="<?= base_url('masyarakat') ?>" class="btn btn-success btn-home">Kembali ke Beranda</a>

</body>
</html>
