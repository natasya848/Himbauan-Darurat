<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Solusi - Retail</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #333;
        }

.section-solusi-retail {
  width: 100%;
  min-height: 550px;
  background: linear-gradient(to right, rgba(0,0,0,0.7) 50%, rgba(255,255,255,0)),
              url("<?= base_url('img/pagesolusi.jpeg') ?>") no-repeat center top;
  background-size: 100% auto;
  background-attachment: fixed;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  color: #333;
  position: relative;
  padding: 60px 20px;
}
.section-solusi-retail .solusi-container {
  display: flex;
  align-items: center;
  padding: 80px;
  flex-wrap: wrap;
  max-width: 1300px;
  margin: auto;
  position: relative;
  z-index: 2;
}

.section-solusi-retail .left-content {
  max-width: 50%;
}

.section-solusi-retail .tag {
  display: inline-block;
  background-color: #003366;
  color: white;
  font-weight: 600;
  border-radius: 20px;
  padding: 6px 18px;
  margin-bottom: 20px;
}

.section-solusi-retail h1 {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 20px;
  color: #f0f0f0;
}

.section-solusi-retail p {
  font-size: 16px;
  color: #f0f0f0;
  margin-bottom: 30px;
}

.section-solusi-retail .button-group {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.section-solusi-retail .btn {
  text-decoration: none;
  font-weight: 600;
  padding: 12px 28px;
  border-radius: 10px;
  font-size: 16px;
  transition: 0.3s;
}

.section-solusi-retail .primary {
  background-color: #003366;
  color: white;
  border: none;
}

.section-solusi-retail .primary:hover {
  background-color: #002244;
}

.section-solusi-retail .outline {
  background: white;
  color: #003366;
  border: 1.5px solid #003366;
}

.section-solusi-retail .outline:hover {
  background-color: #003366;
  color: white;
}

@media (max-width: 768px) {
.section-solusi-retail {
    background-attachment: scroll;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
  }

  .section-solusi-retail .solusi-container {
    flex-direction: column;
    text-align: center;
    padding: 40px 20px;
  }
  .section-solusi-retail .left-content {
    max-width: 100%;
  }

  .section-solusi-retail h1 {
    font-size: 30px;
  }

  .section-solusi-retail .button-group {
    flex-direction: column;
    align-items: center;
  }

  .section-solusi-retail .btn {
    width: 100%;
    max-width: 300px;
  }
}


        /* 2. SECTION-FITUR */
        .section-fitur {padding: 60px 20px; max-width: 1140px; margin: 0 auto;}
        .section-fitur h2 {font-size: 32px; font-weight: 700; margin-bottom: 50px; text-align: center;}
        .fitur-grid {display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; padding: 0 60px;}
        .fitur-item {text-align: left;}
        .fitur-icon {width: 70px; height: 70px; background: #015a9e; border-radius: 50%; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0;}
        .fitur-icon img {width: 35px; height: 35px;}
        .fitur-item h3 {font-size: 18px; font-weight: 600; margin-bottom: 10px;}
        .fitur-item p {font-size: 15px; line-height: 1.6;color: #555;}
        @media (max-width: 992px) {
            .fitur-grid {grid-template-columns: repeat(2, 1fr);}}
        @media (max-width: 600px) {
            .fitur-grid {grid-template-columns: 1fr;}}

.section-retail {
  background: #fff;
  padding: 60px 20px;
  font-family: 'Poppins', sans-serif;
  color: #333;
}

.section-retail .retail-container {
  max-width: 1200px;
  margin: auto;
  display: flex;
  flex-direction: column;
  /* gap: 80px; */
}

.section-retail .retail-row {
  display: flex;
  gap: 40px;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
}

.section-retail .retail-row.reverse {
  flex-direction: row-reverse;
}

.section-retail .retail-left,
.section-retail .retail-right {
  flex: 1 1 45%;
  min-width: 300px;
}

.section-retail .retail-header {
  text-align: left;
  margin-bottom: 40px;
}

.section-retail .retail-header h2 {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 10px; /* Jarak kecil ke paragraf */
}

.section-retail .retail-header p {
  font-size: 16px;
  color: #555;
  margin: 0 ;
  max-width: 700px;
}


.section-retail .retail-features h3 {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 4px;
}

.section-retail .retail-features p {
  font-size: 14px;
  color: #555;
  margin-bottom: 25px;
}

.section-retail .retail-features hr {
  border: none;
  border-top: 1px solid #ddd;
  margin: 16px 0;
}

.section-retail .retail-right img {
  width: 100%;
  height: auto;
  border-radius: 12px;
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
}

@media (max-width: 768px) {
  .section-retail .retail-row {
    flex-direction: column;
    text-align: center;
  }

  .section-retail .retail-row.reverse {
    flex-direction: column;
  }

  .section-retail .retail-left,
  .section-retail .retail-right {
    flex: 1 1 100%;
  }

  .section-retail .retail-right {
    order: -1; /* Gambar ditampilkan di atas teks */
  }

  .section-retail .retail-left h2 {
    font-size: 24px;
  }
}


        /* 2. SECTION-TESTIMONI */
        .section-testimoni {max-width: 1140px; margin: 0 auto; padding: 60px 0px; }
        .section-testimoni .container {max-width: 1140px; margin: 0 auto; padding: 0 60px; }
        .section-testimoni h2 {font-size: 32px; font-weight: 700; margin-bottom: 50px; text-align: left;}
        .section-testimoni .swiper {width: 100%; padding: 0 60px 50px;  box-sizing: border-box;}
        .section-testimoni .swiper-slide {background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 20px rgba(1, 90, 158, 0.1);
            text-align: left; display: flex; flex-direction: column; justify-content: space-between; height: auto;}
        .section-testimoni .testimonial-header {display: flex; align-items: center; margin-bottom: 15px;}
        .section-testimoni .testimonial-header img {width: 50px; height: 50px; border-radius: 50%; margin-right: 12px; object-fit: cover;}
        .section-testimoni .testimonial-header .name {font-weight: 700; color: #015a9e;}
        .section-testimoni .testimonial-header .position {font-size: 13px; color: #666;}
        .section-testimoni .testimonial-text {font-size: 14px; line-height: 1.6; color: #444; margin-bottom: 15px;}
        .section-testimoni .testimonial-footer {display: flex; justify-content: space-between; align-items: center; margin-top: auto;}
        .section-testimoni .testimonial-footer img.logo {height: 30px;}
        .section-testimoni .testimonial-footer a {display: inline-flex; align-items: center; border: 2px solid #015a9e; color: #015a9e;
            padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s ease;}
        .section-testimoni .testimonial-footer a:hover {background: #015a9e; color: #fff;}
        .section-testimoni .testimonial-footer a i {margin-right: 6px;}
        .section-testimoni .swiper-pagination-bullets .swiper-pagination-bullet {background: #aaa; opacity: 1;}
        .section-testimoni .swiper-pagination-bullet-active {background: #015a9e;}
        @media (max-width: 768px) {
        .section-testimoni .swiper-slide {max-width: 90%;}}

        /* 11. SECTION-MASALAH */
        .section-masalah {background: linear-gradient(to left, #dcefff, #eaf7ff, #ffffff); padding: 40px 20px;}
        .section-masalah .container {max-width: 1140px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 40px;}
        .section-masalah .content-wrapper {flex: 1; margin-left: 45px;}
        .section-masalah h1 {font-size: 2.3rem; font-weight: 700; color: #015a9e; margin-bottom: 20px;}
        .section-masalah p {font-size: 1rem; color: #333; margin-bottom: 40px; line-height: 1.6;}
        .section-masalah .cta-container {display: flex; flex-wrap: wrap; gap: 20px;}
        .cta-buttonc, .cta-button {font-family: 'Poppins', sans-serif; font-size: 1rem; font-weight: 600; padding: 14px 36px; border-radius: 30px; text-decoration: none;
            transition: all 0.3s ease; display: inline-block; box-shadow: 0 4px 12px rgba(1,90,158,0.15);}
        .cta-buttonc {background: #015a9e; color: #fff; border: 2px solid #015a9e;}
        .cta-buttonc:hover {background: #013f72; border-color: #013f72; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(1,90,158,0.3);}
        .cta-button {background: transparent; color: #015a9e; border: 2px solid #015a9e;}
        .cta-button:hover {background: #015a9e; color: #fff; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(1,90,158,0.3);}
        .section-masalah .image-wrapper {flex: 1; text-align: center; display: flex; justify-content: center; align-items: flex-end; }
        .section-masalah .image-wrapper img {max-width: 600%; height: auto; object-fit: contain; mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 80%, rgba(0,0,0,0)); 
            -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 80%, rgba(0,0,0,0));}
        .section-masalah .cta-button-transparent {background: transparent; color: #015a9e; border: 2px solid #015a9e;}
        .section-masalah .cta-button-transparent:hover {background: rgba(1,90,158,0.1); color: #015a9e; transform: translateY(-3px); box-shadow: 0 4px 12px rgba(1,90,158,0.2);}
        @media (max-width: 768px) {
            .section-masalah .container {flex-direction: column; text-align: center;}
            .section-masalah .content-wrapper {order: 2;}
            .section-masalah .image-wrapper {order: 1;}
            .section-masalah h1 {font-size: 1.8rem;}
            .section-masalah p {font-size: 1.1rem;}
            .cta-buttonc, .cta-button {width: 100%;}}

        .section-jenis .jenis-retail-tabs {padding: 60px 20px; text-align: center; font-family: 'Poppins', sans-serif; background-color: #f7f9fb;}
        .section-jenis .jenis-retail-tabs .container {max-width: 1100px; margin: 0 auto; text-align: left;}
        .section-jenis .jenis-retail-tabs h2 {font-size: 35px; font-weight: 600; margin-bottom: 10px;}
        .section-jenis .jenis-retail-tabs .subtitle {font-size: 16px; color: #666; margin-bottom: 30px;}
        .section-jenis .tab-menu {display: flex; justify-content: center; list-style: none; padding: 0; margin-bottom: 20px; gap: 10px; flex-wrap: wrap;}
        .section-jenis .tab-menu li {padding: 10px 20px; background: #fff; border-radius: 10px; cursor: pointer; transition: 0.3s;}
        .section-jenis .tab-menu li.active {background: #0099cc; color: #fff;}
        .section-jenis .tab-content .tab-pane {display: none;}
        .section-jenis .tab-content .tab-pane.active {display: block;}
        .section-jenis .retail-grid {display: flex; flex-wrap: wrap; justify-content: center; gap: 24px;}
        .section-jenis .retail-item {background: #fff; border-radius: 12px; width: 140px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.05); transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; }
        .section-jenis .retail-item:hover {transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08);}
        .section-jenis .retail-item img {width: 48px; height: 48px; margin-bottom: 12px;}
        .section-jenis .retail-item span {font-size: 14px; color: #333; font-weight: 500;}
        /* .section-jenis .tab-menu-container {background:rgb(220, 234, 243); padding: 0px 200px; border-radius: 16px; display: inline-block; margin-bottom: 40px; max-width: 1000px; text-align: center; }
        .section-jenis .logo-slider {background: #fff; padding: 40px 20px;margin: 0 auto;max-width: 1000px;border-radius: 35px;} */
        .section-jenis .tab-menu-container {padding: 20px; margin: 0 auto 40px; max-width: 1000px; border-radius: 16px; background: rgb(220, 234, 243); text-align: center;}

        .section-jenis .logo-slider .container {max-width: 1000px; margin: 0 auto; overflow: hidden; position: relative;}
        .section-jenis .logo-track {display: inline-flex; min-width: 200%;animation: scroll-left 20s linear infinite;}
        .section-jenis .logo-track img {height: 60px; margin: 0 40px; vertical-align: middle; transition: filter 0.3s ease;}
        .section-jenis .logo-track img:hover {filter: none;}
        @keyframes scroll-left {0% {transform: translateX(0%);}
        100% {transform: translateX(-50%);}}
        .section-jenis .fitur-pintar {padding: 30px 20px; background: #f7f9fb;}
        .section-jenis .fitur-pintar .container {max-width: 1000px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; align-items: center;}
        .section-jenis .fitur-pintar h2 {margin-bottom: 20px; color: #015a9e; font-size: 1.3rem; text-align: left;}
        .section-jenis .fitur-pintar p {margin-bottom: 20px; font-size: 1.125rem; line-height: 1.6; text-align: left;}
        .section-jenis .fitur-pintar ul {list-style: disc; padding-left: 20px;}
        .section-jenis .fitur-pintar ul li {margin-bottom: 10px; font-size: 1rem;}
        .section-jenis .fitur-pintar .image-area img {width: 100%; height: auto; border-radius: 8px;}

        .section-solusi .fitur-solusi {background-color: #fff; padding: 60px 20px;  text-align: center; font-family: 'Poppins', sans-serif; }
        .section-solusi .fitur-solusi h2 {font-size: 28px; font-weight: 600; margin-bottom: 40px; color: #333;}
        .section-solusi .fitur-wrapper {display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; }
        .section-solusi .fitur-item {background: #f7f9fb; border-radius: 12px; padding: 30px 20px; width: 300px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05); transition: all 0.3s ease;}
        .section-solusi .fitur-item:hover {transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);}
        .section-solusi .fitur-item img {height: 80px; margin-bottom: 20px;}
        .section-solusi .fitur-item h4 {font-size: 18px; font-weight: 600; margin-bottom: 10px; color: #222;}
        .section-solusi .fitur-item p {font-size: 14px; color: #666;}
        @media (max-width: 768px) {
            .section-jenis .jenis-retail-tabs h2 {font-size: 24px; text-align: left;}
            .section-jenis .jenis-retail-tabs .subtitle {font-size: 14px; text-align: left;}
            .section-jenis .tab-menu-container {padding: 20px; border-radius: 12px; width: 100%; box-sizing: border-box;}
            .section-jenis .tab-menu {align-items: center;}
            .section-jenis .tab-menu li {width: 100%; text-align: center;}
            .section-jenis .fitur-pintar .container {grid-template-columns: 1fr; gap: 24px;}
            .section-jenis .fitur-pintar h2, .section-jenis .fitur-pintar p {text-align: left;}
            .section-jenis .fitur-pintar .image-area {order: -1;}
            .section-solusi .fitur-wrapper {flex-direction: column; align-items: center;}
            .section-jenis .logo-track {animation-duration: 15s;}
            .section-jenis .logo-track img {margin: 0 20px; height: 40px;}
            .section-jenis .retail-item {width: 120px; padding: 15px;}}

        .section-footer .footer {
  background-color: #f8f9fa;
  padding: 60px 20px 30px;
  font-family: 'Poppins', sans-serif;
  font-size: 14px;
  color: #333;
  border-top: 1px solid #ddd;
}

.section-footer .footer .container {
  max-width: 1200px;
  margin: auto;
}

.section-footer .footer-logo {
  height: 60px;
  margin-bottom: 10px;
}

.section-footer .footer-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 30px;
  margin-bottom: 40px;
}

.section-footer .footer h4 {
  font-weight: 600;
  margin-bottom: 10px;
  font-size: 15px;
  color: #111;
}

.section-footer .footer ul {
  list-style: none;
  padding: 0;
}

.section-footer .footer ul li {
  margin-bottom: 8px;
}

.section-footer .footer a {
  color: #333;
  text-decoration: none;
}

.section-footer .footer a:hover {
  color: #1e40af;
}

/* Subscribe Box */
.section-footer .footer-subscribe {
  background-color: #015a9e;
  color: white;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 40px;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 15px;
  align-items: center;
}

.section-footer .footer-subscribe input[type="email"] {
  padding: 10px;
  border-radius: 5px;
  border: none;
  width: 250px;
  max-width: 100%;
}

.section-footer .footer-subscribe button {
  padding: 10px 20px;
  background-color: white;
  color: #1e40af;
  font-weight: bold;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.section-footer .footer-subscribe button:hover {
  background-color: #e0e7ff;
}

/* Bottom Footer */
.section-footer .footer-bottom {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 20px;
  align-items: center;
  font-size: 13px;
  color: #555;
  border-top: 1px solid #ccc;
  padding-top: 20px;
}

.section-footer .footer-bottom .social-icons a {
  color: #1e40af;
  margin-left: 10px;
  font-size: 16px;
  text-decoration: none;
}

.section-footer .footer-bottom .social-icons a:hover {
  color: #111;
}

    </style>

</head>
<body>
    <?= view('ac/navbar') ?>
    <section class="section-solusi-retail">
        <div class="solusi-container">
            <div class="left-content">
            <span class="tag">Bisnis Retail</span>
            <h1>Kelola Bisnis Retail<br>Jadi Lebih Baik</h1>
            <p>Dengan Aplikasi Bisnis Retail Accurate Online kelola pesanan, stok, dan laporan keuangan bisnis retail jadi lebih mudah.</p>
            <div class="button-group">
                <a href="<?= base_url('pagesolusi/konsultasiform') ?>" class="btn primary">Gratis Konsultasi</a>
                <a href="<?= base_url('pagesolusi/tanya') ?>" class="btn outline">Hubungi Kami</a>
            </div>
            </div>
        </div>
    </section>

    <section class="section-jenis">
        <section class="jenis-retail-tabs">
            <div class="container">
            <h2>Accurate Online Cocok untuk Berbagai Jenis Bisnis Retail</h2>
            <p class="subtitle">Cukup satu aplikasi bisnis dengan fitur dan solusi lengkap untuk kelola bisnis retail.</p>
            </div>
            <div class="tab-menu-container">
            <ul class="tab-menu">
                <li class="active" data-tab="apotek">Apotek</li>
                <li data-tab="furniture">Furniture</li>
                <li data-tab="minimarket">Minimarket</li>
                <li data-tab="baju">Toko Baju/Batik</li>
                <li data-tab="elektronik">Toko Elektronik</li>
            </ul>
            </div>

            <div class="tab-content">
                <div class="tab-pane active" id="apotek">
                <div class="retail-grid">
                    <section class="fitur-pintar">
                        <div class="container">
                            <div class="image-area">
                            <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                            </div>
                            <div class="text-area">
                                <h2>Proses Transaksi Apotek Lebih Cepat</h2>
                                    <p><i class="material-icons">check</i> Pantau ketersediaan produk secara real-time dengan mudah.</p>
                                    <p><i class="material-icons">check</i> Proses transaksi penjualan jadi lebih cepat.</p>
                                    <p><i class="material-icons">check</i> Dapatkan laporan lengkap untuk analisis bisnis yang akurat.</p>
                            </div>
                        </div>
                    </section>
                </div>
                </div>

                <div class="tab-pane" id="furniture">
                <div class="retail-grid">
                    <section class="fitur-pintar">
                        <div class="container">
                            <div class="image-area">
                            <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                            </div>
                            <div class="text-area">
                                <h2>Pantau Stok Furniture Jadi Efisien</h2>
                                    <p><i class="material-icons">check</i> Kelola pesanan pelanggan dan laporan keuangan dengan mudah.</p>
                                    <p><i class="material-icons">check</i> Monitoring stok barang lebih efisien.</p>
                                    <p><i class="material-icons">check</i> Dapatkan laporan lengkap untuk analisis bisnis yang akurat.</p>
                            </div>
                        </div>
                    </section>
                </div>
                </div>

                <div class="tab-pane" id="minimarket">
                <div class="retail-grid">
                    <section class="fitur-pintar">
                        <div class="container">
                            <div class="image-area">
                            <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                            </div>
                            <div class="text-area">
                                <h2>Operasional Minimarket Semakin Maksimal</h2>
                                    <p><i class="material-icons">check</i> Kelola pesanan pelanggan dengan mudah.</p>
                                    <p><i class="material-icons">check</i> Proses laporan penjualan dan keuangan secara instan.</p>
                                    <p><i class="material-icons">check</i> Integrasi dengan Accurate POS untuk transaksi lebih mudah.</p>
                            </div>
                        </div>
                    </section>
                </div>
                </div>

                <div class="tab-pane" id="baju">
                <div class="retail-grid">
                    <section class="fitur-pintar">
                        <div class="container">
                            <div class="image-area">
                            <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                            </div>
                            <div class="text-area">
                                <h2>Kelola Toko Baju Lebih Fleksibel</h2>
                                    <p><i class="material-icons">check</i> Manajemen berbagai kategori produk dengan mudah.</p>
                                    <p><i class="material-icons">check</i> Laporan penjualan dan pembelian tersedia lengkap.</p>
                                    <p><i class="material-icons">check</i> Proses transaksi cepat dengan integrasi Accurate POS.</p>
                            </div>
                        </div>
                    </section>
                </div>
                </div>

                <div class="tab-pane" id="elektronik">
                <div class="retail-grid">
                    <section class="fitur-pintar">
                        <div class="container">
                            <div class="image-area">
                            <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                            </div>
                            <div class="text-area">
                                <h2>Manajemen Toko Elektronik Jadi Mudah</h2>
                                    <p><i class="material-icons">check</i> Pantau stok produk lebih cepat pakai nomor seri.</p>
                                    <p><i class="material-icons">check</i> Pengelolaan stok dan penjualan jadi lebih lancar.</p>
                                    <p><i class="material-icons">check</i> Laporan lengkap penjualan berdasarkan kategori produk.</p>
                            </div>
                        </div>
                    </section>
                </div>
                </div>
            </div>
            <section class="logo-slider">
                <div class="container">
                <div class="logo-track">
                    <img src="<?= base_url('img/logo1.jpg') ?>" alt="Logo 1">
                    <img src="<?= base_url('img/logo2.jpg') ?>" alt="Logo 2">
                    <img src="<?= base_url('img/logo3.jpg') ?>" alt="Logo 3">
                    <img src="<?= base_url('img/logo4.jpg') ?>" alt="Logo 4">

                    <img src="<?= base_url('img/logo1.jpg') ?>" alt="Logo 1">
                    <img src="<?= base_url('img/logo2.jpg') ?>" alt="Logo 2">
                    <img src="<?= base_url('img/logo3.jpg') ?>" alt="Logo 3">
                    <img src="<?= base_url('img/logo4.jpg') ?>" alt="Logo 4">
                </div>
                </div>
            </section>
        </section>
    </section>
    <section class="section-solusi">
          <section class="fitur-solusi">
          <div class="container">
              <h2>Jadikan Bisnis Lebih Mudah</h2>
              <div class="fitur-wrapper">
              <div class="fitur-item">
                  <img src="<?= base_url('img/kelola.jpg') ?>" alt="Logo 1">
                  <h4>Fleksibel</h4>
                  <p>Dapat menyesuaikan kebutuhan berbagai jenis industri.</p>
              </div>

              <div class="fitur-item">
                  <img src="<?= base_url('img/praktis.jpg') ?>" alt="Logo 1">
                  <h4>Lengkap</h4>
                  <p>Satu aplikasi untuk seluruh fitur yang Anda perlukan.</p>
              </div>

              <div class="fitur-item">
                  <img src="<?= base_url('img/otomatis.jpg') ?>" alt="Logo 1">
                  <h4>Kompetitif</h4>
                  <p>Software bisnis dan akuntansi dengan harga terbaik.</p>
              </div>
              </div>
          </div>
          </section>
    </section>
   <section class="section-retail">
    <div class="retail-container">

        <div class="retail-header">
        <h2>Pengelolaan Bisnis Retail Jadi Optimal</h2>
        <p>Kelola bisnis retail Anda lebih efisien dan akurat dengan fitur lengkap yang tersedia di Software Retail BukaNota Online.</p>
        </div>

            <div class="retail-row">
            <div class="retail-left">

                <div class="retail-features">
                <div>
                    <h3>Nomor Produksi & IMEI</h3>
                    <p>Lacak stok lebih mudah dengan informasi nomor produksi dan nomor unik seperti IMEI.</p>
                </div>
                <hr>
                <div>
                    <h3>Multi Satuan & Desimal</h3>
                    <p>Kelola stok dan catat pesanan lebih akurat dalam berbagai satuan hingga ke angka desimal.</p>
                </div>
                <hr>
                <div>
                    <h3>Persetujuan Transaksi</h3>
                    <p>Memberikan Anda rasa aman dalam pencatatan transaksi-transaksi penting.</p>
                </div>
                </div>
            </div>
            <div class="retail-right">
                <img src="<?= base_url('img/bussinesspeople.jpeg') ?>" alt="Retail Management">
            </div>
            </div>

            <!-- Bagian 2 -->
            <div class="retail-row reverse">
            <div class="retail-left">
                <div class="retail-features">
                <div>
                    <h3>Laporan Keuangan</h3>
                    <p>Hasilkan laporan laba rugi, neraca, arus kas dan 200+ laporan lainnya secara instan, dalam hitungan detik.</p>
                </div>
                <hr>
                <div>
                    <h3>SmartLink e-Payment</h3>
                    <p>Terima pembayaran invoice pelanggan lebih cepat melalui beragam metode pembayaran online.</p>
                </div>
                <hr>
                <div>
                    <h3>Monitoring Piutang Usaha</h3>
                    <p>Pantau nilai dan waktu jatuh tempo piutang seluruh pelanggan Anda secara cepat dan tepat.</p>
                </div>
                </div>
            </div>
            <div class="retail-right">
                <img src="<?= base_url('img/laptop2.jpeg') ?>" alt="Laporan Keuangan">
            </div>
            </div>
        </div>
    </section>

    <section class="section-fitur">
        <h2>Berbagai Fitur untuk Mendukung<br>Bisnis Retail Anda</h2>
        <div class="fitur-grid">
            <div class="fitur-item">
                <div class="fitur-icon">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/sales-performance.png" alt="Penjualan">
                </div>
                <h3>Penjualan</h3>
                <p>Dari membuat penawaran, invoice, hingga pengiriman barang dapat Anda sesuaikan dengan alur proses bisnis Anda.</p>
            </div>

            <div class="fitur-item">
                <div class="fitur-icon">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/warehouse.png" alt="Stok">
                </div>
                <h3>Stock Opname & Multi Gudang</h3>
                <p>Kemudahan dalam melakukan stok opname secara menyeluruh untuk semua lokasi gudang Anda.</p>
            </div>

            <div class="fitur-item">
                <div class="fitur-icon">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/approval.png" alt="Persetujuan">
                </div>
                <h3>Persetujuan Transaksi</h3>
                <p>Memberikan Anda rasa aman dan nyaman dalam pencatatan transaksi-transaksi penting.</p>
            </div>

            <div class="fitur-item">
                <div class="fitur-icon">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/currency-exchange.png" alt="Mata Uang">
                </div>
                <h3>Multi Mata Uang</h3>
                <p>Catat transaksi dengan mata uang apa saja dan laporan keuangan tetap dalam Rupiah.</p>
            </div>

            <div class="fitur-item">
                <div class="fitur-icon">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/museum.png" alt="Aset Tetap">
                </div>
                <h3>Aset Tetap</h3>
                <p>Kelola aset tetap dan hitung biaya penyusutan seluruh aset tetap Anda secara otomatis setiap bulannya.</p>
            </div>

            <div class="fitur-item">
                <div class="fitur-icon">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/tax.png" alt="Perpajakan">
                </div>
                <h3>Perpajakan</h3>
                <p>Perhitungan otomatis PPh, PPN, dan pajak lainnya untuk mempersingkat administrasi.</p>
            </div>
        </div>
    </section>

    <section class="section-testimoni">
        <div class="container">
        <h2>Kata Mereka Tentang Kami</h2>
        <div class="swiper">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="testimonial-header">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Yienni">
                        <div>
                            <div class="name">Yienni</div>
                            <div class="position">Operation & Accounting Manager PT Embossindo Utama</div>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        “Buka Nota menggantikan manual, pekerjaan jadi efisien meski work from home. Semua transaksi lancar, sales order bisa langsung diapprove.”
                    </div>
                    <div class="testimonial-footer">
                        <img class="logo" src="<?= base_url('img/logo6.jpg') ?>" alt="Logo">
                        <a href="#"><i class="fa-solid fa-circle-play"></i> Lihat Video</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="testimonial-header">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Agustina">
                        <div>
                            <div class="name">Agustina</div>
                            <div class="position">Manager Accounting & Internal Audit PT Juara Bike</div>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        “Buka Nota memudahkan pencatatan dan pengolahan data bisnis retail. Semua cabang bisa dimonitor, proses analisa mudah. Fitur favorit: penjualan, pembelian, rekonsiliasi bank, stok opname.”
                    </div>
                    <div class="testimonial-footer">
                        <img class="logo" src="<?= base_url('img/logo2.jpg') ?>" alt="Logo">
                        <a href="#"><i class="fa-solid fa-circle-play"></i> Lihat Video</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="testimonial-header">
                        <img src="https://randomuser.me/api/portraits/men/55.jpg" alt="Bagus">
                        <div>
                            <div class="name">Bagus</div>
                            <div class="position">CEO PT Mega Properti</div>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        “Sekarang laporan keuangan kami jauh lebih cepat disusun. Dashboard Buka Nota sangat membantu memantau performa bisnis.”
                    </div>
                    <div class="testimonial-footer">
                        <img class="logo" src="<?= base_url('img/logoH.jpg') ?>" alt="Logo">
                        <a href="#"><i class="fa-solid fa-circle-play"></i> Lihat Video</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="testimonial-header">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Sinta">
                        <div>
                            <div class="name">Sinta</div>
                            <div class="position">Owner Toko Baju Sinar Jaya</div>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        “Gak perlu lagi hitung manual stok dan laba rugi. Semua bisa otomatis dari Buka Nota, sangat recommended!”
                    </div>
                    <div class="testimonial-footer">
                        <img class="logo" src="<?= base_url('img/logoC.jpg') ?>" alt="Logo">
                        <a href="#"><i class="fa-solid fa-circle-play"></i> Lihat Video</a>
                    </div>
                </div>
            </div>

            <div class="swiper-pagination"></div>
        </div>
        </div>
    </section>


    <section class="section-masalah">
        <div class="container" id="ctaContainer">
            <div class="content-wrapper">
                <h1>Solusi Terbaik untuk Masalah Bisnis Anda</h1>
                <p>Diskusikan kebutuhan bisnis Anda sekarang dan mulai jalankan bisnis lebih mudah bersama Buka Nota.</p>
                <div class="cta-container">
                    <a href="<?= base_url('harga') ?>" class="cta-buttonc">Jadwalkan Konsultasi</a>
                    <a href="<?= base_url('kontak') ?>" class="cta-button cta-button-transparent">Coba Gratis</a>
                </div>
            </div>
            <div class="image-wrapper">
                <img src="<?= base_url('img/orang.png') ?>" alt="Ilustrasi orang">
            </div>
        </div>
    </section>

    <section class="section-footer">
        <section class="footer">
            <div class="container">
                
                <img src="<?= base_url('img/logo_teks_terang.png') ?>" alt="BukaNota Logo" class="footer-logo">
                <hr style="border: none; border-top: 2px solid #ccc; margin-bottom: 25px; width: 100%; max-width: 1200px; "> 
                <div class="footer-grid">
                <div>
                    <h4>Produk</h4>
                    <ul>
                    <li><a href="#">Accurate Online</a></li>
                    <li><a href="#">Accurate Lite</a></li>
                    <li><a href="#">Accurate POS</a></li>
                    <li><a href="#">Bliss</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Fitur</h4>
                    <ul>
                    <li><a href="#">Smartlink e-Banking</a></li>
                    <li><a href="#">Smartlink e-Commerce</a></li>
                    <li><a href="#">Smartlink e-Payment</a></li>
                    <li><a href="#">Smartlink Tax</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Resources</h4>
                    <ul>
                    <li><a href="#">Accurate Campus</a></li>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Promo</a></li>
                    <li><a href="#">Event</a></li>
                    <li><a href="#">Download</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Perusahaan</h4>
                    <ul>
                    <li><a href="#">Tentang Accurate</a></li>
                    <li><a href="#">Karir <span style="color: #1e40af;">(Hiring)</span></a></li>
                    <li><a href="#">Partner Resmi</a></li>
                    <li><a href="#">Press Release</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Hubungi Kami</h4>
                    <ul>
                    <li>
                        Penjualan:<br>
                        <a href="#"><i class="fab fa-whatsapp"></i> Whatsapp</a>
                    </li>
                    <li>
                        Support:<br>
                        <a href="mailto:support@cpsoft.com"><i class="fas fa-headset"></i> support@cpsoft.com</a>
                    </li>
                    <li>
                        Kerjasama:<br>
                        <a href="#"><i class="fas fa-comments"></i> Hubungi Partnership</a>
                    </li>
                    </ul>
                </div>
                </div>

                <!-- Subscribe -->
                <div class="footer-subscribe">
                <p>Terima berita terbaru dari kami</p>
                <div>
                    <input type="email" placeholder="Email kamu..." />
                    <button>Subscribe</button>
                </div>
                </div>

                <!-- Bottom -->
                <div class="footer-bottom">
                <div>
                    &copy; 2025 PT. Mega Homan Indonesia | <a href="#">Kebijakan Privasi</a>
                </div>
                <div class="social-icons">
                    Ikuti Kami:
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
                </div>
            </div>
        </section>
    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        const faqQuestions = document.querySelectorAll('.faq-question');

        faqQuestions.forEach(question => {
            question.addEventListener('click', () => {
            const isActive = question.classList.contains('active');
            
            faqQuestions.forEach(q => {
                q.classList.remove('active');
                q.nextElementSibling.classList.remove('open');
            });

            if (!isActive) {
                question.classList.add('active');
                question.nextElementSibling.classList.add('open');
            }
            });
        });

        var swiper = new Swiper(".swiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                768: {
                slidesPerView: 2,
                spaceBetween: 30,
                }
            }
            });
    </script>

</body>
</html>
