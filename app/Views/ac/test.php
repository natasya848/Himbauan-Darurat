<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mega Menu Centered</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet" />

    <style>
        * { 
    box-sizing: border-box; 
}

body { 
    margin:0; 
    font-family:'Poppins', sans-serif; 
}

.navbar {
    background:#fff;
    padding:25px 0;
    position:sticky;
    top:0;
    z-index:999;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.navbar .container {
    max-width:1140px;
    margin:0 auto;
    display:flex;
    align-items:center;
    padding:0 20px;
}

.menu {
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:30px;
    position:relative;
}

.dropdown { 
    position:relative; 
}

.dropdown > a {
  display: flex;
  align-items: center;
  gap: 5px;
}

.dropdown__arrow {
  transition: transform 0.3s ease;
}

.dropdown:hover .dropdown__arrow {
  transform: rotate(180deg);
}


/* MEGA MENU muncul di tengah tiap dropdown */
.dropdown .mega-menu {
    position: fixed;
    top: 100px;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #fff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-radius: 12px;
    display: flex;
    padding: 30px;
    min-width: 900px;
    gap: 30px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
    pointer-events: auto;
}

.dropdown.open .mega-menu {
    opacity: 1;
    visibility: visible;
}


.dropdown:hover .mega-menu {
}


.mega-menu .menu-icon {
    flex: 0 0 60px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
}

.mega-menu .menu-icon img {
    max-width: 100%;
    height: auto;
}

/* Mega menu columns */
.mega-menu .column {
    flex:1;
    min-width:150px;
}
.mega-menu .column h4 {
    margin-bottom:15px;
    font-size:1rem;
    color:#015a9e;
}
.mega-menu .column a {
    display:block;
    padding:6px 0;
    color:#333;
    text-decoration:none;
    font-weight:400;
    transition:.3s;
}
.mega-menu .column a:hover {
    background: rgba(1,90,158,0.05);
    padding-left: 8px;
    color: #015a9e;
    border-radius: 4px;
}


/* Link style */
.menu a {
    text-decoration:none;
    color:#333;
    font-weight:500;
    transition:.3s;
}
.menu a:hover {
    color:#015a9e;
}

.mega-left {
    flex: 0 0 220px;
    display: flex;
    flex-direction: column;
    gap: 15px;
    border-right: 1px solid #eee;
    padding-right: 20px;
}

.mega-left a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: 0.3s;
}

.mega-left a.active,
.mega-left a:hover {
    background:rgb(201, 206, 232);
    color:rgb(55, 103, 216);
}
.mega-left img {
    width: 28px;
    height: 28px;
}

.mega-right {
    flex: 1;
}

.mega-right h4 {
    font-size: 1.2rem;
    color: #333;
    margin-bottom: 8px;
}
.mega-right p {
    font-size: 0.95rem;
    color: #666;
    margin-bottom: 20px;
}

.mega-right .items {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.mega-right .items a {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.mega-right .items a:hover {
    color:rgb(30, 50, 233);
}
.mega-right .items img {
    width: 28px;
    height: 28px;
}


/* CTA */
.cta-button {
    flex-shrink:0;
    background:#015a9e;
    color:#fff;
    padding:10px 28px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.cta-button:hover {
    background:#013f72;
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(1,90,158,0.3);
}

/* Hamburger */
.hamburger {
    display:none;
    flex-direction:column;
    cursor:pointer;
    margin-left:20px;
}

.hamburger div {
    width:26px;
    height:3px;
    background:#333;
    margin:4px 0;
}

/* Mobile */
@media (max-width:768px){
    .hamburger { display:flex; }
    .menu {
        position:absolute;
        top:65px;
        left:0;
        width:100%;
        background:#fff;
        flex-direction:column;
        align-items:flex-start;
        display:none;
        border-top:1px solid #eee;
        padding:20px;
    }
    .menu.active { display:flex; }
    .dropdown .mega-menu { 
        position:static; 
        box-shadow:none; 
        width:100%; 
        padding:0; 
        flex-direction:column;
        gap:0;
        transform:none;
    }

    .dropdown:hover .mega-menu { display:block; }
    .mega-menu .column h4 {
        padding:10px 0;
    }
    .mega-menu .column a {
        padding:8px 20px;
    }
}

    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <img src="<?= base_url('img/logo_teks_terang.png') ?>" alt="Logo" width="190" height="50" alt="Logo">
            </div>
            <div class="menu">
                <div class="dropdown">
                    <a href="#">Produk<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu">
                        <div class="menu-icon">
                        <img src="<?= base_url('img/icon_produk.png') ?>" alt="Icon Produk" width="50">
                        </div>
                        <div class="column">
                        <h4>Software</h4>
                        <a href="#">Accurate Online</a>
                        <a href="#">Accurate POS</a>
                        </div>
                        <div class="column">
                        <h4>Modul</h4>
                        <a href="#">Akuntansi</a>
                        <a href="#">Penjualan</a>
                        </div>
                        <div class="column">
                        <h4>Integrasi</h4>
                        <a href="#">API</a>
                        <a href="#">Marketplace</a>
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
                                <img src="https://via.placeholder.com/28/FF4081/fff?text=S" alt="">
                                Fitur SmartLink
                            </a>
                        </div>

                        <div class="mega-right" id="megaContent">
                            <h4>Fitur Bisnis</h4>
                            <p>Layanan cepat dan akurat untuk bisnis.</p>
                            <div class="items">
                                <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Penjualan</a>
                                <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Perusahaan</a>
                                <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Laporan Keuangan</a>
                                <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Kas & Bank</a>
                                <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Pembelian</a>
                                <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Persediaan</a>
                                <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Buku Besar</a>
                                <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Aset Tetap</a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="dropdown">
                    <a href="#">Solusi<i class="ri-arrow-down-s-line dropdown__arrow"></i></a>
                    <div class="mega-menu" data-default="retail">
                        <div class="mega-left">
                            <a href="#" class="active" onclick="showContentSolusi('retail', event)">
                                <img src="https://via.placeholder.com/28/FFC107/fff?text=B" alt="">
                                Retail
                            </a>
                            <a href="#" onclick="showContentSolusi('fb', event)">
                                <img src="https://via.placeholder.com/28/FF4081/fff?text=S" alt="">
                                F&B
                            </a>
                            <a href="#" onclick="showContentSolusi('jasa', event)">
                                <img src="https://via.placeholder.com/28/FFC107/fff?text=B" alt="">
                                Jasa
                            </a>
                            <a href="#" onclick="showContentSolusi('suply', event)">
                                <img src="https://via.placeholder.com/28/FF4081/fff?text=S" alt="">
                                Supply Chain
                            </a>
                        </div>

                        <div class="mega-right" id="megaContentSolusi">
                            <h4>Retail</h4>
                            <p>Kelola bisnis retail jadi lebih baik.</p>
                            <div class="items">
                                <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Apotek</a>
                                <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Furniture</a>
                                <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Minimarket </a>
                                <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Toko Baju/Butik</a>
                                <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Toko Elektronik</a>
                                <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Toko Online</a>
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
                                <img src="https://via.placeholder.com/28/FFC107/fff?text=B" alt="">
                                Partnership
                            </a>
                            <a href="#" onclick="showContentResources('insight', event)">
                                <img src="https://via.placeholder.com/28/FF4081/fff?text=S" alt="">
                                Insight
                            </a>
                            <a href="#" onclick="showContentResources('kegiatan', event)">
                                <img src="https://via.placeholder.com/28/FFC107/fff?text=B" alt="">
                                Kegiatan
                            </a>
                            <a href="#" onclick="showContentResources('campus', event)">
                                <img src="https://via.placeholder.com/28/FF4081/fff?text=S" alt="">
                                Buka Nota Campus
                            </a>
                        </div>

                        <div class="mega-right" id="megaContentResources">
                            <h4>Partnership</h4>
                            <p>Jalin kolaborasi yang mendorong inovasi dan pertumbuhan.</p>
                            <div class="items">
                                <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Kerjasama</a>
                                <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Partner Resmi</a>
                                <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Promo Partner </a>
                            </div>
                        </div>
                    </div>
                </div>

            <a href="#" class="cta-button">Coba Gratis</a>
            <div class="hamburger" onclick="toggleMenu()">
                <div></div><div></div><div></div>
            </div>
        </div>
    </nav>

    <script>
        function toggleMenu() {
            document.querySelector('.menu').classList.toggle('active');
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
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Penjualan</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Perusahaan</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Laporan Keuangan</a>
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Kas & Bank</a>
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Pembelian</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Persediaan</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Buku Besar</a>
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Aset Tetap</a>
                    </div>
                `;
            } else if (type === 'smartlink') {
                content = `
                    <h4>Fitur SmartLink</h4>
                    <p>Fitur pintar kelola keuangan bisnis.</p>
                    <div class="items">
                        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/3954/3954290.png" width="28" /> e-Banking</a>
                        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/2785/2785796.png" width="28" /> e-Commerce</a>
                        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/3144/3144456.png" width="28" /> e-Payment</a>
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Smartlink Tax</a>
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
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Apotek</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Furniture</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Minimarket</a>
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Toko Baju/Butik</a>
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Toko Elektronik</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Toko Online</a>
                    </div>
                `;
            } else if (type === 'fb') {
                content = `
                    <h4>F&B</h4>
                    <p>Optimalkan Bisnis F&B Secara Otomatis.</p>
                    <div class="items">
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Restoran</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Kafe</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Bakery</a>
                    </div>
                `;
            } else if (type === 'jasa') {
                content = `
                    <h4>Jasa</h4>
                    <p>Bisnis Jasa Jadi Luar Biasa.</p>
                    <div class="items">
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Profesional</a>
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Laundry</a>
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Logistik</a>
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Percetakan</a>
                    </div>
                `;
            } else if (type === 'suply') {
                content = `
                    <h4>Supply Chain</h4>
                    <p>Proses Distribusi Jadi Optimal.</p>
                    <div class="items">
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Manufraktur</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Distributor</a>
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
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Kerjasama</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Partner Resmi</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Promo Partner </a>
                    </div>
                `;
            } else if (type === 'insight') {
                content = `
                    <h4>Insight</h4>
                    <p>Wawasan ekslusif seputar bisnis dan berbagai informasi lainnya.</p>
                    <div class="items">
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Blog</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Help & Support</a>
                    </div>
                `;
            } else if (type === 'kegiatan') {
                content = `
                    <h4>Kegiatan</h4>
                    <p>Berbagai kegiatan yang mendukung perkembangan profesional.</p>
                    <div class="items">
                        <a href="#"><img src="https://via.placeholder.com/28/673AB7/fff?text=T" alt=""> Event</a>
                        <a href="#"><img src="https://via.placeholder.com/28/03A9F4/fff?text=E" alt=""> Press Release</a>
                    </div>
                `;
            } else if (type === 'campus') {
                content = `
                    <h4>Buka Nota Campus</h4>
                    <p>Pusat Edukasi, Sertifikasi dan Implementasi Accurate.</p>
                    <div class="items">
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Help Center</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Open Class</a>
                        <a href="#"><img src="https://via.placeholder.com/28/FF9800/fff?text=C" alt=""> Implementasi</a>
                        <a href="#"><img src="https://via.placeholder.com/28/9C27B0/fff?text=P" alt=""> Sertifikasi</a>
                    </div>
                `;
            }
            document.getElementById('megaContentResources').innerHTML = content;
        }

        document.querySelectorAll('.dropdown').forEach(dropdown => {
            const megaMenu = dropdown.querySelector('.mega-menu');
            if (megaMenu) {
                dropdown.addEventListener('mouseenter', () => {
                    if(megaMenu.dataset.default === "bisnis" && !megaMenu.classList.contains('loaded')) {
                        showContent('bisnis');
                        megaMenu.classList.add('loaded');
                    }
                    else if(megaMenu.dataset.default === "retail" && !megaMenu.classList.contains('loaded')) {
                        showContentSolusi('retail');
                        megaMenu.classList.add('loaded');
                    }
                    else if(megaMenu.dataset.default === "partner" && !megaMenu.classList.contains('loaded')) {
                        showContentResources('partner');
                        megaMenu.classList.add('loaded');
                    }
                });
            }
        });

        document.querySelectorAll('.dropdown').forEach(dropdown => {
    let timeout;
    dropdown.addEventListener('mouseenter', () => {
        clearTimeout(timeout);
        dropdown.classList.add('open');
    });
    dropdown.addEventListener('mouseleave', () => {
        timeout = setTimeout(() => {
            dropdown.classList.remove('open');
        }, 200); // delay supaya mouse sempat ke mega-menu
    });
});

    </script>

</body>
</html>
