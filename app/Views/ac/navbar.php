<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mega Menu Fix Mobile</title>

  <!-- Icon & Font -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css">
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-thin-rounded/css/uicons-thin-rounded.css">
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-straight/css/uicons-solid-straight.css">

  <!-- CSS -->
   <style>
    <*{box-sizing:border-box}
    body{margin:0;font-family:'Poppins',sans-serif}
    .navbar{background:#fff;padding:30px 0;position:sticky;top:0;z-index:999;box-shadow:0 2px 8px rgba(0,0,0,0.05)}
    .navbar .container {max-width: 1140px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; padding: 0 20px;}
    .logo img{display:block}
    .menu{flex:1;display:flex;justify-content:center;align-items:center;gap:30px;position:relative}
    .menu a{text-decoration:none;color:#333;font-weight:500;transition:.3s}
    .menu a:hover{color:#015a9e}

    .dropdown{position:relative}
    .dropdown>a{display:flex;align-items:center;gap:5px;cursor:pointer}
    .dropdown__arrow{transition:transform .3s ease}
    .dropdown.open>a .dropdown__arrow{transform:rotate(180deg)}
    .dropdown .mega-menu{position:fixed;top:100px;left:50%;transform:translate(-50%,-50%);background:#fff;box-shadow:0 8px 20px rgba(0,0,0,0.1);border-radius:12px;display:flex;padding:30px;min-width:900px;gap:30px;opacity:0;visibility:hidden;transition:.3s;z-index:1000;pointer-events:none}
    .dropdown.open .mega-menu{opacity:1;visibility:visible;transform:translate(-50%,0);pointer-events:auto}
    .mega-menu.products-style{padding:20px;display:flex;justify-content:center}
    .mega-menu.products-style .product-grid{display:grid;grid-template-columns:repeat(2,minmax(150px,200px));gap:30px;justify-items:center}
    .mega-menu.products-style a{display:flex;align-items:center;text-decoration:none;color:#333}
    .mega-menu.products-style a img{margin-right:12px;border-radius:6px}
    .mega-menu.products-style a strong{display:block;font-weight:600;font-size:15px}
    .mega-menu.products-style a p{margin:0;font-size:13px;color:#777}
    .mega-left{flex:0 0 220px;display:flex;flex-direction:column;gap:15px;border-right:1px solid #eee;padding-right:20px}
    .mega-left a{display:flex;align-items:center;gap:10px;padding:10px 15px;border-radius:8px;text-decoration:none;color:#333;font-weight:500;transition:.3s}
    .mega-left a.active,.mega-left a:hover{background:rgb(201,206,232);color:rgb(55,103,216)}
    .mega-right{flex:1}
    .mega-right h4{font-size:1.2rem;color:#333;margin-bottom:8px}
    .mega-right p{font-size:.95rem;color:#666;margin-bottom:20px}
    .mega-right .items{display:flex;gap:25px;flex-wrap:wrap}
    .mega-right .items a{display:flex;align-items:center;gap:8px;color:#333;text-decoration:none;font-weight:500;transition:.3s}
    .mega-right .items a:hover{color:rgb(30,50,233)}
    .dropdown .mega-menu a{text-decoration:none;color:#333;font-weight:500}

    .cta-group{display:flex;gap:15px}
    .cta-button{padding:10px 28px;border-radius:30px;text-decoration:none;font-weight:600;transition:.3s;display:inline-flex;align-items:center;justify-content:center;text-align:center}
    .cta-button.login{background:transparent;color:#015a9e;border:2px solid #015a9e}
    .cta-button.login:hover{background:#015a9e;color:#fff}
    .cta-button.coba-gratis{background:#015a9e;color:#fff;border:2px solid #015a9e}
    .cta-button.coba-gratis:hover{background:#013f72;color:#fff}

    .desktop-only{display:flex}
    .mobile-only{display:none}

    .hamburger{display:none;flex-direction:column;cursor:pointer;margin-left:auto}
    .hamburger div{width:25px;height:3px;background:#333;margin:4px 0}
    .hamburger-button {display: none; background: #015a9e; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s;}
    .hamburger-button:hover {background: #013f72;}

    .menu-mobile{display:none;flex-direction:column;gap:12px;background:#fff;padding:20px}
    .dropdown-mobile{border-bottom:1px solid #eee}
    .dropdown-mobile button{background:none;border:none;font-size:16px;font-weight:500;width:100%;text-align:left;padding:12px 0;display:flex;justify-content:space-between;align-items:center;cursor:pointer}
    .dropdown-mobile .submenu-mobile{display:none;flex-direction:column;gap:10px;padding:10px 0}
    .dropdown-mobile.open .submenu-mobile{display:flex}
    .menu-mobile a{text-decoration:none;color:#333;font-weight:500;display:flex;align-items:center;gap:10px}
    .menu-mobile a img{border-radius:6px}
    .menu-mobile .cta-group{display:flex;flex-direction:column;gap:10px;margin-top:20px}
    .fitur-switch>button,.solusi-switch>button,.resources-switch>button{background:#f2f2f2;border:none;padding:10px;font-weight:500;margin-bottom:5px;border-radius:6px;text-align:left;cursor:pointer}
    .fitur-switch>button.active,.solusi-switch>button.active,.resources-switch>button.active{background:#015a9e;color:#fff}
    .fitur-subcontent,.solusi-subcontent,.resources-subcontent{display:flex;flex-direction:column;gap:10px;margin-top:10px}
    .menu-mobile-wrapper{display:none}
    .menu-mobile-wrapper.active{display:block}

    .dropdown .mega-menu {opacity: 0; transform: translate(-50%, -10px); transition: opacity 0.3s ease, transform 0.3s ease; pointer-events: none;}
    .dropdown.open .mega-menu {opacity: 1; transform: translate(-50%, 0); pointer-events: auto;}

    @media(max-width:768px){
      .menu{display:none!important}
      .menu-mobile{display:flex}
      .hamburger-button {display: block;}
      .cta-group {flex-direction: column; align-items: center; gap: 10px;}
      .cta-button {width: 80%; max-width: 350px; padding: 8px 0; font-size: 14px;}}
  </style>
</head>

<body>
  <nav class="navbar">
    <div class="container">
      <div class="logo">
        <a href="<?= base_url('navbar') ?>"><img src="<?= base_url('img/logo_teks_terang.png') ?>" alt="Logo" width="190" height="50"></a>
      </div>

      <button onclick="toggleMobileMenu()" class="hamburger-button">
                ☰
        </button>

      <div class="menu">

        <!-- PRODUK -->
        <div class="dropdown">
          <a href="#">Produk <i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
          <div class="mega-menu products-style">
            <div class="product-grid">
              <a href="#">
                <img src="<?= base_url('img/toko.png') ?>" alt="Buka Nota Online" width="40">
                <div>
                  <strong>Buka Nota Online</strong>
                  <p>Aplikasi Bisnis Terlengkap</p>
                </div>
              </a>
              <a href="<?= base_url('navbar/pos') ?>">
                <img src="<?= base_url('img/toko.png') ?>" alt="Buka Nota Supermarket" width="40">
                <div>
                  <strong>Buka Nota Supermarket</strong>
                  <p>Aplikasi Kasir (POS)</p>
                </div>
              </a>
              <a href="#">
                <img src="<?= base_url('img/toko.png') ?>" alt="Buka Nota Lite" width="40">
                <div>
                  <strong>Buka Nota Lite</strong>
                  <p>Aplikasi Bisnis Mobile</p>
                </div>
              </a>
              <a href="#">
                <img src="<?= base_url('img/toko.png') ?>" alt="Bliss" width="40">
                <div>
                  <strong>Bliss</strong>
                  <p>Aplikasi Loyalty Program</p>
                </div>
              </a>
            </div>
          </div>
        </div>


        <!-- FITUR -->
        <div class="dropdown">
          <a href="#">Fitur <i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
          <div class="mega-menu" data-default="bisnis">
            <div class="mega-left">
              <a href="#" class="active" onclick="showContent('bisnis', event)">
                <i class="fi fi-sr-briefcase"></i> Fitur Bisnis
              </a>
              <a href="#" onclick="showContent('smartlink', event)">
                <i class="fi fi-rr-link-alt"></i> Fitur SmartLink
              </a>
            </div>
            <div class="mega-right" id="megaContent">
              <!-- Konten default akan diisi JS -->
            </div>
          </div>
        </div>

        <!-- SOLUSI -->
        <div class="dropdown">
          <a href="#">Solusi <i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
          <div class="mega-menu" data-default="retail">
            <div class="mega-left">
              <a href="#" class="active" onclick="showContentSolusi('retail', event)">
                <i class="fi fi-rr-store-alt"></i> Retail
              </a>
              <a href="#" onclick="showContentSolusi('fb', event)">
                <i class="fi fi-rr-utensils"></i> F&B
              </a>
              <a href="#" onclick="showContentSolusi('jasa', event)">
                <i class="fi fi-rr-briefcase"></i> Jasa
              </a>
              <a href="#" onclick="showContentSolusi('suply', event)">
                <i class="fi fi-rr-network"></i> Supply Chain
              </a>
            </div>
            <div class="mega-right" id="megaContentSolusi">
              <!-- Konten default akan diisi JS -->
            </div>
          </div>
        </div>

        <!-- HARGA -->
        <a href="#">Harga</a>

        <!-- RESOURCES -->
        <div class="dropdown">
          <a href="#">Resources <i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
          <div class="mega-menu" data-default="partner">
            <div class="mega-left">
              <a href="#" class="active" onclick="showContentResources('partner', event)">
                <i class="fi fi-rr-handshake"></i> Partnership
              </a>
              <a href="#" onclick="showContentResources('insight', event)">
                <i class="fi fi-rr-document"></i> Insight
              </a>
              <a href="#" onclick="showContentResources('kegiatan', event)">
                <i class="fi fi-rr-calendar"></i> Kegiatan
              </a>
              <a href="#" onclick="showContentResources('campus', event)">
                <i class="fi fi-rr-graduation-cap"></i> Buka Nota Campus
              </a>
            </div>
            <div class="mega-right" id="megaContentResources">
              <!-- Konten default akan diisi JS -->
            </div>
          </div>
        </div>

        <!-- CTA DESKTOP -->
        <div class="cta-group desktop-only">
          <a href="#" class="cta-button login">Login</a>
          <a href="#" class="cta-button coba-gratis">Coba Gratis</a>
        </div>
      </div>

      <!-- CTA MOBILE -->
      <div class="cta-group mobile-only">
        <a href="#" class="cta-button login">Login</a>
        <a href="#" class="cta-button coba-gratis">Coba Gratis</a>
      </div>
    </div>

    <!-- MENU MOBILE -->
    <div class="menu-mobile-wrapper mobile-only" id="menuMobileWrapper">
        <div class="menu-mobile">


    <!-- PRODUK -->
    <div class="dropdown-mobile">
        <button onclick="toggleDropdownMobile(this)">Produk <i class="ri-arrow-down-s-line"></i></button>
        <div class="submenu-mobile">
        <a href="#"><img src="<?= base_url('img/toko.png') ?>" width="40"><div><strong>Accurate Online</strong><p>Aplikasi Bisnis Terlengkap</p></div></a>
        <a href="<?= base_url('navbar/pos') ?>"><img src="<?= base_url('img/toko.png') ?>" width="40"><div><strong>Accurate POS</strong><p>Aplikasi Kasir (POS)</p></div></a>
        <a href="#"><img src="<?= base_url('img/toko.png') ?>" width="40"><div><strong>Accurate Lite</strong><p>Aplikasi Bisnis Mobile</p></div></a>
        <a href="#"><img src="<?= base_url('img/toko.png') ?>" width="40"><div><strong>Bliss</strong><p>Aplikasi Loyalty Program</p></div></a>
        </div>
    </div>

    <!-- FITUR -->
    <div class="dropdown-mobile">
        <button onclick="toggleDropdownMobile(this)">Fitur <i class="ri-arrow-down-s-line"></i></button>
        <div class="submenu-mobile fitur-switch">
        <button onclick="toggleSubContent(this, 'fitur', 'bisnis')">Fitur Bisnis</button>
        <button onclick="toggleSubContent(this, 'fitur', 'smartlink')">Fitur SmartLink</button>

        <div class="fitur-subcontent bisnis">
            <a href="<?= base_url('navbar/faq') ?>"><i class="fi fi-rr-tags"></i> Penjualan</a>
            <a href="#"><i class="fi fi-rr-building"></i> Perusahaan</a>
            <a href="#"><i class="fi fi-rr-document"></i> Laporan Keuangan</a>
            <a href="#"><i class="fi fi-rr-wallet"></i> Kas & Bank</a>
            <a href="#"><i class="fi fi-rr-cart-shopping-fast"></i> Pembelian</a>
            <a href="#"><i class="fi fi-rr-box-open"></i> Persediaan</a>
            <a href="#"><i class="fi fi-rr-book-bookmark"></i> Buku Besar</a>
            <a href="#"><i class="fi fi-rr-bank"></i> Aset Tetap</a>
        </div>

        <div class="fitur-subcontent smartlink" style="display:none;">
            <a href="#"><i class="fi fi-rr-wallet"></i> e-Banking</a>
            <a href="#"><i class="fi fi-rr-store-alt"></i> e-Commerce</a>
            <a href="#"><i class="fi fi-rr-receipt"></i> e-Payment</a>
            <a href="#"><i class="fi fi-rr-file-invoice-dollar"></i> Smartlink Tax</a>
        </div>
        </div>
    </div>

    <!-- SOLUSI -->
    <div class="dropdown-mobile">
        <button onclick="toggleDropdownMobile(this)">Solusi <i class="ri-arrow-down-s-line"></i></button>
        <div class="submenu-mobile solusi-switch">
        <button onclick="toggleSubContent(this, 'solusi', 'retail')">Retail</button>
        <button onclick="toggleSubContent(this, 'solusi', 'fb')">F&B</button>
        <button onclick="toggleSubContent(this, 'solusi', 'jasa')">Jasa</button>
        <button onclick="toggleSubContent(this, 'solusi', 'suply')">Supply Chain</button>

        <div class="solusi-subcontent retail">
            <a href="<?= base_url('navbar/retail') ?>"><i class="fi fi-rr-medicine"></i> Apotek</a>
            <a href="#"><i class="fi fi-rr-chair-office"></i> Furniture</a>
            <a href="#"><i class="fi fi-rr-store-alt"></i> Minimarket</a>
            <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Baju/Butik</a>
            <a href="#"><i class="fi fi-rr-laptop"></i> Toko Elektronik</a>
            <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Online</a>
        </div>

        <div class="solusi-subcontent fb" style="display:none;">
            <a href="#"><i class="fi fi-rr-utensils"></i> Restoran</a>
            <a href="#"><i class="fi fi-rr-coffee"></i> Kafe</a>
            <a href="#"><i class="fi fi-rr-bread-slice"></i> Bakery</a>
        </div>

        <div class="solusi-subcontent jasa" style="display:none;">
            <a href="#"><i class="fi fi-rr-briefcase"></i> Profesional</a>
            <a href="#"><i class="fi fi-rr-basket"></i> Laundry</a>
            <a href="#"><i class="fi fi-rr-truck-side"></i> Logistik</a>
            <a href="#"><i class="fi fi-rr-print"></i> Percetakan</a>
        </div>

        <div class="solusi-subcontent suply" style="display:none;">
            <a href="#"><i class="fi fi-rr-settings"></i> Manufaktur</a>
            <a href="#"><i class="fi fi-rr-box-open"></i> Distributor</a>
        </div>
        </div>
    </div>

    <!-- HARGA -->
    <a href="#">Harga</a>

    <!-- RESOURCES -->
    <div class="dropdown-mobile">
        <button onclick="toggleDropdownMobile(this)">Resources <i class="ri-arrow-down-s-line"></i></button>
        <div class="submenu-mobile resources-switch">
        <button onclick="toggleSubContent(this, 'resources', 'partner')">Partnership</button>
        <button onclick="toggleSubContent(this, 'resources', 'insight')">Insight</button>
        <button onclick="toggleSubContent(this, 'resources', 'kegiatan')">Kegiatan</button>
        <button onclick="toggleSubContent(this, 'resources', 'campus')">BukaNota Campus</button>

        <div class="resources-subcontent partner">
            <a href="#"><i class="fi fi-rr-handshake"></i> Kerjasama</a>
            <a href="#"><i class="fi fi-rr-id-badge"></i> Partner Resmi</a>
            <a href="#"><i class="fi fi-rr-badge-percent"></i> Promo Partner</a>
        </div>

        <div class="resources-subcontent insight" style="display:none;">
            <a href="#"><i class="fi fi-rr-document"></i> Blog</a>
            <a href="#"><i class="fi fi-rr-life-ring"></i> Help & Support</a>
        </div>

        <div class="resources-subcontent kegiatan" style="display:none;">
            <a href="#"><i class="fi fi-rr-calendar"></i> Event</a>
            <a href="#"><i class="fi fi-rr-megaphone"></i> Press Release</a>
        </div>

        <div class="resources-subcontent campus" style="display:none;">
            <a href="#"><i class="fi fi-rr-headset"></i> Help Center</a>
            <a href="#"><i class="fi fi-rr-users"></i> Open Class</a>
            <a href="#"><i class="fi fi-rr-settings"></i> Implementasi</a>
            <a href="#"><i class="fi fi-rr-trophy"></i> Sertifikasi</a>
        </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="cta-group">
        <a href="#" class="cta-button login">Login</a>
        <a href="#" class="cta-button coba-gratis">Coba Gratis</a>
    </div>
</div>
    </div>

  </nav>

  <script>
    function toggleMenu() {
      var menu = document.querySelector('.menu');
      menu.classList.toggle('active');
    }

    function toggleMobileMenu() {
      var menu = document.getElementById('menuMobileWrapper');
      menu.classList.toggle('active');
    }

    function toggleDropdownMobile(button) {
      const parent = button.parentElement;
      const isOpen = parent.classList.contains('open');

      document.querySelectorAll('.dropdown-mobile').forEach(el => el.classList.remove('open'));

      if (!isOpen) {
        parent.classList.add('open');
      }
    }

    function toggleSubContent(button, group, type) {
      const wrapper = button.closest(`.${group}-switch`);

      wrapper.querySelectorAll(`.${group}-subcontent`).forEach(el => el.style.display = 'none');
      wrapper.querySelectorAll('button').forEach(btn => btn.classList.remove('active'));

      wrapper.querySelector(`.${group}-subcontent.${type}`).style.display = 'flex';
      button.classList.add('active');
    }

    document.addEventListener('click', function (e) {
      if (!e.target.closest('.dropdown-mobile')) {
        document.querySelectorAll('.dropdown-mobile').forEach(el => el.classList.remove('open'));
      }
    });

    function showContent(type, event) {
      if (event) event.preventDefault();
      document.querySelectorAll('.mega-menu[data-default="bisnis"] .mega-left a').forEach(el => el.classList.remove('active'));
      if (event) event.currentTarget.classList.add('active');

      let content = '';
      if (type === 'bisnis') {
        content = `
          <h4>Fitur Bisnis</h4>
          <p>Mendukung seluruh operasional bisnis Anda.</p>
          <div class="items">
            <a href="<?= base_url('navbar/faq') ?>"><i class="fi fi-rr-tags"></i> Penjualan</a>
            <a href="#"><i class="fi fi-rr-building"></i> Perusahaan</a>
            <a href="#"><i class="fi fi-rr-document"></i> Laporan Keuangan</a>
            <a href="#"><i class="fi fi-rr-wallet"></i> Kas & Bank</a>
            <a href="#"><i class="fi fi-rr-cart-shopping-fast"></i> Pembelian</a>
            <a href="#"><i class="fi fi-rr-box-open"></i> Persediaan</a>
            <a href="#"><i class="fi fi-rr-book-bookmark"></i> Buku Besar</a>
            <a href="#"><i class="fi fi-rr-bank"></i> Aset Tetap</a>
          </div>`;
      } else if (type === 'smartlink') {
        content = `
          <h4>Fitur SmartLink</h4>
          <p>Fitur pintar kelola keuangan bisnis.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-wallet"></i> e-Banking</a>
            <a href="#"><i class="fi fi-rr-store-alt"></i> e-Commerce</a>
            <a href="#"><i class="fi fi-rr-receipt"></i> e-Payment</a>
            <a href="#"><i class="fi fi-rr-file-invoice-dollar"></i> Smartlink Tax</a>
          </div>`;
      }

      document.getElementById('megaContent').innerHTML = content;
    }

    function showContentSolusi(type, event) {
      if (event) event.preventDefault();
      document.querySelectorAll('.mega-menu[data-default="retail"] .mega-left a').forEach(el => el.classList.remove('active'));
      if (event) event.currentTarget.classList.add('active');

      let content = '';
      if (type === 'retail') {
        content = `
          <h4>Retail</h4>
          <p>Kelola bisnis retail jadi lebih baik.</p>
          <div class="items">
            <a href="<?= base_url('navbar/retail') ?>"><i class="fi fi-rr-medicine"></i> Apotek</a>
            <a href="#"><i class="fi fi-rr-chair-office"></i> Furniture</a>
            <a href="#"><i class="fi fi-rr-store-alt"></i> Minimarket</a>
            <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Baju/Butik</a>
            <a href="#"><i class="fi fi-rr-laptop"></i> Toko Elektronik</a>
            <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Online</a>
          </div>`;
      } else if (type === 'fb') {
        content = `
          <h4>F&B</h4>
          <p>Optimalkan Bisnis F&B Secara Otomatis.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-utensils"></i> Restoran</a>
            <a href="#"><i class="fi fi-rr-coffee"></i> Kafe</a>
            <a href="#"><i class="fi fi-rr-bread-slice"></i> Bakery</a>
          </div>`;
      } else if (type === 'jasa') {
        content = `
          <h4>Jasa</h4>
          <p>Bisnis Jasa Jadi Luar Biasa.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-briefcase"></i> Profesional</a>
            <a href="#"><i class="fi fi-rr-basket"></i> Laundry</a>
            <a href="#"><i class="fi fi-rr-truck-side"></i> Logistik</a>
            <a href="#"><i class="fi fi-rr-print"></i> Percetakan</a>
          </div>`;
      } else if (type === 'suply') {
        content = `
          <h4>Supply Chain</h4>
          <p>Proses Distribusi Jadi Optimal.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-settings"></i> Manufaktur</a>
            <a href="#"><i class="fi fi-rr-box-open"></i> Distributor</a>
          </div>`;
      }

      document.getElementById('megaContentSolusi').innerHTML = content;
    }

    function showContentResources(type, event) {
      if (event) event.preventDefault();
      document.querySelectorAll('.mega-menu[data-default="partner"] .mega-left a').forEach(el => el.classList.remove('active'));
      if (event) event.currentTarget.classList.add('active');

      let content = '';
      if (type === 'partner') {
        content = `
          <h4>Partnership</h4>
          <p>Jalin kolaborasi yang mendorong inovasi dan pertumbuhan.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-handshake"></i> Kerjasama</a>
            <a href="#"><i class="fi fi-rr-id-badge"></i> Partner Resmi</a>
            <a href="#"><i class="fi fi-rr-badge-percent"></i> Promo Partner</a>
          </div>`;
      } else if (type === 'insight') {
        content = `
          <h4>Insight</h4>
          <p>Wawasan eksklusif seputar bisnis dan berbagai informasi lainnya.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-document"></i> Blog</a>
            <a href="#"><i class="fi fi-rr-life-ring"></i> Help & Support</a>
          </div>`;
      } else if (type === 'kegiatan') {
        content = `
          <h4>Kegiatan</h4>
          <p>Berbagai kegiatan yang mendukung perkembangan profesional.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-calendar"></i> Event</a>
            <a href="#"><i class="fi fi-rr-megaphone"></i> Press Release</a>
          </div>`;
      } else if (type === 'campus') {
        content = `
          <h4>Buka Nota Campus</h4>
          <p>Pusat Edukasi, Sertifikasi dan Implementasi Accurate.</p>
          <div class="items">
            <a href="#"><i class="fi fi-rr-headset"></i> Help Center</a>
            <a href="#"><i class="fi fi-rr-users"></i> Open Class</a>
            <a href="#"><i class="fi fi-rr-settings"></i> Implementasi</a>
            <a href="#"><i class="fi fi-rr-trophy"></i> Sertifikasi</a>
          </div>`;
      }

      document.getElementById('megaContentResources').innerHTML = content;
    }

    document.addEventListener('DOMContentLoaded', () => {
    let dropdownTimeout;
    document.querySelectorAll('.dropdown').forEach(dropdown => {
      dropdown.addEventListener('mouseenter', () => {
        if (window.innerWidth > 768) {
          clearTimeout(dropdownTimeout);
          dropdown.classList.add('open');
        }
      });
      dropdown.addEventListener('mouseleave', () => {
        if (window.innerWidth > 768) {
          dropdownTimeout = setTimeout(() => {
            dropdown.classList.remove('open');
          }, 200); 
        }
      });
    });

    document.querySelectorAll('.dropdown > a').forEach(link => {
      link.addEventListener('click', e => {
        if (window.innerWidth <= 768) {
          e.preventDefault();
          const parent = link.parentElement;
          toggleDropdown(parent);
        }
      });
    });

    function toggleDropdown(dropdown) {
      document.querySelectorAll('.dropdown').forEach(el => {
        if (el !== dropdown) el.classList.remove('open');
      });
      dropdown.classList.toggle('open');
    }

    document.addEventListener('click', e => {
      if (!e.target.closest('.dropdown') && !e.target.closest('.menu-mobile')) {
        document.querySelectorAll('.dropdown').forEach(el => el.classList.remove('open'));
      }
    });

    if (typeof showContent === 'function') showContent('bisnis');
    if (typeof showContentSolusi === 'function') showContentSolusi('retail');
    if (typeof showContentResources === 'function') showContentResources('partner');
  });

</script>
