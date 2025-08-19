
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mega Menu Fix</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css"> <!-- fi-rr -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css"> <!-- fi-rs -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-thin-rounded/css/uicons-thin-rounded.css"> <!-- fi-tr -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-straight/css/uicons-solid-straight.css"> <!-- fi-ss -->

    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Poppins', sans-serif; }
        .navbar { background:#fff; padding:25px 0; position:sticky; top:0; z-index:999; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
        .navbar .container { max-width:1140px; margin:0 auto; display:flex; align-items:center; padding:0 20px; }
        .menu { flex:1; display:flex; justify-content:center; align-items:center; gap:30px; position:relative; }
        .dropdown { position:relative; }
        .dropdown > a { display: flex; align-items: center; gap: 5px; }
        .dropdown__arrow { transition: transform 0.3s ease; }
        .dropdown.open > a .dropdown__arrow { transform: rotate(180deg); }
        .dropdown .mega-menu {position: fixed; top: 100px; left: 50%; transform: translate(-50%, -50%); background: #fff; box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-radius: 12px; display: flex; padding: 30px; min-width: 900px; gap: 30px; opacity: 0; visibility: hidden; transition: all 0.3s ease;
            z-index: 1000; pointer-events: none;}
        .dropdown.open .mega-menu {opacity: 1; visibility: visible; transform: translate(-50%, 0); pointer-events: auto;}
        .mega-menu.products-style {padding: 20px; display: flex; justify-content: center; }
        .mega-menu.products-style .product-grid {display: grid; grid-template-columns: repeat(2, minmax(150px, 200px)); gap: 30px; justify-items: center; }
        .mega-menu.products-style a {display: flex; align-items: center; text-decoration: none; color: #333;}
        .mega-menu.products-style a img {margin-right: 12px; border-radius: 6px;}
        .mega-menu.products-style a strong {display: block; font-weight: 600; font-size: 15px;}
        .mega-menu.products-style a p {margin: 0; font-size: 13px; color: #777;}
        .mega-left { flex: 0 0 220px; display: flex; flex-direction: column; gap: 15px; border-right: 1px solid #eee; padding-right: 20px; }
        .mega-left a { display: flex; align-items: center; gap: 10px; padding: 10px 15px; border-radius: 8px; text-decoration: none; color: #333; font-weight: 500; transition: 0.3s; }
        .mega-left a.active, .mega-left a:hover { background:rgb(201, 206, 232); color:rgb(55, 103, 216); }
        .mega-right { flex: 1; }
        .mega-right h4 { font-size: 1.2rem; color: #333; margin-bottom: 8px; }
        .mega-right p { font-size: 0.95rem; color: #666; margin-bottom: 20px; }
        .mega-right .items { display: flex; gap: 25px; flex-wrap: wrap; }
        .mega-right .items a { display: flex; align-items: center; gap: 8px; color: #333; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .mega-right .items a:hover { color:rgb(30, 50, 233); }

        .menu a { text-decoration:none; color:#333; font-weight:500; transition:.3s; }
        .menu a:hover { color:#015a9e; }

        .cta-button:hover { background:#013f72; transform:translateY(-2px); box-shadow:0 4px 12px rgba(1,90,158,0.3); }
        .cta-button {flex-shrink: 0; padding: 10px 28px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: .3s;}
        .cta-button.login {background: transparent; color: #015a9e;}
        .cta-button.login:hover {background: #015a9e; color: #fff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(1,90,158,0.3);}
        .cta-button.coba-gratis {background: #015a9e; color: #fff; border: 2px solid #015a9e;}
        .cta-button.coba-gratis:hover {background: #013f72; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(1,90,158,0.3);}
        .cta-group {display: flex; gap: 15px; margin-left: auto;}

        .hamburger { display:none; flex-direction:column; cursor:pointer; margin-left:20px; }
        .hamburger div { width:26px; height:3px; background:#333; margin:4px 0; }

        @media (max-width:768px){
            .hamburger { display:flex; }
            .menu { position:absolute; top:65px; left:0; width:100%; background:#fff; flex-direction:column; align-items:flex-start; display:none; border-top:1px solid #eee; padding:20px; }
            .menu.active { display:flex; }
            .dropdown .mega-menu { position:static; box-shadow:none; width:100%; padding:0; flex-direction:column; gap:0; transform:none; pointer-events: auto; }
            .dropdown.open .mega-menu { opacity:1; visibility:visible; }
        }

      @media (max-width:768px){
    .hamburger { display:flex; }

    .menu {
        position:absolute; top:65px; left:0; width:100%;
        background:#fff; flex-direction:column;
        align-items:flex-start; display:none;
        border-top:1px solid #eee; padding:20px;
        gap:15px;
        z-index:999;
    }
    .menu.active { display:flex; }

    .dropdown .mega-menu {
        position:static;
        box-shadow:none; width:100%;
        padding:0; flex-direction:column;
        gap:0; transform:none;
        pointer-events:auto; opacity:1; visibility:visible;
        display:none;
    }
    .dropdown.open .mega-menu { display:flex; }

    .mega-menu.products-style,
    .mega-menu[data-default],
    .mega-left, .mega-right,
    .mega-menu .items {
        flex-direction:column;
        width:100%;
        gap:10px;
        border:none;
        padding:0;
    }
    .mega-left a {
        padding:10px 0;
        border-bottom:1px solid #eee;
        width:100%;
    }

    /* Product grid jadi list */
    .mega-menu.products-style .product-grid {
        display:flex; flex-direction:column;
        gap:15px; width:100%;
    }

    /* CTA mobile show */
    .cta-group.desktop-only { display:none; }
    .cta-group.mobile-only {
        display:flex; flex-direction:column;
        gap:10px; width:100%; margin-top:15px;
    }

    /* Link nyaman dibaca */
    .menu a, .mega-left a, .mega-right a {
        width:100%;
        padding:10px 0;
        font-size:1rem;
    }

    /* Logo di tengah jika mau */
    .navbar .container { flex-wrap:wrap; justify-content:space-between; }
}

    </style>

</head>
<body>

    <nav class="navbar">
        <div class="container">
           <div class="logo">
                <a href="<?= base_url('navbar') ?>">
                    <img src="<?= base_url('img/logo_teks_terang.png') ?>" alt="Logo" width="190" height="50">
                </a>
            </div>

            <div class="menu">
                <div class="dropdown">
                    <a href="#">Produk<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu products-style">
                        <div class="product-grid">
                            <a href="#">
                            <img src="img/toko.png" alt="Accurate Online" width="40">
                            <div>
                                <strong>Accurate Online</strong>
                                <p>Aplikasi Bisnis Terlengkap</p>
                            </div>
                            </a>
                            <a href="#">
                            <img src="img/toko.png" alt="Accurate POS" width="40">
                            <div>
                                <strong>Accurate POS</strong>
                                <p>Aplikasi Kasir (POS)</p>
                            </div>
                            </a>
                            <a href="#">
                            <img src="img/toko.png" alt="Accurate Lite" width="40">
                            <div>
                                <strong>Accurate Lite</strong>
                                <p>Aplikasi Bisnis Mobile</p>
                            </div>
                            </a>
                            <a href="#">
                            <img src="img/toko.png" alt="Bliss" width="40">
                            <div>
                                <strong>Bliss</strong>
                                <p>Aplikasi Loyalty Program</p>
                            </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#">Fitur<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu" data-default="bisnis">
                        <div class="mega-left">
                            <a href="#" class="active" onclick="showContent('bisnis', event)">
                               <i class="fi fi-sr-briefcase"></i>
                                Fitur Bisnis
                            </a>
                            <a href="#" onclick="showContent('smartlink', event)">
                                <i class="fi fi-rr-link-alt"></i>
                                Fitur SmartLink
                            </a>
                        </div>

                        <div class="mega-right" id="megaContent">
                            <h4>Fitur Bisnis</h4>
                            <p>Layanan cepat dan akurat untuk bisnis.</p>
                            <div class="items">
                                <a href="<?= base_url('navbar/faq') ?>"><i class="fi fi-rr-tags"></i> Penjualan</a>
                                <a href="#"><i class="fi fi-rr-building"></i> Perusahaan</a>
                                <a href="#"><i class="fi fi-rr-document"></i> Laporan Keuangan</a>
                                <a href="#"><i class="fi fi-rr-wallet"></i> Kas & Bank</a>
                                <a href="#"><i class="fi fi-rr-cart-shopping-fast"></i> Pembelian</a>
                                <a href="#"><i class="fi fi-rr-box-open"></i> Persediaan</a>
                                <a href="#"><i class="fi fi-rr-book-bookmark"></i> Buku Besar</a>
                                <a href="#"><i class="fi fi-rr-bank"></i> Aset Tetap</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#">Solusi<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu" data-default="retail">
                        <div class="mega-left">
                            <a href="#" class="active" onclick="showContentSolusi('retail', event)">
                                <i class="fi fi-rr-store-alt"></i>
                                Retail
                            </a>
                            <a href="#" onclick="showContentSolusi('fb', event)">
                                <i class="fi fi-rr-utensils"></i>                                
                                F&B
                            </a>
                            <a href="#" onclick="showContentSolusi('jasa', event)">
                                <i class="fi fi-rr-briefcase"></i>                                
                                Jasa
                            </a>
                            <a href="#" onclick="showContentSolusi('suply', event)">
                                <i class="fi fi-rr-network"></i>
                                Supply Chain
                            </a>
                        </div>

                        <div class="mega-right" id="megaContentSolusi">
                            <h4>Retail</h4>
                            <p>Kelola bisnis retail jadi lebih baik.</p>
                            <div class="items">
                                <a href="<?= base_url('navbar/retail') ?>"><i class="fi fi-rr-medicine"></i> Apotek </a>
                                <a href="#"><i class="fi fi-rr-chair-office"></i> Furniture</a>
                                <a href="#"><i class="fi fi-rr-store-alt"></i> Minimarket</a>
                                <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Baju/Butik</a>
                                <a href="#"><i class="fi fi-rr-laptop"></i> Toko Elektronik</a>
                                <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Online</a>
                            </div>
                        </div>
                    </div>
                </div>


                <a href="#">Harga</a>

                <div class="dropdown">
                    <a href="#">Resources<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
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
                            <h4>Partnership</h4>
                            <p>Jalin kolaborasi yang mendorong inovasi dan pertumbuhan.</p>
                            <div class="items">
                                <a href="#"><i class="fi fi-rr-handshake"></i> Kerjasama</a>
                                <a href="#"><i class="fi fi-rr-id-badge"></i> Partner Resmi</a>
                                <a href="#"><i class="fi fi-rr-badge-percent"></i> Promo Partner</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-group mobile-only">
        <a href="#" class="cta-button login">Login</a>
        <a href="#" class="cta-button coba-gratis">Coba Gratis</a>
      </div>
    </div>

    <div class="cta-group desktop-only">
      <a href="#" class="cta-button login">Login</a>
      <a href="#" class="cta-button coba-gratis">Coba Gratis</a>
    </div>

            <div class="hamburger" onclick="toggleMenu()">
                <div></div><div></div><div></div>
            </div>
        </nav>

    <script>
        function toggleMenu(){document.querySelector('.menu').classList.toggle('active');}
        function showContent(type, event) {
            if(event) event.preventDefault();
            document.querySelectorAll('.mega-left a').forEach(el => el.classList.remove('active'));
            if(event) event.currentTarget.classList.add('active');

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
                    </div>
                `;
            } else if (type === 'smartlink') {
                content = `
                    <h4>Fitur SmartLink</h4>
                    <p>Fitur pintar kelola keuangan bisnis.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-wallet"></i> e-Banking</a>
                        <a href="#"><i class="fi fi-rr-store-alt"></i> e-Commerce</a>
                        <a href="#"><i class="fi fi-rr-receipt"></i> e-Payment</a>
                        <a href="#"><i class="fi fi-rr-file-invoice-dollar"></i> Smartlink Tax</a>
                    </div>
                `;
            }
            document.getElementById('megaContent').innerHTML = content;
        }

        function showContentSolusi(type, event) {
            if(event) event.preventDefault();
            document.querySelectorAll('.mega-menu[data-default="retail"] .mega-left a').forEach(el => el.classList.remove('active'));
            if(event) event.currentTarget.classList.add('active');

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
                    </div>
                `;
            } else if (type === 'fb') {
                content = `
                    <h4>F&B</h4>
                    <p>Optimalkan Bisnis F&B Secara Otomatis.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-utensils"></i> Restoran</a>
                        <a href="#"><i class="fi fi-rr-coffee"></i> Kafe</a>
                        <a href="#"><i class="fi fi-rr-bread-slice"></i> Bakery</a>
                    </div>
                `;
            } else if (type === 'jasa') {
                content = `
                    <h4>Jasa</h4>
                    <p>Bisnis Jasa Jadi Luar Biasa.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-briefcase"></i> Profesional</a>
                        <a href="#"><i class="fi fi-rr-basket"></i> Laundry</a>
                        <a href="#"><i class="fi fi-rr-truck-side"></i> Logistik</a>
                        <a href="#"><i class="fi fi-rr-print"></i> Percetakan</a>
                    </div>
                `;
            } else if (type === 'suply') {
                content = `
                    <h4>Supply Chain</h4>
                    <p>Proses Distribusi Jadi Optimal.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-settings"></i> Manufaktur</a>
                        <a href="#"><i class="fi fi-rr-box-open"></i> Distributor</a>
                    </div>
                `;
            }
            document.getElementById('megaContentSolusi').innerHTML = content;
        }


        function showContentResources(type, event) {
            if(event) event.preventDefault();
            document.querySelectorAll('.mega-menu[data-default="partner"] .mega-left a').forEach(el => el.classList.remove('active'));
            if(event) event.currentTarget.classList.add('active');

            let content = '';
            if (type === 'partner') {
                content = `
                    <h4>Partnership</h4>
                    <p>Jalin kolaborasi yang mendorong inovasi dan pertumbuhan.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-handshake"></i> Kerjasama</a>
                        <a href="#"><i class="fi fi-rr-id-badge"></i> Partner Resmi</a>
                        <a href="#"><i class="fi fi-rr-badge-percent"></i> Promo Partner</a>
                    </div>
                `;
            } else if (type === 'insight') {
                content = `
                    <h4>Insight</h4>
                    <p>Wawasan eksklusif seputar bisnis dan berbagai informasi lainnya.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-document"></i> Blog</a>
                        <a href="#"><i class="fi fi-rr-life-ring"></i> Help & Support</a>
                    </div>
                `;
            } else if (type === 'kegiatan') {
                content = `
                    <h4>Kegiatan</h4>
                    <p>Berbagai kegiatan yang mendukung perkembangan profesional.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-calendar"></i> Event</a>
                        <a href="#"><i class="fi fi-rr-megaphone"></i> Press Release</a>
                    </div>
                `;
            } else if (type === 'campus') {
                content = `
                    <h4>Buka Nota Campus</h4>
                    <p>Pusat Edukasi, Sertifikasi dan Implementasi Accurate.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-headset"></i> Help Center</a>
                        <a href="#"><i class="fi fi-rr-users"></i> Open Class</a>
                        <a href="#"><i class="fi fi-rr-settings"></i> Implementasi</a>
                        <a href="#"><i class="fi fi-rr-trophy"></i> Sertifikasi</a>
                    </div>
                `;
            }
            document.getElementById('megaContentResources').innerHTML = content;
        }

        let openDropdown=null, timeout=null;
        document.querySelectorAll('.dropdown').forEach(dropdown=>{
            const megaMenu=dropdown.querySelector('.mega-menu');
            dropdown.addEventListener('mouseenter',()=>{
                if(openDropdown && openDropdown!==dropdown){openDropdown.classList.remove('open');}
                clearTimeout(timeout);
                dropdown.classList.add('open');
                openDropdown=dropdown;
            });
            dropdown.addEventListener('mouseleave',()=>{
                timeout=setTimeout(()=>{dropdown.classList.remove('open');openDropdown=null;},200);
            });
            if(megaMenu){
                megaMenu.addEventListener('mouseenter',()=>clearTimeout(timeout));
                megaMenu.addEventListener('mouseleave',()=>timeout=setTimeout(()=>{dropdown.classList.remove('open');openDropdown=null;},200));
            }
        });
    </script>

</body>
</html>







<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mega Menu Fix</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css"> <!-- fi-rr -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css"> <!-- fi-rs -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-thin-rounded/css/uicons-thin-rounded.css"> <!-- fi-tr -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-straight/css/uicons-solid-straight.css"> <!-- fi-ss -->

    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Poppins', sans-serif; }
        .navbar { background:#fff; padding:25px 0; position:sticky; top:0; z-index:999; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
        .navbar .logo {
  flex: 1;
}
        .navbar .container { max-width:1140px; margin:0 auto; display:flex; align-items:center; padding:0 20px; }
        .menu { flex:1; display:flex; justify-content:center; align-items:center; gap:30px; position:relative; }
        .dropdown { position:relative; }
        .dropdown > a { display: flex; align-items: center; gap: 5px; }
        .dropdown__arrow { transition: transform 0.3s ease; }
        .dropdown.open > a .dropdown__arrow { transform: rotate(180deg); }
        .dropdown .mega-menu {position: fixed; top: 100px; left: 50%; transform: translate(-50%, -50%); background: #fff; box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-radius: 12px; display: flex; padding: 30px; min-width: 900px; gap: 30px; opacity: 0; visibility: hidden; transition: all 0.3s ease;
            z-index: 1000; pointer-events: none;}
        .dropdown.open .mega-menu {opacity: 1; visibility: visible; transform: translate(-50%, 0); pointer-events: auto;}
        .mega-menu.products-style {padding: 20px; display: flex; justify-content: center; }
        .mega-menu.products-style .product-grid {display: grid; grid-template-columns: repeat(2, minmax(150px, 200px)); gap: 30px; justify-items: center; }
        .mega-menu.products-style a {display: flex; align-items: center; text-decoration: none; color: #333;}
        .mega-menu.products-style a img {margin-right: 12px; border-radius: 6px;}
        .mega-menu.products-style a strong {display: block; font-weight: 600; font-size: 15px;}
        .mega-menu.products-style a p {margin: 0; font-size: 13px; color: #777;}
        .mega-left { flex: 0 0 220px; display: flex; flex-direction: column; gap: 15px; border-right: 1px solid #eee; padding-right: 20px; }
        .mega-left a { display: flex; align-items: center; gap: 10px; padding: 10px 15px; border-radius: 8px; text-decoration: none; color: #333; font-weight: 500; transition: 0.3s; }
        .mega-left a.active, .mega-left a:hover { background:rgb(201, 206, 232); color:rgb(55, 103, 216); }
        .mega-right { flex: 1; }
        .mega-right h4 { font-size: 1.2rem; color: #333; margin-bottom: 8px; }
        .mega-right p { font-size: 0.95rem; color: #666; margin-bottom: 20px; }
        .mega-right .items { display: flex; gap: 25px; flex-wrap: wrap; }
        .mega-right .items a { display: flex; align-items: center; gap: 8px; color: #333; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .mega-right .items a:hover { color:rgb(30, 50, 233); }

        .menu a { text-decoration:none; color:#333; font-weight:500; transition:.3s; }
        .menu a:hover { color:#015a9e; }

        .cta-button:hover { background:#013f72; transform:translateY(-2px); box-shadow:0 4px 12px rgba(1,90,158,0.3); }
        .cta-button {flex-shrink: 0; padding: 10px 28px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: .3s;}
        .cta-button.login {background: transparent; color: #015a9e;}
        .cta-button.login:hover {background: #015a9e; color: #fff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(1,90,158,0.3);}
        .cta-button.coba-gratis {background: #015a9e; color: #fff; border: 2px solid #015a9e;}
        .cta-button.coba-gratis:hover {background: #013f72; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(1,90,158,0.3);}
        .cta-group {display: flex; gap: 15px; margin-left: auto;}

        .hamburger { display:none; flex-direction:column; cursor:pointer; margin-left:auto; }
        .hamburger div { width:26px; height:3px; background:#333; margin:4px 0; }

        /* @media (max-width:768px){
            .hamburger { display:flex; }
            .menu { position:absolute; top:65px; left:0; width:100%; background:#fff; flex-direction:column; align-items:flex-start; display:none; border-top:1px solid #eee; padding:20px; }
            .menu.active { display:flex; }
            .dropdown .mega-menu { position:static; box-shadow:none; width:100%; padding:0; flex-direction:column; gap:0; transform:none; pointer-events: auto; }
            .dropdown.open .mega-menu { opacity:1; visibility:visible; }
        } */
@media (max-width: 768px) {
  .menu {
    padding-top: 60px;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    background: #fff;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-start;
    display: none;
    padding: 20px;
    gap: 20px;
    width: 100%;
    z-index: 10000;
    overflow-y: auto;
  }
  .menu.active { display: flex; }

  .menu .close-btn {
    align-self: flex-end;
    font-size: 28px;
    cursor: pointer;
    padding: 10px;
  }

  .menu a, .mega-left a, .mega-right a {
    width: 100%;
    padding: 12px 0;
    font-size: 1rem;
    border: none;
  }

   .cta-group.mobile-only {
    margin-top: 20px;
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .cta-group.mobile-only a {
    width: 100%;
    padding: 12px 0;
    font-size: 1rem;
  }

  .dropdown .mega-menu {
    width: 100%;
    position: static;
    box-shadow: none;
    border-radius: 0;
    padding: 0;
    transform: none;
    opacity: 1;
    visibility: visible;
    display: none; /* penting */
    flex-direction: column;
    gap: 10px;
  }

  .dropdown.open .mega-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .mega-left {
    border: none;
    padding: 0;
  }
}

/* Perbaikan hamburger supaya tidak melebar */
.hamburger div {
  width: 25px;
  height: 3px;
  background: #333;
  margin: 4px 0;
}

/* Menjaga navbar container supaya tidak terlalu nempel ke kiri-kanan */
.navbar .container {
  padding: 0 16px;
}


    </style>

</head>
<body>

    <nav class="navbar">
        <div class="container">
           <div class="logo">
                <a href="<?= base_url('navbar') ?>">
                    <img src="<?= base_url('img/logo_teks_terang.png') ?>" alt="Logo" width="190" height="50">
                </a>
            </div>


            <div class="hamburger" onclick="toggleMenu()">
                <div></div><div></div><div></div>
            </div>

            <div class="menu">

                <div class="dropdown">
                    <a href="#">Produk<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu products-style">
                        <div class="product-grid">
                            <a href="#">
                            <img src="img/toko.png" alt="Accurate Online" width="40">
                            <div>
                                <strong>Accurate Online</strong>
                                <p>Aplikasi Bisnis Terlengkap</p>
                            </div>
                            </a>
                            <a href="#">
                            <img src="img/toko.png" alt="Accurate POS" width="40">
                            <div>
                                <strong>Accurate POS</strong>
                                <p>Aplikasi Kasir (POS)</p>
                            </div>
                            </a>
                            <a href="#">
                            <img src="img/toko.png" alt="Accurate Lite" width="40">
                            <div>
                                <strong>Accurate Lite</strong>
                                <p>Aplikasi Bisnis Mobile</p>
                            </div>
                            </a>
                            <a href="#">
                            <img src="img/toko.png" alt="Bliss" width="40">
                            <div>
                                <strong>Bliss</strong>
                                <p>Aplikasi Loyalty Program</p>
                            </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#">Fitur<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu" data-default="bisnis">
                        <div class="mega-left">
                            <a href="#" class="active" onclick="showContent('bisnis', event)">
                               <i class="fi fi-sr-briefcase"></i>
                                Fitur Bisnis
                            </a>
                            <a href="#" onclick="showContent('smartlink', event)">
                                <i class="fi fi-rr-link-alt"></i>
                                Fitur SmartLink
                            </a>
                        </div>

                        <div class="mega-right" id="megaContent">
                            <h4>Fitur Bisnis</h4>
                            <p>Layanan cepat dan akurat untuk bisnis.</p>
                            <div class="items">
                                <a href="<?= base_url('navbar/faq') ?>"><i class="fi fi-rr-tags"></i> Penjualan</a>
                                <a href="#"><i class="fi fi-rr-building"></i> Perusahaan</a>
                                <a href="#"><i class="fi fi-rr-document"></i> Laporan Keuangan</a>
                                <a href="#"><i class="fi fi-rr-wallet"></i> Kas & Bank</a>
                                <a href="#"><i class="fi fi-rr-cart-shopping-fast"></i> Pembelian</a>
                                <a href="#"><i class="fi fi-rr-box-open"></i> Persediaan</a>
                                <a href="#"><i class="fi fi-rr-book-bookmark"></i> Buku Besar</a>
                                <a href="#"><i class="fi fi-rr-bank"></i> Aset Tetap</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#">Solusi<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu" data-default="retail">
                        <div class="mega-left">
                            <a href="#" class="active" onclick="showContentSolusi('retail', event)">
                                <i class="fi fi-rr-store-alt"></i>
                                Retail
                            </a>
                            <a href="#" onclick="showContentSolusi('fb', event)">
                                <i class="fi fi-rr-utensils"></i>                                
                                F&B
                            </a>
                            <a href="#" onclick="showContentSolusi('jasa', event)">
                                <i class="fi fi-rr-briefcase"></i>                                
                                Jasa
                            </a>
                            <a href="#" onclick="showContentSolusi('suply', event)">
                                <i class="fi fi-rr-network"></i>
                                Supply Chain
                            </a>
                        </div>

                        <div class="mega-right" id="megaContentSolusi">
                            <h4>Retail</h4>
                            <p>Kelola bisnis retail jadi lebih baik.</p>
                            <div class="items">
                                <a href="<?= base_url('navbar/retail') ?>"><i class="fi fi-rr-medicine"></i> Apotek </a>
                                <a href="#"><i class="fi fi-rr-chair-office"></i> Furniture</a>
                                <a href="#"><i class="fi fi-rr-store-alt"></i> Minimarket</a>
                                <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Baju/Butik</a>
                                <a href="#"><i class="fi fi-rr-laptop"></i> Toko Elektronik</a>
                                <a href="#"><i class="fi fi-rr-shopping-bag"></i> Toko Online</a>
                            </div>
                        </div>
                    </div>
                </div>


                <a href="#">Harga</a>

                <div class="dropdown">
                    <a href="#">Resources<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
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
                            <h4>Partnership</h4>
                            <p>Jalin kolaborasi yang mendorong inovasi dan pertumbuhan.</p>
                            <div class="items">
                                <a href="#"><i class="fi fi-rr-handshake"></i> Kerjasama</a>
                                <a href="#"><i class="fi fi-rr-id-badge"></i> Partner Resmi</a>
                                <a href="#"><i class="fi fi-rr-badge-percent"></i> Promo Partner</a>
                            </div>
                        </div>
                    </div>
                       <div class="cta-group mobile-only">
        <a href="#" class="cta-button login">Login</a>
        <a href="#" class="cta-button coba-gratis">Coba Gratis</a>
      </div>
                </div>

         

      <div class="cta-group desktop-only">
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
        function showContent(type, event) {
            if(event) event.preventDefault();
            document.querySelectorAll('.mega-left a').forEach(el => el.classList.remove('active'));
            if(event) event.currentTarget.classList.add('active');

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
                    </div>
                `;
            } else if (type === 'smartlink') {
                content = `
                    <h4>Fitur SmartLink</h4>
                    <p>Fitur pintar kelola keuangan bisnis.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-wallet"></i> e-Banking</a>
                        <a href="#"><i class="fi fi-rr-store-alt"></i> e-Commerce</a>
                        <a href="#"><i class="fi fi-rr-receipt"></i> e-Payment</a>
                        <a href="#"><i class="fi fi-rr-file-invoice-dollar"></i> Smartlink Tax</a>
                    </div>
                `;
            }
            document.getElementById('megaContent').innerHTML = content;
        }

        function showContentSolusi(type, event) {
            if(event) event.preventDefault();
            document.querySelectorAll('.mega-menu[data-default="retail"] .mega-left a').forEach(el => el.classList.remove('active'));
            if(event) event.currentTarget.classList.add('active');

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
                    </div>
                `;
            } else if (type === 'fb') {
                content = `
                    <h4>F&B</h4>
                    <p>Optimalkan Bisnis F&B Secara Otomatis.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-utensils"></i> Restoran</a>
                        <a href="#"><i class="fi fi-rr-coffee"></i> Kafe</a>
                        <a href="#"><i class="fi fi-rr-bread-slice"></i> Bakery</a>
                    </div>
                `;
            } else if (type === 'jasa') {
                content = `
                    <h4>Jasa</h4>
                    <p>Bisnis Jasa Jadi Luar Biasa.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-briefcase"></i> Profesional</a>
                        <a href="#"><i class="fi fi-rr-basket"></i> Laundry</a>
                        <a href="#"><i class="fi fi-rr-truck-side"></i> Logistik</a>
                        <a href="#"><i class="fi fi-rr-print"></i> Percetakan</a>
                    </div>
                `;
            } else if (type === 'suply') {
                content = `
                    <h4>Supply Chain</h4>
                    <p>Proses Distribusi Jadi Optimal.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-settings"></i> Manufaktur</a>
                        <a href="#"><i class="fi fi-rr-box-open"></i> Distributor</a>
                    </div>
                `;
            }
            document.getElementById('megaContentSolusi').innerHTML = content;
        }


        function showContentResources(type, event) {
            if(event) event.preventDefault();
            document.querySelectorAll('.mega-menu[data-default="partner"] .mega-left a').forEach(el => el.classList.remove('active'));
            if(event) event.currentTarget.classList.add('active');

            let content = '';
            if (type === 'partner') {
                content = `
                    <h4>Partnership</h4>
                    <p>Jalin kolaborasi yang mendorong inovasi dan pertumbuhan.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-handshake"></i> Kerjasama</a>
                        <a href="#"><i class="fi fi-rr-id-badge"></i> Partner Resmi</a>
                        <a href="#"><i class="fi fi-rr-badge-percent"></i> Promo Partner</a>
                    </div>
                `;
            } else if (type === 'insight') {
                content = `
                    <h4>Insight</h4>
                    <p>Wawasan eksklusif seputar bisnis dan berbagai informasi lainnya.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-document"></i> Blog</a>
                        <a href="#"><i class="fi fi-rr-life-ring"></i> Help & Support</a>
                    </div>
                `;
            } else if (type === 'kegiatan') {
                content = `
                    <h4>Kegiatan</h4>
                    <p>Berbagai kegiatan yang mendukung perkembangan profesional.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-calendar"></i> Event</a>
                        <a href="#"><i class="fi fi-rr-megaphone"></i> Press Release</a>
                    </div>
                `;
            } else if (type === 'campus') {
                content = `
                    <h4>Buka Nota Campus</h4>
                    <p>Pusat Edukasi, Sertifikasi dan Implementasi Accurate.</p>
                    <div class="items">
                        <a href="#"><i class="fi fi-rr-headset"></i> Help Center</a>
                        <a href="#"><i class="fi fi-rr-users"></i> Open Class</a>
                        <a href="#"><i class="fi fi-rr-settings"></i> Implementasi</a>
                        <a href="#"><i class="fi fi-rr-trophy"></i> Sertifikasi</a>
                    </div>
                `;
            }
            document.getElementById('megaContentResources').innerHTML = content;
        }

       let openDropdown = null, timeout = null;
  document.querySelectorAll('.dropdown').forEach(dropdown => {
    const megaMenu = dropdown.querySelector('.mega-menu');
    dropdown.addEventListener('mouseenter', () => {
      if (window.innerWidth > 768) {
        if (openDropdown && openDropdown !== dropdown) openDropdown.classList.remove('open');
        clearTimeout(timeout);
        dropdown.classList.add('open');
        openDropdown = dropdown;
      }
    });
    dropdown.addEventListener('mouseleave', () => {
      if (window.innerWidth > 768) {
        timeout = setTimeout(() => {
          dropdown.classList.remove('open');
          openDropdown = null;
        }, 200);
      }
    });

    if (megaMenu) {
      megaMenu.addEventListener('mouseenter', () => clearTimeout(timeout));
      megaMenu.addEventListener('mouseleave', () => {
        timeout = setTimeout(() => {
          dropdown.classList.remove('open');
          openDropdown = null;
        }, 200);
      });
    }
  });
 document.querySelectorAll('.dropdown > a').forEach(link => {
    link.addEventListener('click', function(e) {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        const parent = this.parentElement;
        parent.classList.toggle('open');

        // Tutup dropdown lain kalau klik dropdown lain
        document.querySelectorAll('.dropdown').forEach(el => {
          if (el !== parent) el.classList.remove('open');
        });
      }
    });
  });
    </script>

</body>
</html>