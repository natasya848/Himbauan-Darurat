<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fitur - Penjualan</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
 
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #333;
        }

        #scrollTopBtn {display: none; position: fixed; bottom: 30px; right: 30px; z-index: 999; font-size: 20px; background-color: #0099cc;
            color: white; border: none; outline: none; padding: 12px 16px; border-radius: 50%; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            transition: background 0.3s ease;}
        #scrollTopBtn:hover {background-color: #0077aa;}


        /* 1. SECTION-ATAS */
        .section-atas {background-color: #ccd9e8;}
        .section-atas .container {display: flex; justify-content: space-between; align-items: center; padding: 60px 0; max-width: 1200px;
          margin: 0 auto; flex-wrap: wrap;}
        .section-atas .left-content {max-width: 50%; padding-top: 20px;}
        .section-atas .tag {display: inline-block; border: 1px solid #003366; color: #003366; border-radius: 20px; padding: 6px 18px;
          font-weight: 600; margin-bottom: 20px; background-color: transparent; }
        .section-atas h1 {font-size: 45px; font-weight: 700; color: #0a0a0a; margin: 0 0 20px;}
        .section-atas p {font-size: 16px; color: #5a5a5a; margin-bottom: 30px;}
        .section-atas .button-group {display: flex; gap: 20px;}
        .section-atas .btn {text-decoration: none; font-weight: 600; padding: 12px 28px; border-radius: 10px; font-size: 16px; transition: 0.3s;}
        .section-atas .primary {background-color: #003366; color: white; border: none;}
        .section-atas .primary:hover {background-color: #00264d;}
        .section-atas .outline {border: 1.5px solid #003366; color: #003366; background-color: #ffffff;}
        .section-atas .outline:hover {background-color: #003366; color: white;}
        .section-atas .right-content img {width: 500px; height: 500px; border-radius: 20px; object-fit: cover; margin-top: 40px; box-shadow: 0 8px 16px rgba(0,0,0,0.08);}
        @media (max-width: 768px) {
          .section-atas .container {flex-direction: column; text-align: center;}
          .section-atas .left-content, .right-content {max-width: 100%; padding-top: 0;}
          .section-atas .right-content img {width: 300px; height: 300px; margin-top: 30px;}
          .section-atas h1 {font-size: 28px; font-weight: 700; color: #0a0a0a; margin: 0 0 20px;}
          .section-atas p {font-size: 20px; color: #5a5a5a; margin-bottom: 30px;}
          .section-atas .button-group {flex-direction: column; align-items: center;}
          .section-atas .button-group .btn {width: 100%; max-width: 300px;}}


        /* 2. SECTION-FAQ */
        .section-faq {background: #fff; padding: 60px 20px; max-width: 800px; margin: 0 auto;}
        .section-faq h2 {text-align: center; font-size: 32px; font-weight: 700; margin-bottom: 30px; font-family: 'Poppins', sans-serif;}
        .section-faq .faq-item {border-bottom: 1px solid #ddd;}
        .section-faq .faq-question {cursor: pointer; background: none; border: none; width: 100%; text-align: left; font-size: 18px; font-weight: 600;
            padding: 15px 0; display: flex; justify-content: space-between; align-items: center; color: #333; font-family: 'Poppins', sans-serif;}
        .section-faq .faq-question i {transition: transform 0.6s; color: #015a9e; font-size: 20px;}
        .section-faq .faq-question:hover {color: #015a9e;}
        .section-faq .faq-question.active i {transform: rotate(180deg);}
        .section-faq .faq-answer {max-height: 0; overflow: hidden; transition: max-height 0.6s ease; font-size: 15px; color: #555; padding-left: 2px;}
        .section-faq .faq-answer.open {max-height: 500px; margin-bottom: 15px;}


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
        
        
        /* 11. SECTION-SALES */
        .section-sales {background: #fff; padding: 60px 20px; font-family: 'Poppins', sans-serif; color: #333;}
        .section-sales .sales-container {max-width: 1200px; margin: auto; display: flex; flex-direction: column; padding: 0 80px;}
        .section-sales .sales-row {display: flex; gap: 40px; align-items: flex-start; justify-content: space-between; flex-wrap: wrap;}
        .section-sales .sales-row.reverse {flex-direction: row-reverse;}
        .section-sales .sales-image,
        .section-sales .sales-text {flex: 1 1 45%; min-width: 300px;}
        .section-sales .sales-image img {width: 100%; height: auto; border-radius: 12px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);}
        .section-sales .sales-header {margin-bottom: 32px;}
        .section-sales .sales-header h2 {font-size: 32px; font-weight: 700; margin-bottom: 10px;}
        .section-sales .sales-header p {font-size: 16px; color: #555; margin: 0; max-width: 700px;}
        .section-sales .sales-features h3 {font-size: 18px; font-weight: 600; margin-bottom: 4px;}
        .section-sales .sales-features p {font-size: 14px; color: #555; margin-bottom: 8px;}
        .section-sales .sales-features hr {border: none; border-top: 1px solid #ddd; margin: 16px 0;}
        @media (max-width: 768px) {
        .section-sales .sales-row,
        .section-sales .sales-row.reverse {flex-direction: column; text-align: left;}
        .section-sales .sales-image,
        .section-sales .sales-text {flex: 1 1 100%;}
        .section-sales .sales-header h2 {font-size: 24px;}
        .section-sales .sales-header p {font-size: 14px;}
        .section-sales .sales-features {margin-top: 24px;}}


        .section-fitur .fitur-solusi {background-color: #fff; padding: 60px 20px; text-align: center; font-family: 'Poppins', sans-serif;}
        .section-fitur .fitur-solusi h2 {font-size: 28px; font-weight: 600; margin-bottom: 40px; color: #333;}
        .section-fitur .fitur-wrapper {display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;}
        .section-fitur .fitur-item {background:rgb(244, 244, 244); border-radius: 12px; padding: 30px 20px; width: 300px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05); transition: all 0.3s ease;}
        .section-fitur .fitur-item:hover {transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);}
        .section-fitur .fitur-item img {height: 80px; margin-bottom: 20px;}
        .section-fitur .fitur-item h4 {font-size: 18px; font-weight: 600; margin-bottom: 10px; color: #222;}
        .section-fitur .fitur-item p {font-size: 14px; color: #666;}


        .section-layanan .layanan-lainnya {background-color: #fff; text-align: center; font-family: 'Poppins', sans-serif; max-width: 1500px; margin-left: auto;  margin-right: auto;  overflow: hidden; position: relative;}
        .section-layanan .layanan-lainnya h2 {font-size: 28px; font-weight: 600; margin-bottom: 40px; color: #333;}
        .section-layanan .layanan-wrapper {display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; }
        .section-layanan .layanan-item {background: #fff; border: 1px solid #e0e0e0; border-radius: 12px; padding: 30px 20px; width: 280px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06); transition: all 0.3s ease; text-align: center; }
        .section-layanan .layanan-item:hover {transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1); border-color: transparent; }
        .section-layanan .layanan-item img {height: 60px; margin-bottom: 20px; }
        .section-layanan .layanan-item h4 {font-size: 18px; font-weight: 600; margin-bottom: 10px; color: #222; }
        .section-layanan .layanan-item p {font-size: 14px; color: #666;}
        .section-layanan .icon-circle {width: 80px; height: 80px; background-color: #e6f4ff;  border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;}
        .section-layanan .icon-circle i {font-size: 32px; line-height: 1;}


        .section-footer .footer {background-color: #f8f9fa; padding: 60px 20px 30px; font-family: 'Poppins', sans-serif; font-size: 14px;
            color: #333; border-top: 1px solid #ddd;}
        .section-footer .footer .container {max-width: 1200px;margin: auto;}
        .section-footer .footer-logo {height: 60px; margin-bottom: 10px;}
        .section-footer .footer-grid {display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 30px; margin-bottom: 40px;}
        .section-footer .footer h4 {font-weight: 600; margin-bottom: 10px; font-size: 15px; color: #111;}
        .section-footer .footer ul {list-style: none; padding: 0;}
        .section-footer .footer ul li {margin-bottom: 8px;}
        .section-footer .footer a {color: #333; text-decoration: none;}
        .section-footer .footer a:hover {color: #1e40af;}
        .section-footer .footer-subscribe {background-color: #015a9e; color: white; border-radius: 10px; padding: 20px; margin-bottom: 40px;
            display: flex; flex-wrap: wrap; justify-content: space-between; gap: 15px; align-items: center;}
        .section-footer .footer-subscribe input[type="email"] {padding: 10px; border-radius: 5px; border: none; width: 250px; max-width: 100%;}
        .section-footer .footer-subscribe button {padding: 10px 20px; background-color: white; color: #1e40af; font-weight: bold; border: none;
            border-radius: 5px; cursor: pointer;}
        .section-footer .footer-subscribe button:hover {background-color: #e0e7ff;}
        .section-footer .footer-bottom {display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px; align-items: center; font-size: 13px;
            color: #555; border-top: 1px solid #ccc; padding-top: 20px;}
        .section-footer .footer-bottom .social-icons a {color: #1e40af; margin-left: 10px; font-size: 16px; text-decoration: none;}
        .section-footer .footer-bottom .social-icons a:hover {color: #111;}
    </style>

</head>
<body>

  <?= view('ac/navbar') ?>

        <section class="section-atas">
            <div class="container">
                <div class="left-content">
                    <span class="tag">Penjualan</span>
                    <h1>Kelola Penjualan Cepat,<br>Bisnis Naik Pesat</h1>
                    <p>Buat penawaran, invoice, hingga pengiriman sesuai alur bisnis Anda.</p>
                        <div class="button-group">
                            <a href="<?= base_url('pagefitur/konsultasiform') ?>" class="btn primary">Gratis Konsultasi</a>
                            <a href="<?= base_url('pagefitur/tanya') ?>" class="btn outline">Hubungi Kami</a>
                        </div>
                </div>
                <div class="right-content">
                    <img src="<?= base_url('img/fotopagefitur.jpeg') ?>" alt="Business Woman">
                </div>
            </div>
        </section>


        <section class="section-fitur">
            <section class="fitur-solusi">
                <div class="container">
                    <h2>Accurate Punya Solusi Lengkap untuk Bisnis Anda</h2>
                    <div class="fitur-wrapper">
                    <div class="fitur-item">
                        <img src="<?= base_url('img/kelola.jpg') ?>" alt="Logo 1">
                        <h4>Kelola Bisnis Lebih Mudah</h4>
                        <p>Kelola bisnis menjadi lebih baik dengan solusi yang efektif.</p>
                    </div>

                    <div class="fitur-item">
                        <img src="<?= base_url('img/praktis.jpg') ?>" alt="Logo 1">
                        <h4>Lebih Cepat dan Praktis</h4>
                        <p>Anda dapat menerima pembayaran lebih cepat dari seluruh pelanggan.</p>
                    </div>

                    <div class="fitur-item">
                        <img src="<?= base_url('img/otomatis.jpg') ?>" alt="Logo 1">
                        <h4>Serba Otomatis</h4>
                        <p>Anda dapat menerima pembayaran lebih cepat dari seluruh pelanggan.</p>
                    </div>
                    </div>
                </div>
            </section>
        </section>

        
        <section class="section-sales">
          <div class="sales-container">
            <div class="sales-header">
              <h2>Optimalkan Penjualan Bisnis Anda</h2>
              <p>Proses penjualan secara efisien dengan fitur-fitur BukaNota Online.</p>
          </div>

          <div class="sales-row">
            <div class="sales-image">
              <img src="<?= base_url('img/kerjakantor.jpg') ?>" alt="Optimalkan Penjualan">
            </div>

            <div class="sales-text">
              
              <div class="sales-features">
                <div>
                  <h3>Penawaran Penjualan</h3>
                  <p>Pastikan Penawaran Penjualan Anda tercatat dengan rapi dan mudah diakses untuk setiap transaksi.</p>
                </div>
                <hr>
                <div>
                  <h3>Pesanan Penjualan</h3>
                  <p>Kelola setiap Pesanan Penjualan dengan mulus sehingga bisnis cepat berkembang.</p>
                </div>
                <hr>
                <div>
                  <h3>Pengiriman Pesanan</h3>
                  <p>Buat surat jalan dengan mudah dan catat setiap pengiriman dalam transaksi penjualan hanya dengan beberapa klik.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Bagian 2 -->
          <div class="sales-row reverse">
            <div class="sales-image">
              <img src="<?= base_url('img/laporankeuangan.jpeg') ?>" alt="Penjualan Keuangan">
            </div>

            <div class="sales-text">
              <div class="sales-features">
                <div>
                  <h3>Uang Muka Penjualan</h3>
                  <p>Buat pencatatan transaksi uang muka dari pelanggan dengan lebih cepat dan praktis, tanpa perlu repot.</p>
                </div>
                <hr>
                <div>
                  <h3>Faktur Penjualan</h3>
                  <p>Sederhanakan pengelolaan tagihan bisnis, buat bukti tagihan yang dikeluarkan untuk pelanggan dengan mudah dan cepat.</p>
                </div>
                <hr>
                <div>
                  <h3>Penerimaan Penjualan</h3>
                  <p>Atur catatan penerimaan pembayaran tagihan secara jelas dan terperinci untuk setiap pelanggan tanpa ada yang terlewat.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      <section class="section-layanan">
        <section class="layanan-lainnya">
          <div class="container">
            <h2>Layanan Lainnya yang Bisa Anda Dapatkan</h2>
              <div class="layanan-wrapper">
                <div class="layanan-item">
                  <div class="icon-circle">
                    <i class="fa-solid fa-rotate-left fa-3x" style="color:#0099cc;"></i>
                  </div>
                    <h4>Retur Penjualan</h4>
                    <p>Tingkatkan efisiensi pengelolaan pengembalian penjualan bisnis dan buat catatan transaksi yang mudah dikelola.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-layer-group fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>Kategori Pelanggan</h4>
                      <p>Kategorikan pelanggan bisnis Anda dengan mudah dan cepat serta atur kategori pelanggan sesuai dengan keinginan.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-receipt fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>Kategori Penjualan</h4>
                      <p>Dengan kategori penjualan yang terstruktur pada bisnis, akan memudahkan dalam pengelolaan dan pelacakan transaksi penjualan.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-users fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>Pelanggan</h4>
                      <p>Tambah pelanggan baru dengan cepat, sehingga Anda dapat mengelola informasi penjualan dengan lebih efisien.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-tags fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>Penyesuaian Harga/Diskon</h4>
                      <p>Pastikan setiap penyesuaian harga dan diskon tercatat dengan tepat untuk mengoptimalkan proses penjualan bisnis Anda.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-coins fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>Komisi Penjual</h4>
                      <p>Hitung komisi penjualan secara otomatis sehingga perhitungan komisi menjadi lebih tepat dan efektif.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-chart-column fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>Target Penjualan</h4>
                      <p>Maksimalkan proses penjualan dengan mengelompokkan target penjualan berdasarkan kategori yang relevan.</p>
                  </div>
                  <div class="layanan-item">
                      <div class="icon-circle">
                          <i class="fa-solid fa-store fa-3x" style="color:#0099cc;"></i>
                      </div>
                      <h4>SmartLink e-Commerce</h4>
                      <p>Pengaturan smartlink e-commerce yang tepat sangat penting, dengan Accurate pastikan semua transaksi penjualan terintegrasi dengan baik.</p>
                  </div>
              </div>
          </div>        
      </section>
    </section>


    <section class="section-faq">
        <h2>Paling Sering Ditanyakan</h2>
        <div class="faq-item">
            <button class="faq-question active">
                Apa itu fitur penjualan di Buka Nota?
                <i class="fa-solid fa-circle-chevron-down"></i>
            </button>
            <div class="faq-answer open">
                <p>Fitur Penjualan adalah modul yang digunakan untuk mengelola semua transaksi penjualan 
                    barang atau jasa kepada pelanggan. Mulai dari pembuatan penawaran, pesanan penjualan, 
                    hingga penerbitan faktur. Dengan fitur ini, Anda dapat melacak semua aktivitas penjualan 
                    dan menghasilkan laporan penjualan secara detail.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Apa perbedaan antara pesanan penjualan dan faktur?
                <i class="fa-solid fa-circle-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>- Pesanan Penjualan: Kesepakatan awal antara penjual dan pembeli mengenai barang atau jasa yang akan dijual.</p>
                <p>- Faktur: Dokumen resmi yang berisi rincian barang atau jasa yang telah dijual dan jumlah pembayaran yang harus dibayarkan oleh pelanggan.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Apakah Buka Nota menyediakan laporan penjualan?
                <i class="fa-solid fa-circle-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Ya, Buka Nota menyediakan berbagai jenis laporan penjualan, seperti laporan penjualan per produk, per pelanggan, per periode, dan lain-lain.</p>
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
    <button id="scrollTopBtn" title="Kembali ke atas">↑</button>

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
    </script>

    <script>
        const scrollTopBtn = document.getElementById("scrollTopBtn");

        window.onscroll = function () {
            scrollTopBtn.style.display = (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) 
            ? "block" 
            : "none";
        };

        scrollTopBtn.onclick = function () {
            window.scrollTo({
            top: 0,
            behavior: "smooth"
            });
        };
    </script>

</body>
</html>
