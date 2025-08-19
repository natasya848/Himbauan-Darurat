<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <title>Register - Himbauan Darurat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css'); ?>">
  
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
    }

    .form-control:focus {
      border-color: #b30000;
      box-shadow: 0 0 5px rgba(179, 0, 0, 0.4);
    }

    .btn-primary {
      border-radius: 30px;
      background-color: #c1121f;
      border: none;
      transition: 0.3s ease-in-out;
    }

    .btn-primary:hover {
      background-color: #9b0c18;
    }

    .text-gray-600 a {
      color: #c1121f;
      font-weight: 600;
      text-decoration: underline;
    }

    .step {
      display: none;
    }

    .step.active {
      display: block;
    }

    .warning-box {
      background: #fff3cd;
      color: #856404;
      padding: 8px;
      border: 1px solid #ffeeba;
      border-radius: 5px;
      margin-top: 5px;
      font-size: 14px;
    }

    .btn input[type="radio"]:checked + i {
  color: white;
}

.btn input[type="radio"]:checked ~ * {
  color: white;
  font-weight: bold;
}

/* GANTI BACKGROUND BUTTON UTAMA */
.btn input[type="radio"]:checked ~ i.bi-envelope,
.btn input[type="radio"]:checked ~ span {
  color: white;
}

.btn input[type="radio"]:checked ~ i.bi-envelope {
  background-color: transparent;
}

.btn input[type="radio"]:checked ~ i.bi-whatsapp {
  background-color: transparent;
}

.btn input[type="radio"]:checked ~ i {
  transform: scale(1.2);
}

/* Tambahkan ini untuk ubah warna background seluruh label saat dipilih */
.btn input[type="radio"]:checked ~ i.bi-envelope,
.btn input[type="radio"]:checked ~ span {
  color: black;
}

.btn input[type="radio"]:checked ~ i.bi-whatsapp,
.btn input[type="radio"]:checked ~ span {
  color: black;
}

.btn input[type="radio"]:checked ~ i.bi-envelope {
  color: black;
}

.btn[value="email"]:checked ~ i,
.btn[value="email"]:checked ~ span {
  color: black;
}

.btn[value="email"]:checked {
  background-color: #0d6efd;
}

.btn[value="wa"]:checked {
  background-color: #198754;
}

/* INI PENTING */
.btn input[type="radio"]:checked ~ * {
  color: black !important;
}

.btn input[type="radio"]:checked ~ i {
  transform: scale(1.2);
}

/* Yang utama ini: */
.btn input[type="radio"]:checked ~ * {
  color: black !important;
}

.btn input[type="radio"]:checked ~ i.bi-envelope,
.btn input[type="radio"]:checked ~ i.bi-whatsapp {
  background-color: transparent !important;
}

.btn input[type="radio"]:checked ~ i {
  transform: scale(1.2);
}

/* Tambahan: beri background ke label saat radio dipilih */
.btn input[type="radio"]:checked ~ * {
  background-color: transparent;
}

.btn input[type="radio"]:checked ~ span {
  color: white;
}

.btn input[type="radio"]:checked:checked ~ * {
  font-weight: bold;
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
        <ul>
          <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('register/aksi_register') ?>" method="POST">
      <?= csrf_field(); ?>

      <!-- STEP 1 -->
      <div id="step-1" class="step active">
        <div class="form-group position-relative has-icon-left mb-3">
          <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
          <div class="form-control-icon">
            <i class="bi bi-envelope"></i>
          </div>
        </div>
        <div class="form-group position-relative has-icon-left mb-3">
          <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
          <div class="form-control-icon">
            <i class="bi bi-shield-lock"></i>
          </div>
        </div>

        <div id="password-warning" class="warning-box" style="display:none;">
          <i class='bi bi-exclamation-triangle-fill'></i> Password harus mengandung minimal satu angka.
        </div>

        <button type="button" class="btn btn-primary btn-block btn-lg mt-4" onclick="validateAndNext()">Lanjut</button>
      </div>

      <!-- STEP 2 -->
      <div id="step-2" class="step">
        <div class="form-group position-relative has-icon-left mb-3">
          <input type="text" name="nama" class="form-control form-control-lg" placeholder="Nama Lengkap" required>
          <div class="form-control-icon">
            <i class="bi bi-person"></i>
          </div>
        </div>

        <div class="form-group position-relative has-icon-left mb-3">
          <input type="text" name="no_hp" class="form-control form-control-lg" placeholder="8xxxxxxxx" required>
          <div class="form-control-icon">
            <i class="bi bi-phone"></i>
          </div>
        </div>

       <div class="form-group mb-3">
            <select id="provinsi" name="provinsi_id" class="form-control form-control-lg" required>
                <option value="">Pilih Provinsi</option>
                <?php foreach($provinsi as $prov): ?>
                    <option value="<?= $prov['provinsi_id'] ?>"><?= $prov['provinsi'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group mb-3">
            <select id="kabupaten" name="kabupaten_id" class="form-control form-control-lg" required>
                <option value="">Pilih Kabupaten/Kota</option>
            </select>
        </div>

        <button type="button" class="btn btn-primary btn-block btn-lg mt-4" onclick="validateAndNext()">Lanjut</button>
      </div>

      <div id="step-3" class="step">
        <div class="form-group mb-4 text-center">
          <label class="mb-3 d-block">Pilih Metode Aktivasi</label>

          <div class="d-flex justify-content-center gap-3 flex-wrap">
            <label class="btn btn-outline-primary d-flex align-items-center gap-2 px-4 py-2 rounded-3">
              <input type="radio" name="aktivasi_via" value="email" class="d-none" required>
              <i class="bi bi-envelope fs-5"></i>
              <span class="fw-semibold">Email</span>
            </label>

            <label class="btn btn-outline-success d-flex align-items-center gap-2 px-4 py-2 rounded-3">
              <input type="radio" name="aktivasi_via" value="wa" class="d-none" required>
              <i class="bi bi-whatsapp fs-5"></i>
              <span class="fw-semibold">WhatsApp</span>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-danger btn-block btn-lg rounded-pill px-5">Daftar</button>
      </div>


    </form>

    <div class="text-center mt-4 text-lg fs-6">
      <p class='text-gray-600'>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
    let currentStep = 1;

    function nextStep(step) {
      document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
      document.getElementById('step-' + step).classList.add('active');
    }

    function validateAndNext() {
      if (currentStep === 1) {
        var password = document.querySelector('input[name="password"]').value;
        var warning = document.getElementById('password-warning');
        var pattern = /\d/;

        if (!pattern.test(password)) {
          warning.style.display = "block";
          return;
        } else {
          warning.style.display = "none";
        }
      }

      currentStep++;
      nextStep(currentStep);
    }

    $(document).ready(function(){
        $('#provinsi').on('change', function(){
            var provinsi_id = $(this).val();

            if(provinsi_id){
                $.ajax({
                    url: '<?= base_url('register/getKabupaten') ?>',
                    type: 'POST',
                    data: {provinsi_id: provinsi_id},
                    dataType: 'json',
                    success: function(response){
                        $('#kabupaten').empty().append('<option value="">Pilih Kabupaten/Kota</option>');
                        $.each(response, function(i, data){
                            $('#kabupaten').append('<option value="'+data.kabupaten_id+'">'+data.kabupaten+'</option>');
                        });
                    },
                    error: function(){
                        alert('Gagal mengambil data kabupaten');
                    }
                });
            } else {
                $('#kabupaten').empty().append('<option value="">Pilih Kabupaten/Kota</option>');
            }
        });
    });
</script>   
</body>
</html>
