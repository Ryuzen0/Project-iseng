<?php
session_start();

if (!isset($_SESSION["login"])) {
	header("Location: login.php");
	exit;
}
// Koneksi ke database
require 'function.php';

$carousel = query(" SELECT * FROM carousel");
$product = query(" SELECT * FROM product");

?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/halaman_utama.css">

  <!-- Link Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Freeman&family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&family=PT+Sans+Narrow:wght@400;700&family=Poetsen+One&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Freeman&family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&family=Poetsen+One&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <!-- Akhir link font -->
  <link rel="stylesheet" href="icon/css/all.min.css">
  <!-- Link AOS -->
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <!-- Akhir Link AOS -->
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <title>KiraKira store</title>
  <style>
    #kartu {
      background-image: linear-gradient(rgb(139, 138, 138), white);
      border: none;
      border-radius: 19px;
    }

    .carousel-inner img {
      background-repeat: no-repeat;
      background-size: cover;
    }
  </style>

<body class="body" style="background-image: url(img/pattern/18410.jpg)">
  <!-- Navbar -->
  <nav class="navbar sticky-top navbar-expand-lg shadow navbar-light bg-light py-3" id="navbar1">
    <div class="container">
      <a class="namalabel navbar-brand fs-5" id="navbar2" style="letter-spacing: 2px;" href="#contact">
        <li class="firstname fw-bold" style="color: #001F3F">KiraKira</li>
        <li class="middlename">Store</li>
        <li class="lastname"></li>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="link collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto fs-6">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="products.php">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin keluar?');">Logout</a>
          </li>
          <?php if ($_SESSION['username'] == 'superadmin') : ?>
          <li class="nav-item">
            <a class="nav-link" href="admin.php">Admin</a>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Akhir navbar -->

  <!-- Awal Image utama  -->
  <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="img/1727944541-d9f6f03303a6361b2cfa9a9312b8eb82.webp" class="d-block w-100" alt="..." height="900px" style="object-fit: cover; border-radius: 50px;">
        <div class="carousel-caption d-none d-md-block">
          <h1>Comics</h1>
          <p>Terdapat komik baru setiap harinya</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/gamma1-sm.jpg" class="d-block w-100" alt="..." height="900px" style="object-fit: cover; border-radius: 50px;">
        <div class="carousel-caption d-none d-md-block">
          <h1>Action Figure</h1>
          <p>Menjual berbagai action figure berkualitas</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/Volks-Store-Anime-Goods.jpg" class="d-block w-100" alt="..." height="900px" style="object-fit: cover; border-radius: 50px;">
        <div class="carousel-caption d-none d-md-block">
          <h1>Keychain</h1>
          <p>Keychain dengan kualitas yang bagus dan jernih</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- Akhir image utama -->
  <div class="kontainer container text-center rounded-pill text-dark w-50 mb-4">
    <p class="fw-bold">KIRAKIRA STORE</p>
    <h3 class="m-0 fw-bold">Products</h3>
  </div>
  <!-- Awal kartu -->
  <div class="container">
    <p class="m-0 fs-5 text-center">
      <a href="products.php">All</a>
    </p>
  </div>
  <!-- Card Large screen -->
  <div id="carouselExampleControls" class="large carousel px-5 slide d-none d-sm-block m-auto" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="cards-wrapper">
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[0]["img_product"] ?>" alt="<?= $product[0]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"> <?= $product[0]["card_title"] ?> </h4>
              <p class="card-text"><?= $product[0]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[0]["harga_product"] ?></p>
            </div>
          </div>
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[1]["img_product"] ?>" alt="<?= $product[1]["card_title"] ?>" style="border-radius: 1em 1em 0 0;" width="450px" height="450px">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[1]["card_title"] ?></h4>
              <p class="card-text"><?= $product[1]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[1]["harga_product"] ?></p>
            </div>
          </div>
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[2]["img_product"] ?>" alt="<?= $product[2]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[2]["card_title"] ?></h4>
              <p class="card-text"><?= $product[2]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[2]["harga_product"] ?></p>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="cards-wrapper">
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[3]["img_product"] ?>" alt="<?= $product[3]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[3]["card_title"] ?></h4>
              <p class="card-text"><?= $product[3]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[3]["harga_product"] ?></p>
            </div>
          </div>
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[4]["img_product"] ?>" alt="<?= $product[4]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[4]["card_title"] ?></h4>
              <p class="card-text"><?= $product[4]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[4]["harga_product"] ?></p>
            </div>
          </div>
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[5]["img_product"] ?>" alt="<?= $product[5]["card_title"] ?>" style="border-radius: 1em 1em 0 0;" width="">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[5]["card_title"] ?></h4>
              <p class="card-text"><?= $product[5]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[5]["harga_product"] ?></p>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="cards-wrapper">
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[6]["img_product"] ?>" alt="<?= $product[6]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[6]["card_title"] ?></h4>
              <p class="card-text"><?= $product[6]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[6]["harga_product"] ?></p>
            </div>
          </div>
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[7]["img_product"] ?>" alt="<?= $product[7]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[7]["card_title"] ?></h4>
              <p class="card-text"><?= $product[7]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[7]["harga_product"] ?></p>
            </div>
          </div>
          <div class="card text-center" style="border-radius: 1em;">
            <div class="image-wrapper">
              <img src="img/product-otaku/<?= $product[8]["img_product"] ?>" alt="<?= $product[8]["card_title"] ?>" style="border-radius: 1em 1em 0 0;">
            </div>
            <div class="card-body">
              <h4 class="card-title"><?= $product[8]["card_title"] ?></h4>
              <p class="card-text"><?= $product[8]["deskripsi"] ?></p>
              <a href="#" class="btn btn-primary">Selengkapnya</a>
              <p class="mt-3 mb-0 fw-semibold"><?= $product[8]["harga_product"] ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" style="background-color: gray; width: 5vh;" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" style="background-color: gray; width: 5vh;" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- Akhir Card Large screen -->

  <!-- Card small screen -->
  <div id="carouselExampleControlsSmallScreen" class="small carousel carousel-dark slide d-sm-none m-auto" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[0]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"> <?= $product[0]["card_title"] ?> </h5>
            <p class="card-text"> <?= $product[0]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"> <?= $product[0]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[1]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"> <?= $product[1]["card_title"] ?></h5>
            <p class="card-text"> <?= $product[1]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"> <?= $product[1]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[2]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"> <?= $product[2]["card_title"] ?></h5>
            <p class="card-text"> <?= $product[2]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"> <?= $product[2]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[3]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"> <?= $product[3]["card_title"] ?></h5>
            <p class="card-text"> <?= $product[3]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"> <?= $product[3]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[4]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $product[4]["card_title"] ?></h5>
            <p class="card-text"><?= $product[4]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"><?= $product[4]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[5]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $product[5]["card_title"] ?></h5>
            <p class="card-text"><?= $product[5]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"><?= $product[5]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[6]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $product[6]["card_title"] ?></h5>
            <p class="card-text"><?= $product[6]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"><?= $product[6]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[7]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $product[7]["card_title"] ?></h5>
            <p class="card-text"><?= $product[7]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"><?= $product[7]["harga_product"] ?></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="card m-3 text-center" style="border-radius: 1em;">
          <div class="image-wrapper">
            <img src="img/product-otaku/<?= $product[8]["img_product"] ?>" alt="..." style="border-radius: 1em 1em 0 0;">
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $product[8]["card_title"] ?></h5>
            <p class="card-text"><?= $product[8]["deskripsi"] ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3"><?= $product[8]["harga_product"] ?></p>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" style="background-color: gray; width: 5vh;" type="button" data-bs-target="#carouselExampleControlsSmallScreen" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" style="background-color: gray; width: 5vh;" type="button" data-bs-target="#carouselExampleControlsSmallScreen" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- Akhir Card Small screen -->

  <!-- Akhir kartu -->

  <!-- About -->
  <section class="about mt-5 mb-5">
    <div class="container">
      <div class="row text-center">
        <div class="col">
          <h2 style="font-family:PT Sans Narrow,sans-serif;" class="fw-bold">About Us</h2>
        </div>
      </div>
      <div class="row fs-5 text-center mt-2">
        <div class="col" data-aos="fade-up" data-aos-duration="1500">
          <p style="font-family: times new roman, sans-serif;" class="fw-normal">KiraKira Store adalah surga bagi para pecinta budaya pop Jepang, khususnya penggemar anime dan manga! Kami menghadirkan berbagai koleksi barang-barang eksklusif bertema anime — mulai dari action figure premium, komik Jepang original, gantungan kunci lucu, hingga merchandise limited edition langsung dari Jepang.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- Akhir About -->

  <!-- Footer -->
  <footer class="footer-distributed">
    <div class="footer-left">
      <h3><span style="color:red;">KiraKira </span>Store</h3>

      <p class="footer-links">
        <a href="index.php">Home</a>
        |
        <a href="products.php">Products</a>
        |
        <a href="contact.php">Contact</a>
        |
        <a href="about.php">About Us</a>
        |
        <a href="logout.php">Logout</a>
      </p>

      <p class="footer-company-name">Copyright © 2025 <strong>KiraKira Store</strong>
        All rights reserved</p>
    </div>
    <div class="footer-center">
      <div>
        <i class="fa-solid fa-location-dot"></i>
        <p>Harapan indah</p>
      </div>
      <div>
        <i class="fa-solid fa-address-book"></i>
        <p>0812 3456 7890</p>
      </div>
      <div>
        <i class="fa-solid fa-envelope"></i>
        <p><a href="mailto:kirakirastore@gmail.com?subject=Tanya%20Produk">kirakirastore@gmail.com</a></p>
      </div>
    </div>
    <div class="footer-right">
      <p class="footer-company-about">
        <span>About the store</span>
        <strong>KiraKira Store</strong> adalah sebuah toko yang menjual banyak jenis
        barang barang anime,dengan harga murah dan bahan yang berkualitas.
      </p>
      <div class="footer-icons">
        <a href="#" target="_blank"><i class="fa-brands fa-facebook"></i></i></a>
      </div>
    </div>
  </footer>
  <!-- Akhir Footer -->

  <!-- File GSAP -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Flip.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Observer.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollToPlugin.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Draggable.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/MotionPathPlugin.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/EaselPlugin.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/PixiPlugin.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/TextPlugin.min.js"></script>
  <script>
    // Plugin
    gsap.registerPlugin(TextPlugin)
    // Akhir Plugin
    gsap.to('.selamat', {
      duration: 1.5,
      text: "Selamat Datang Di",
      ease: "none",
    });
    gsap.to('.batara', {
      duration: 1,
      delay: 1.5,
      text: "Batara",
      ease: "none"
    });
    gsap.to('.panel', {
      duration: 1.5,
      delay: 2.5,
      text: "Panel Market",
      ease: "none",
    });
    gsap.to('.jasa', {
      duration: 1.5,
      delay: 4,
      text: "Jasa Pembuatan Panel",
      ease: "none",
    });
  </script>
  <!-- Akhir FIle GSAP -->
  <!-- RoughEase, ExpoScaleEase and SlowMo are all included in the EasePack file -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/EasePack.min.js"></script>
  <!-- Akhir File GSAP -->
  <!-- File AOS -->
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true,
    });
  </script>
  <!-- Akhir File AOS -->
  <!-- File Js Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <!-- End file js bootstrap -->
</body>

</html>