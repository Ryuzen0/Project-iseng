<?php
session_start();

if (!isset($_SESSION["login"])) {
  header("Location: login.php");
  exit;
}
// Koneksi ke database
require 'function.php';

// Periksa jika form pencarian telah disubmit
if (isset($_POST["cari"])) {
  // Cari produk-produk berdasarkan query pencarian
  $product = cari($_POST["search"]);

  // Jika tidak ada product yang ditemukan, maka tampilkan pesan kesalahan
  if (empty($product)) {
    $error = true;
  }
} else {
  // Jika tidak, ambil semua product dari database
  $product = query("SELECT * FROM product");
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/products.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <!-- Link Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Freeman&family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&family=PT+Sans+Narrow:wght@400;700&family=Poetsen+One&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <!-- Akhir link font -->
  <link rel="stylesheet" href="icon/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Freeman&family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&family=Poetsen+One&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <!-- Akhir link font -->
  <title>Products</title>
</head>

<body style="background-image: url(img/pattern/18410.jpg)">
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
            <a class="nav-link" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="products.php">Products</a>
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
  <!-- Searchbar -->
  <form action="" method="post">
    <div class="row m-auto w-75 p-3 mt-5">
      <div class="searchBox">
        <input class="searchInput w-100" type="text" name="search" placeholder="Search something" id="keyword">
        <button class="searchButton" type="submit" name="cari" id="cari">
          <svg xmlns="http://www.w3.org/2000/svg" width="29" height="29" viewBox="0 0 29 29" fill="none">
            <g clip-path="url(#clip0_2_17)">
              <g filter="url(#filter0_d_2_17)">
                <path d="M23.7953 23.9182L19.0585 19.1814M19.0585 19.1814C19.8188 18.4211 20.4219 17.5185 20.8333 16.5251C21.2448 15.5318 21.4566 14.4671 21.4566 13.3919C21.4566 12.3167 21.2448 11.252 20.8333 10.2587C20.4219 9.2653 19.8188 8.36271 19.0585 7.60242C18.2982 6.84214 17.3956 6.23905 16.4022 5.82759C15.4089 5.41612 14.3442 5.20435 13.269 5.20435C12.1938 5.20435 11.1291 5.41612 10.1358 5.82759C9.1424 6.23905 8.23981 6.84214 7.47953 7.60242C5.94407 9.13789 5.08145 11.2204 5.08145 13.3919C5.08145 15.5634 5.94407 17.6459 7.47953 19.1814C9.01499 20.7168 11.0975 21.5794 13.269 21.5794C15.4405 21.5794 17.523 20.7168 19.0585 19.1814Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" shape-rendering="crispEdges"></path>
              </g>
            </g>
            <defs>
              <filter id="filter0_d_2_17" x="-0.418549" y="3.70435" width="29.7139" height="29.7139" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                <feOffset dy="4"></feOffset>
                <feGaussianBlur stdDeviation="2"></feGaussianBlur>
                <feComposite in2="hardAlpha" operator="out"></feComposite>
                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"></feColorMatrix>
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2_17"></feBlend>
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2_17" result="shape"></feBlend>
              </filter>
              <clipPath id="clip0_2_17">
                <rect width="28.0702" height="28.0702" fill="white" transform="translate(0.feComposite in2=" hardAlpha" operator="out">
                  </feComposite>
                  <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"></feColorMatrix>
                  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow403503 0.526367)">
                </rect>
              </clipPath>
            </defs>
          </svg>
        </button>
      </div>
    </div>
  </form>
  <!-- Akhir searchbar -->
  <!-- Cards -->
  <div class="row row-cols-1 row-cols-md-5 g-4 p-5 text-center" id="container" name="container">
    <?php if (isset($error)) : ?>
      <div class="d-flex flex-column align-items-center justify-content-center w-100 h-100 mt-3 text-center">
        <img src="img/vector/23629977_6844076-removebg-preview.png" alt="Produk tidak ditemukan" class="mb-3">
        <p class="text-center">Maaf, produk yang Anda cari tidak tersedia.</p>
      </div>
    <?php endif; ?>
    <?php foreach ($product as $prd) : ?>
      <div class="col">
        <div class="card h-100" style="border-radius: 1em;">
          <?php echo '<img src="img/product-otaku/' . htmlspecialchars($prd["img_product"]) . '" class="card-img-top" alt="..." style="border-radius: 1em 1em 0 0;">'; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlentities($prd["card_title"]) ?></h5>
            <p class="card-text"><?= nl2br(htmlentities($prd["deskripsi"])) ?></p>
            <a href="#" class="btn btn-primary">Selengkapnya</a>
            <p class="mt-3 mb-0 fw-semibold"><?= htmlentities($prd["harga_product"]) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <!-- Akhir Cards -->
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
  <!-- Script -->
  <!-- <script src="js/jquery-3.7.1.min.js"></script> -->
  <!-- <script src="js/script.js"></script> -->
  <!-- Akhir Script -->
  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <!-- Akhir bootstrap bundle -->
</body>

</html>