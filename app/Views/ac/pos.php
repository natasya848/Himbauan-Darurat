<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Solusi Usaha - BukaNota</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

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
        .section-atas {width: 100%; background: url("<?= base_url('img/bgpos.png') ?>") no-repeat center center fixed; min-height:550px;
            background-size: cover; background-attachment: fixed; display: flex; justify-content: center; align-items: center; text-align: center; color: #333;}
        .section-atas .container {max-width: 1000px; padding: 60px 20px 40px;}
        .section-atas h1, h2 {margin: 0; padding: 0;}
        .section-atas .judul-utama {font-size: 40px; font-weight: 700; color: #000000;}
        .section-atas .judul-sub {font-size: 38px; font-weight: 800; color: #015a9e; margin-top: 10px;}
        .section-atas .deskripsi {margin-top: 20px; font-size: 16px; max-width: 600px; line-height: 1.6; color: #555;}
        .section-atas .buttons {margin-top: 30px;}
        .section-atas .btn {display: inline-block; padding: 10px 22px; font-size: 14px; border-radius: 14px; font-weight: 600; margin: 8px; text-decoration: none; transition: 0.3s ease-in-out; 
            min-width: 150px; text-align: center; box-sizing: border-box;}
        .section-atas .btn-konsultasi {background-color: #015a9e; color: white; border: none;}
        .section-atas .btn-tanya {background-color: white; border: 2px solid #015a9e; color: #015a9e;}
        .section-atas .btn:hover {opacity: 0.9;}
        @media (max-width: 768px) {
        .section-atas {background-position: center top; background-size: cover; padding: 60px 20px;}
        .section-atas .judul-utama {font-size: 28px;}
        .section-atas .judul-sub {font-size: 24px; margin-top: 6px;}
        .section-atas .deskripsi {font-size: 14px; max-width: 90%; margin-top: 16px;}
        .section-atas .btn {font-size: 13px; padding: 10px 18px; min-width: unset; width: 100%; max-width: 220px;}
        .section-atas .buttons {display: flex; flex-direction: column; gap: 10px; align-items: center; margin-top: 24px;}}


         /* 2. SECTION-KEPERCAYAAN */
        .section-kepercayaan .logo-slider { overflow: hidden; position: relative; white-space: nowrap; margin-bottom: 30px; max-width: 1500px; margin-left: auto; margin-right: auto; }
        .section-kepercayaan .logo-track { display: inline-flex; min-width: 200%; animation: scroll-left 20s linear infinite; }
        .section-kepercayaan .logo-track.reverse { animation: scroll-right 20s linear infinite; }
        .section-kepercayaan .logo-track img { height: 60px; margin: 0 40px; vertical-align: middle; transition: filter 0.3s ease; }
        .section-kepercayaan .logo-track img:hover {filter: none; }
        @keyframes scroll-left { 0% {transform: translateX(0%);} 100% { transform: translateX(-50%);}}
        @keyframes scroll-right { 0% {transform: translateX(-50%);} 100% {transform: translateX(0%);}}

        
        /* 3. SECTION-KELOLA */
        .section-kelola .wrapper {display: flex; align-items: center; justify-content: center; gap: 3rem; max-width: 1000px; margin: 0 auto; flex-wrap: wrap; text-align: left;}
        .section-kelola .kelola-cards-container {background: white; max-width: 350px; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); padding: 2rem;
            display: grid; grid-template-columns: 1fr; gap: 1.5rem; margin: 0 auto; position: relative; z-index: 2;}
        .section-kelola h1 {text-align: center; padding: 25px 20px; margin-bottom: 5px; font-size: 2rem;}
        .section-kelola .kelola-card h3 {color: #1d4ed8; font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;}
        .section-kelola .kelola-card p {color: #555; font-size: 0.95rem; line-height: 1.5;}
        .section-kelola .hero {max-width: 500px; width: 100%; display: flex; justify-content: center; position: relative;}
        .section-kelola .hero img {width: 500px; height: auto; border-radius: 1rem;}
        .section-kelola .bubble {position: absolute; background-color: rgba(255,255,255,0.9); padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 600;
            font-size: 0.9rem; border: 2px solid; white-space: nowrap;}
        .section-kelola .bubble-blue { top: 20%; left: 10%; border-color: #1d4ed8; color: #1d4ed8; }
        .section-kelola .bubble-green { top: 65%; left: 40%; border-color: #059669; color: #059669; transform: translateX(-50%); }
        .section-kelola .bubble-red { top: 8%; right: 4%; border-color: #be123c; color: #be123c; }
        @media (max-width: 768px) {
        .section-kelola .wrapper {flex-direction: column-reverse; text-align: center; align-items: center;}
        .section-kelola .kelola-cards-container {grid-template-columns: 1fr; padding: 1.5rem; }
        .section-kelola .hero img {width: 385px; height: 260px; margin: auto;}
        .section-kelola .bubble {font-size: 0.8rem; padding: 0.4rem 0.8rem;}
        .section-kelola .bubble-blue { top: 15%; left: 8%; }
        .section-kelola h1 {font-size: 1.6rem; }}


        /* 4. SECTION-VIDIO */
        .section-video {background: #fff; padding: 60px 20px;}
        .section-video .container {max-width: 1140px; margin: 0 auto; display: flex; align-items: center; gap: 50px; flex-wrap: wrap; min-height: 400px; }
        .section-video .video-wrapper {flex: 1; text-align: center; position: relative;}
        .section-video .video-wrapper img {width: 100%; max-width: 500px; border-radius: 12px; box-shadow: 0 8px 20px rgba(1,90,158,0.1); transition: transform 0.3s ease;}
        .section-video .video-wrapper:hover img {transform: scale(1.03);}
        .section-video .play-button {position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 4rem; color: #fff; text-shadow: 0 4px 12px rgba(0,0,0,0.5); pointer-events: none;}
        .section-video .text-content {flex: 1;}
        .section-video .text-content h2 {font-size: 2.2rem; font-weight: 700; color: #015a9e; margin-bottom: 20px;}
        .section-video .text-content p {font-size: 1rem; color: #333; margin-bottom: 10px; line-height: 1.6;}
        .section-video .cta-buttonc {font-family: 'Poppins', sans-serif; font-size: 1rem; font-weight: 600; margin-top: 5px; padding: 14px 36px; border-radius: 30px; text-decoration: none;
            transition: all 0.3s ease; display: inline-block; background: #015a9e; color: #fff; border: 2px solid #015a9e; box-shadow: 0 4px 12px rgba(1,90,158,0.15);}
        .section-video .cta-buttonc:hover {background: #013f72; border-color: #013f72; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(1,90,158,0.3);}
        .section-video .video-wrapper iframe {width: 100%; height: 315px; border-radius: 12px; box-shadow: 0 8px 20px rgba(1,90,158,0.1);}
        @media (max-width: 768px) {
            .section-video .container {flex-direction: column; text-align: center; min-height: unset;}
            .section-video .text-content h2 {font-size: 1.8rem;}
            .section-video .text-content p {font-size: 1.1rem;}
            .section-video .video-wrapper iframe {height: 220px;}}

        

        /* 5. SECTION-SALES */  
        .section-sales {background: #fff; padding: 60px 20px; font-family: 'Poppins', sans-serif; color: #333; display: flex; justify-content: center;}
        .section-sales .sales-container {max-width: 900px; width: 100%; display: flex; flex-direction: column;}
        .section-sales .sales-row {display: flex; gap: 40px; align-items: flex-start; justify-content: space-between; flex-wrap: wrap;}
        .section-sales .sales-row.reverse {flex-direction: row-reverse;}
        .section-sales .sales-image,
        .section-sales .sales-text {flex: 1 1 45%; min-width: 300px;}
        .section-sales .sales-image img {width: 100%; height: auto; border-radius: 12px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);}
        .section-sales .sales-header {margin-bottom: 32px;}
        .section-sales .sales-header h1 {font-size: 28px; font-weight: 700; margin-bottom: 5px;}
        .section-sales .sales-header p {font-size: 16px; color: #555; margin: 0; margin-bottom: 2px; max-width: 700px;}
        .section-sales .sales-features h1 {font-size: 18px; font-weight: 800; margin-bottom: 0;}
        .section-sales .sales-features p {font-size: 14px; color: #555;}
        .section-sales .sales-features hr {border: none; border-top: 1px solid #333; margin: 16px 0;}
        @media (max-width: 768px) {
        .section-sales .sales-row,
        .section-sales .sales-row.reverse {flex-direction: column; text-align: left;}
        .section-sales .sales-image,
        .section-sales .sales-text {flex: 1 1 100%;}
        .section-sales .sales-header h2 {font-size: 24px;}
        .section-sales .sales-header p {font-size: 14px;}
        .section-sales .sales-features {margin-top: 24px;}}


         /* 6. SECTION-FITUR */
        .section-fitur h2 {text-align: center; padding: 25px 20px; margin-bottom: 5px;}
        .section-fitur p {max-width: 700px; margin: 0 auto 20px auto; padding: 0 15px; font-size: 16px; line-height: 1.6; color: #333;}
        .section-fitur .swiper {width: 100%; max-width: 1000px; padding-top: 50px; padding-bottom: 50px;}
        .section-fitur .swiper-slide { background: #fff; border-radius: 10px; width: 300px; height: 300px; display: flex; align-items: center; justify-content: center; 
            font-size: 22px;font-weight: bold; overflow: hidden; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);}
        .section-fitur .swiper-slide img {width: 100%; height: 100%; object-fit: cover; border-radius: 10px; display: block;}
        .section-fitur .slide-overlay { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.4)); z-index: 1;}
        .section-fitur .slide-caption {position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2; color: white;
            padding: 10px 20px; font-size: 25px; font-weight: bold; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.10); border-radius: 8px;}
        .section-fitur .vertical-icon-text {display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;}
        .section-fitur .mini-navbar {display: flex; flex-wrap: wrap; justify-content: center; margin-bottom: 10px; max-width: 900px; margin-left: auto; margin-right: auto;}
        .section-fitur .mini-navbar button {flex: 1 0 33.33%; box-sizing: border-box; text-align: center; background: none; border: none; padding: 12px 14px; font-size: 1rem;
            font-weight: bold; color: #333; border: none; border-bottom: 2px solid #ccc; cursor: pointer; transition: all 0.2s ease; min-width: 200px;}
        .section-fitur .mini-navbar button:first-child {border-left: none;}
        .section-fitur .mini-navbar button:last-child {border-right: none;}
        .section-fitur .mini-navbar button:hover {background: #f9f9f9;}
        .section-fitur .mini-navbar button.active {border-bottom: 2px solid #015a9e; color: #000;}
        .section-fitur .section-content {display: none; animation: fadeIn 0.4s ease-in-out;}
        .section-fitur .section-content.active {display: block;}
        .section-fitur .horizontal-icon-text {display: flex; align-items: center; justify-content: center; gap: 10px; padding: 0 10px; text-align: left; font-weight: 500;}
        .section-fitur .card-label {margin-top: 10px; font-size: 16px; font-weight: 500; color: #333;}
        .section-fitur .card-row {display: flex; justify-content: center; flex-wrap: wrap; row-gap: 0px; column-gap: 20px; margin: 0 auto;}
        .section-fitur .flip-container {width: 250px; height: 300px; perspective: 1000px;}
        .section-fitur .circle-icon {width: 100px;height: 100px; background-color: #015a9e; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;}
        .section-fitur .circle-icon i {color: white; font-size: 50px;}
        .section-fitur .flip-card {width: 100%; height: 100%; transition: transform 0.6s; transform-style: preserve-3d; position: relative;}
        .section-fitur .flip-container:hover .flip-card {transform: rotateY(180deg);}
        .section-fitur .card-face {position: absolute; width: 100%; height: 90%; backface-visibility: hidden; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); display: flex;
            align-items: center; justify-content: center; font-size: 17px; line-height: 1.4; text-align: left; overflow-wrap: break-word;}
        .section-fitur .card-back-content {text-align: left; margin-left: 10px; font-size: 16px; line-height: 1.6;}
        .section-fitur .card-front {background: #ffffff;}
        .section-fitur .card-back {background: #f0f0f0; transform: rotateY(180deg);}
        @keyframes fadeIn {from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); }}
        @media (min-width: 1024px) {
        .section-fitur .mini-navbar {flex-wrap: nowrap; justify-content: center;}
        .section-fitur .mini-navbar button {flex: 1 0 auto; min-width: auto;}}
        .section-fitur .fitur-pintar {padding: 30px 20px; background: #fff;}
        .section-fitur .fitur-pintar .container {max-width: 900px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; align-items: center;}
        .section-fitur .fitur-pintar h2 {margin-bottom: 20px; color: #015a9e; font-size: 1.5rem; text-align: left;}
        .section-fitur .fitur-pintar p {margin-bottom: 20px; font-size: 1.125rem; line-height: 1.6; text-align: left;}
        .section-fitur .fitur-pintar ul {list-style: disc; padding-left: 20px;}
        .section-fitur .fitur-pintar ul li {margin-bottom: 10px; font-size: 1rem;}
        .section-fitur .fitur-pintar .image-area img {width: 100%; height: auto; border-radius: 8px;}
        .section-fitur .btn-konsultasi {display: inline-block; padding: 12px 24px; background-color: transparent; border: 2px solid #015a9e; color: #015a9e; text-decoration: none;
            border-radius: 30px; font-weight: 600; font-size: 1rem; transition: all 0.3s ease;}
        .section-fitur .btn-konsultasi:hover {background-color: #015a9e; color: #fff;}


        /* 7. SECTION-BISNIS */
        .section-bisnis {width: 100%; height: 700px; background: linear-gradient(rgba(255,255,255,0.50), rgba(255,255,255,0.50)), 
            url("<?= base_url('img/result.png') ?>") no-repeat center center; background-size: cover; background-attachment: scroll; background-repeat: no-repeat;
            background-position: center; display: flex; justify-content: center; align-items: flex-start; text-align: center; overflow: hidden; padding-top: 80px;}
        .section-bisnis .container {max-width: 1000px; padding: 0 20px; z-index: 2;}
        .section-bisnis h1,
        .section-bisnis p {margin-top: 0;}
        .section-bisnis h1 {font-size: 40px; font-weight: 700; color: #000; margin-bottom: 12px;}
        .section-bisnis p {font-size: 18px; color: #333; max-width: 600px; margin: 0 auto 20px; line-height: 1.6;}
        .section-bisnis .cta-container {display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; margin-top: 24px;}
        .section-bisnis .cta-buttonc, .cta-button {font-family: 'Poppins', sans-serif; font-size: 1rem; font-weight: 600; padding: 14px 36px; border-radius: 30px;
            text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(1,90,158,0.15);}
        .section-bisnis .cta-buttonc {background: #015a9e; color: #fff; border: 2px solid #015a9e;}
        .section-bisnis .cta-buttonc:hover {background: #013f72; border-color: #013f72; transform: translateY(-3px);}
        .section-bisnis .cta-button {background: transparent; color: #015a9e; border: 2px solid #015a9e;}
        .section-bisnis .cta-button:hover {background: rgba(1,90,158,0.1); transform: translateY(-3px);}
        @media (max-width: 768px) {
        .section-bisnis {height: auto; background-size: cover; padding: 40px 20px;}
        .section-bisnis h1 {font-size: 28px;}
        .section-bisnis p {font-size: 16px;}
        .section-bisnis .cta-container {flex-direction: column; gap: 12px;}
        .section-bisnis .cta-buttonc, .cta-button {width: 100%; max-width: 220px; font-size: 14px;}}


        /* 8. SECTION-HARDWARE */
         .section-hardware .hardware-section {display: flex; flex-wrap: wrap; background-color: #efefef; border-radius: 20px; overflow: hidden; max-width: 1200px; 
            margin: 40px auto; padding: 20px; min-height: 400px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);}
        .section-hardware .hardware-text {flex: 1; background-color: #efefef; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; 
            padding: 40px; animation: fadeIn 1s ease-in forwards;}
        .section-hardware .hardware-text h2 {font-size: 28px; font-weight: 700; margin-bottom: 20px;}
        .section-hardware .hardware-text p {font-size: 16px; color: #555; margin-bottom: 30px;}
        .section-hardware .hardware-text a {display: inline-block; padding: 12px 24px; border: 2px solid #000; border-radius: 10px; text-decoration: none; color: #000; 
            font-weight: 600; transition: background-color 0.3s;}
        .section-hardware .hardware-text a:hover {background-color: #000; color: #fff;}
        .section-hardware .hardware-image {flex: 1; min-width: 300px; animation: slideInRight 1s ease-out forwards;}
        .section-hardware .hardware-image img {width: 100%; height: 100%; object-fit: cover; display: block;}
        @keyframes slideInRight {
        0% {transform: translateX(100%); opacity: 0;}
        100% {transform: translateX(0); opacity: 1;}}
        @keyframes fadeIn {
        0% {opacity: 0; transform: translateY(20px);}
        100% {opacity: 1; transform: translateY(0);}}
        @media (max-width: 768px) {
            .section-hardware .hardware-section {flex-direction: column; margin: 20px;}
            .section-hardware .hardware-text {align-items: center; text-align: center;}
            .section-hardware .hardware-image {animation: slideInRightMobile 1s ease-out forwards;}
        @keyframes slideInRightMobile {
            0% {transform: translateY(100%); opacity: 0;}
            100% {transform: translateY(0); opacity: 1;}}}


        /* 9. SECTION-TESTI */
        .section-testi .testimoni {padding: 60px 0; background: #f9f9f9; text-align: center;}
        .section-testi .testimoni h2 {font-size: 1.8rem; margin-bottom: 40px; color:rgb(14, 13, 13);}
        .section-testi .testiSwiper {position: relative; max-width: 1000px; margin: auto;}
        .section-testi .swiper-slide {display: flex; justify-content: center;}
        .section-testi .testi-card {background: #fff; border-radius: 10px; padding: 40px; display: flex; flex-direction: row; align-items: center; text-align: left;
            gap: 30px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); width: 100%; max-width: 900px;}
        .section-testi .testi-photo {width: 220px; height: 280px; object-fit: cover; border-radius: 10px; flex-shrink: 0;}
        .section-testi .testi-text {display: flex; flex-direction: column; justify-content: center; flex: 1;}
        .section-testi .logo-kecil {width: 50px; height: 50px; object-fit: cover; border-radius: 10%; margin-bottom: 10px;}
        .section-testi .quote {font-style: italic; font-size: 1rem; margin-bottom: 15px; color: #333;}
        .section-testi .testi-text h4 {margin: 0; font-size: 1.1rem; color: #015a9e;}
        .section-testi .testi-text span {font-size: 0.9rem; color: #777;}
        .section-testi .swiper-button-prev, .section-testi .swiper-button-next {position: absolute; top: 50%; transform: translateY(-50%); width: 36px; height: 36px;
            border-radius: 50%; font-weight: bold; opacity: 0; visibility: hidden; transition: all 0.3s ease; z-index: 10;}
        .section-testi .swiper-button-prev { left: 10px; }
        .section-testi .swiper-button-next { right: 10px; }
        .section-testi .testiSwiper:hover .swiper-button-prev, .section-testi .testiSwiper:hover .swiper-button-next {opacity: 1; visibility: visible;}
        .section-testi .swiper-button-prev::after,
        .section-testi .swiper-button-next::after {font-weight: bold; font-size: 16px; }
        @media (max-width: 768px) {
        .section-testi .testi-card {flex-direction: column; text-align: center; padding: 20px;}
        .section-testi .testi-photo {width: 100%; height: auto; max-height: 300px;}
        .section-testi .testi-text {align-items: center;}
        .section-testi .swiper-button-prev, .section-testi .swiper-button-next {display: none;}}
        .section-testi .testi-footer {display: flex; justify-content: space-between; align-items: center; gap: 10px; width: 100%; flex-wrap: wrap; margin-top: 10px;}
        .section-testi .testi-footer .info {display: flex; flex-direction: column;}
        .section-testi .btn-lihat-video {background-color: #015a9e; color: #fff; padding: 6px 14px; font-size: 0.85rem; font-weight: 500; border-radius: 6px; text-decoration: none;
            transition: background-color 0.3s ease; white-space: nowrap;}
        .section-testi .btn-lihat-video:hover {background-color: #013d6b;}


        /* 10. SECTION-MASALAH */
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
        

        /* 11. SECTION-FOOTER */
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
            <h1 class="judul-utama">Kelola Bisnis Lebih Mudah,</h1>
            <h2 class="judul-sub">Pakai BukaNota POS!</h2>
            <p class="deskripsi">
            Tingkatkan efisiensi transaksi dengan sistem kasir modern berbasis cloud. Mudah dipakai, lengkap, dan aman untuk bisnis Anda.
            </p>

            <div class="buttons">
            <a href="<?= base_url('/konsultasi') ?>" class="btn btn-konsultasi">Gratis Konsultasi</a>
            <a href="<?= base_url('/landingcontroller/tanya') ?>" class="btn btn-tanya">Tanya-Tanya Dulu</a>
            </div>
        </div>
    </section>


    <section class="section-kepercayaan" >
        <h2 style="font-size:16px; font-weight:400; text-align:center; margin-top:60px; margin-bottom:50px;"
            data-aos="fade-up" data-aos-delay="100" data-aos-duration="1200">
            Dipercaya oleh lebih dari 110,000 UKM hingga perusahaan
        </h2>

        <div class="logo-slider" data-aos="fade-left" data-aos-delay="200" data-aos-duration="1200">
            <div class="logo-track">
                <img src="<?= base_url('img/logo1.jpg') ?>" alt="Logo 1">
                <img src="<?= base_url('img/logo2.jpg') ?>" alt="Logo 2">
                <img src="<?= base_url('img/logo3.jpg') ?>" alt="Logo 3">
                <img src="<?= base_url('img/logo4.jpg') ?>" alt="Logo 4">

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


    <section class="section-kelola">
        <h1>Kami Membantu Bisnis Berkembang</h1>
        <div class="wrapper">
            
            <div class="kelola-cards-container" data-aos="fade-right">
            <div class="kelola-card">
                <h3>Fleksibel</h3>
                <p>Dapat menyesuaikan kebutuhan berbagai jenis industri.</p>
            </div>
            <div class="kelola-card">
                <h3>Lengkap</h3>
                <p>Satu aplikasi untuk seluruh fitur yang Anda perlukan.</p>
            </div>
            <div class="kelola-card">
                <h3>Kompetitif</h3>
                <p>Software bisnis dengan harga berbanding fitur terbaik.</p>
            </div>
            </div>

            <div class="hero" data-aos="fade-left">
            <img src="<?= base_url('img/yap.jpeg') ?>" alt="Background">
            <div class="bubble bubble-blue">Fitur Lengkap</div>
            <div class="bubble bubble-green">Cocok Untuk Bisnis</div>
            <div class="bubble bubble-red">200+ Laporan</div>
            </div>
        </div>
    </section>

    <section class="section-video">
        <div class="container">
            <div class="video-wrapper">
                <iframe 
                    src="https://www.youtube.com/embed/UYmvFzDuO5k" 
                    title="YouTube video" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
            <div class="text-content">
                <h2>Solusi Modern untuk Optimalkan Bisnis Anda</h2>
                <p>
                Proses jualan, kelola stok, dan lihat laporan laba/rugi lebih mudah dengan Aplikasi Buka Nota Supermarker.
                </p>
                <a href="https://wa.me/628XXXXXXXXXX" class="cta-buttonc">Gratis Konsultasi</a>
            </div>
        </div>
    </section>


    <section class="section-sales">
        <div class="sales-container">
            <div class="sales-header">
                    <h1>Proses Penjualan Lebih Dinamis</h1>
                    <p>Lakukan penjualan dalam keadaan apa pun, baik di meja kasir ataupun langsung di depan pelanggan Anda.</p>
                    </div>
                <div class="sales-row">
                <div class="sales-image">
                    <img src="<?= base_url('img/kasir.png') ?>" alt="Optimalkan Penjualan">
                </div>

                <div class="sales-text">
                    <div class="sales-features">
                    <div>
                        <h1>Aplikasi Kasir Online & Offline</h1>
                        <p>Fleksibel dan handal dalam berbagai situasi,</p>
                        <p>terutama saat koneksi internet tidak stabil.</p>
                    </div>
                    <hr>
                    <div>
                        <h1>Multidevice</h1>
                        <p>Terima pesanan tanpa harus di depan kasir.</p>
                        <p>Pelanggan nyaman tanpa antrian panjang.</p>
                    </div>
                    <hr>
                    <div>
                        <h1>Tunai & Kredit</h1>
                        <p>Terima pembayaran tunai ataupun secara kredit</p>
                        <p>dapat dilakukan dengan mudah.</p>
                    </div>
                    <hr>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-fitur">
        <h2 data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">Memudahkan Operasional Bisnis Anda</h2>

        <div class="mini-navbar" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1200">
            <button class="nav-btn active" onclick="showSection('pos')">Pembayaran QRIS</button>
            <button class="nav-btn" onclick="showSection('keamanan')">Food Delivery Services</button>
            <button class="nav-btn" onclick="showSection('promosi')">Mitra Outlet/Cabang</button>
        </div>

        <div id="pos" class="section-content active">
            <section class="fitur-pintar">
                <div class="container" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1200">
                    <div class="text-area">
                        <h2>Lebih Cepat dan Aman</h2>
                            <p><i class="material-icons">check</i> Proses pembayaran lebih cepat dan kurangi panjangnya antrian pelanggan.</p>
                            <p><i class="material-icons">check</i> Beragam pilihan metode pembayaran dari e-wallet dan mobile banking via QRIS.</p>
                            <p><i class="material-icons">check</i> Transaksi lebih aman dengan Dynamic QRIS.</p>
                                <a href="#konsultasi" class="btn-konsultasi">Fitur Selengkapnya</a>
                    </div>
                    <div class="image-area">
                    <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                    </div>
                </div>
            </section>
        </div>  

        <div id="keamanan" class="section-content">
            <section class="fitur-pintar">
                <div class="container">
                    <div class="text-area">
                        <h2>Solusi Pemesanan F&B Online</h2>
                            <p><i class="material-icons">check</i> Kategorikan pesanan berdasarkan tipe penjualan, seperti dine in, take away, GoFood, dan lainnya.</p>
                            <p><i class="material-icons">check</i> Atur harga dan biaya lainnya sesuai tipe penjualan untuk menghindari kerugian penjualan.</p>
                            <p><i class="material-icons">check</i> Terima order dari beragam aplikasi pemesanan online langsung di dalam Accurate POS (coming soon).</p>
                            <a href="#konsultasi" class="btn-konsultasi">Fitur Selengkapnya</a>
                    </div>
                    <div class="image-area">
                    <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                    </div>
                </div>
            </section>
        </div>  

        <div id="promosi" class="section-content">
            <section class="fitur-pintar">
                <div class="container">
                    <div class="text-area">
                        <h2>Kemudahan Pengelolaan Cabang</h2>
                            <p><i class="material-icons">check</i> Lihat laporan per cabang ataupun laporan seluruh cabang secara instan.</p>
                            <p><i class="material-icons">check</i> Atur hak akses pengguna ke masing-masing cabang sesuai kebutuhan Anda.</p>
                            <p><i class="material-icons">check</i> Kelola stok barang per cabang untuk perhitungan persediaan yang lebih akurat.</p>
                            <a href="#konsultasi" class="btn-konsultasi">Fitur Selengkapnya</a>
                    </div>
                    <div class="image-area">
                    <img src="<?= base_url('img/pb.jpg') ?>" alt="Fitur">
                    </div>
                </div>
            </section>
        </div>  
    </section>


    <section class="section-bisnis">
        <div class="container">
            <div class="content-wrapper">
            <h1>Semua yang Bisnis Anda Butuhkan,</h1>
            <p>Ada di Aplikasi Kasir BukaNota Supermarket</p>
            <div class="cta-container">
                <a href="<?= base_url('harga') ?>" class="cta-buttonc">Gratis Konsultasi</a>
                <a href="<?= base_url('kontak') ?>" class="cta-button cta-button-transparent">Tanya-Tanya Dulu</a>
            </div>
            </div>
        </div>
    </section>


    <section class="section-hardware"> 
        <div class="hardware-section">
            <div class="hardware-text">
            <h2>Lebih Baik dengan Hardware Pilihan</h2>
            <p>Proses transaksi lebih optimal dengan berbagai perangkat yang sudah teruji keandalannya.</p>
            <a href="#">Lihat Pilihan Hardware</a>
            </div>
            <div class="hardware-image">
            <img src="<?= base_url('img/hardware.jpeg') ?>" alt="Hardware Accurate">
            </div>
        </div>
    </section>


    <section class="section-testi"> 
        <section class="testimoni">
          <h5 style="text-align: center; font-weight: bold; color: #015a9e; margin-bottom: 4px;" data-aos="fade-up" data-aos-delay="1050" data-aos-duration="1200">Testimoni Buka Nota</h5>
        <h2 data-aos="fade-up" data-aos-delay="1050" data-aos-duration="1200">Bagaimana Pendapat Mereka Tentang Kami</h2>

        <div class="swiper testiSwiper">
            <div class="swiper-wrapper">

            <div class="swiper-slide">
                <div class="testi-card">
                <img class="testi-photo" src="<?= base_url('img/oooow.jpg') ?>" alt="User 1" data-aos="fade-left" data-aos-delay="1050" data-aos-duration="1200">
                <div class="testi-text" data-aos="fade-left" data-aos-delay="1050" data-aos-duration="1200">
                    <img class="logo-kecil" src="<?= base_url('img/logo1.jpg') ?>" alt="Logo 1">
                    <p class="quote">“Accurate Online sangat mudah digunakan, jadi proses training sangat cepat dan direkomendasikan untuk umkm yang mungkin belum ada staf khusus accounting. Simple, efisien, reliable, up to date sangat direkomendasikan untuk umkm.”</p>
                    <div class="testi-footer">
                    <div class="info">
                        <h4>Vancelia Wiradjaja</h4>
                        <span>Director of Xing Fu Tang Indonesia</span>
                    </div>
                    <a href="https://www.youtube.com/watch?v=your-video-id" class="btn-lihat-video" target="_blank">Lihat Video</a>
                    </div>

                </div>
                </div>
            </div>

            <div class="swiper-slide">
                <div class="testi-card">
                <img class="testi-photo" src="<?= base_url('img/haha.jpg') ?>" alt="User 2" data-aos="fade-left" data-aos-delay="1450" data-aos-duration="1200">
                <div class="testi-text" data-aos="fade-left" data-aos-delay="1500" data-aos-duration="1200">
                    <img class="logo-kecil" src="<?= base_url('img/logo2.jpg') ?>" alt="Logo 2">
                    <p class="quote">“Pembuatan laporan laba rugi dan laporan stok bisa tersaji hanya dengan dua langkah saja semua laporan dapat terlihat dengan baik. Widget yang bisa dikustomisasi menjadi favorit jadi semua alur bisnis bisa terlihat dari satu dashboard.”</p>
                    <div class="testi-footer">
                    <div class="info">
                    <h4>Edison</h4>
                    <span>Account Manager of Holika Holika</span>
                    </div>
                    <a href="https://www.youtube.com/watch?v=your-video-id" class="btn-lihat-video" target="_blank">Lihat Video</a>
                    </div>

                </div>
                </div>
            </div>

            </div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div>
        </div>
        </section>
    </section>

    <section class="section-masalah">
        <div class="container" id="ctaContainer">
            <div class="content-wrapper">
                <h1>Mau Bisnis Lancar dan #lebihbaik?</h1>
                <p>Diskusikan kebutuhan bisnis Anda sekarang dan mulai jalankan bisnis lebih mudah bersama Buka Nota.</p>
                <div class="cta-container">
                    <a href="<?= base_url('harga') ?>" class="cta-buttonc">Gratis Konsultasi</a>
                    <a href="<?= base_url('kontak') ?>" class="cta-button cta-button-transparent">Tanya-Tanya Dulu</a>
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
    document.querySelectorAll('.solution-tabs div').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.solution-tabs div').forEach(d => d.classList.remove('active'));
            this.classList.add('active');
            document.querySelectorAll('.solution-content').forEach(c => {
                c.classList.remove('active');
                c.style.right = '100%';
            });
            const target = document.getElementById(this.getAttribute('data-target'));
            target.classList.add('active');
            target.style.right = '0';
        });
    });
    </script>

    <script>
        function showSection(id) {
        const contents = document.querySelectorAll('.section-content');
        const buttons = document.querySelectorAll('.nav-btn');

        contents.forEach(c => c.classList.remove('active'));
        buttons.forEach(b => b.classList.remove('active'));

        document.getElementById(id).classList.add('active');
        event.target.classList.add('active');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
        });
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    window.addEventListener('load', function () {
    new Swiper(".section-testi .testiSwiper", {
        loop: true,
        autoplay: {
        delay: 5000,
        disableOnInteraction: false,
        },
        pagination: {
        el: ".section-testi .swiper-pagination",
        clickable: true,
        },
        navigation: {
        nextEl: ".section-testi .swiper-button-next",
        prevEl: ".section-testi .swiper-button-prev",
        },
    });
    });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 1200, 
        easing: 'ease-in-out',
        once: true, 
        offset: 100, 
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
