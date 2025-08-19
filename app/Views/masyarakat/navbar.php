<?php
  $id_user = session('id_user');

  $jumlahNotif = 0;
  $notifList = [];

  if ($id_user) {
      $db = \Config\Database::connect();

      $user = $db->table('user')->where('id_user', $id_user)->get()->getRowArray();
      $provinsi_id = $user['provinsi_id'] ?? null;
      $kabupaten_id = $user['kabupaten_id'] ?? null;

      $builder = $db->table('notifikasi');
      $builder->groupStart()
          ->where('id_user', $id_user)
          ->orGroupStart()
          ->where('id_user IS NULL')
          ->groupStart()
          ->where('provinsi_id', $provinsi_id)
          ->orWhere('kabupaten_id', $kabupaten_id)
          ->groupEnd()
          ->groupEnd()
          ->groupEnd();

      $jumlahNotif = $builder->countAllResults(false);

      $notifList = $builder->orderBy('dikirim_pada', 'DESC')
          ->limit(5)
          ->get()
          ->getResultArray();
  }
?>

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff;
    }

    .navbar {
      background-color: #d32f2f;
    }

    .navbar-brand, .nav-link, .dropdown-toggle {
      color: white !important;
    }

    .logo-navbar {
        height: 80px; 
        object-fit: contain;
    }

    .navbar-nav .nav-link {
        color: white !important;
        position: relative;
    }

    .navbar-nav .nav-link:hover {
        color: #ffdddd !important;
    }

    .navbar .badge {
        font-size: 0.65rem;
    }

  </style>
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #d32f2f;">
          <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('masyarakat') ?>">
              <img src="<?= base_url('assets2/img/ht.png') ?>" alt="Logo" class="logo-navbar me-2" style="height: 80px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
              <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown mx-2">
                  <a href="#" class="nav-link dropdown-toggle position-relative" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-bell fs-5"></i>
                    <?php if ($jumlahNotif > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                      <?= $jumlahNotif ?>
                    </span>
                    <?php endif ?>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 300px; max-height: 400px; overflow-y: auto;">
                    <?php if (empty($notifList)): ?>
                      <li><span class="dropdown-item-text text-muted">Tidak ada notifikasi baru.</span></li>
                    <?php else: ?>
                      <?php foreach ($notifList as $n): ?>
                        <li>
                          <a class="dropdown-item small" href="<?= base_url('laporan/detail/' . $n['id_laporan']) ?>">
                            <strong><?= esc($n['judul'] ?? 'Notifikasi') ?></strong><br>
                            <span><?= character_limiter(strip_tags($n['pesan']), 30) ?></span><br>
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($n['dikirim_pada'])) ?></small>
                          </a>
                        </li>
                      <?php endforeach ?>
                    <?php endif ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center" href="<?= base_url('masyarakat/notifikasi') ?>">Lihat semua</a></li>
                  </ul>
                </li>

                <li class="nav-item mx-2">
                  <a href="<?= base_url('masyarakat/riwayat') ?>" class="nav-link"><i class="bi bi-clock-history fs-5"></i></a>
                </li>
                <li class="nav-item mx-2">
                  <a href="<?= base_url('masyarakat/profil') ?>" class="nav-link"><i class="bi bi-person-circle fs-5"></i></a>
                </li>
                <li class="nav-item mx-2">
                  <a href="<?= base_url('logout') ?>" class="nav-link"><i class="bi bi-box-arrow-right fs-5"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
