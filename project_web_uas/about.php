<?php
session_start();

if (!isset($_SESSION["login"])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/about.css">
  <!-- File css AOS -->
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <!-- Akhir file css AOS -->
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
            <a class="nav-link" href="products.php">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="about.php">About Us</a>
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
  <!-- Awal About -->
  <div class=" mt-4 ctn">
    <div class="title text-center m-0">
      <h2 class="m-0">About</h2>
      <h2><span>KiraKira </span> Store</h2>
    </div>
    <div class="deskripsi text-center m-0 fs-5">
      <p class="mb-0 desk1"></p>
      <p class="mb-0 desk2"></p>
      <p class="mb-0 desk3"></p>
      <p class="mb-0 desk4"></p>
      <div class="ask row text-center px-5 my-3 justify-content-md-evenly ">
        <div class="question1 col-md-5 my-3" data-aos="fade-right" data-aos-duration="1500">
          <div class="card shadow">
            <div class="card-header fw-bold shadow mb-1">
              Kenapa harus beli di store kami?
            </div>
            <div class="card-body">
              <blockquote class="blockquote mb-0">
                <p>
                <ul>
                  <li class="mt-0">
                    <h5>1.Produk 100% Original & Resmi</h5>
                    <p>Semua barang yang kami jual adalah produk asli, baik impor langsung dari Jepang maupun rilisan resmi Indonesia. Tidak ada barang KW atau replika murahan di sini!</p>
                  </li>
                  <li>
                    <h5>2.Koleksi Anime Terlengkap</h5>
                    <p>Dari action figure premium, komik, gantungan kunci, standee, hingga merchandise edisi terbatas—kami punya semuanya. Produk terus update mengikuti tren anime terbaru!</p>
                  </li>
                  <li>
                    <h5>3.Harga Bersahabat & Kompetitif</h5>
                    <p>Kami selalu berusaha memberikan harga terbaik tanpa mengorbankan kualitas. Ada diskon bulanan dan bundling menarik untuk kamu para otaku sejati!
                      Pre-Order Item Langka & Eksklusif</p>
                  </li>
                  <li>
                    <h5>4.Pre-Order Item Langka & Eksklusif</h5>
                    <p>Ingin barang yang tidak dijual di pasaran lokal? Kami buka sistem pre-order langsung dari Jepang untuk kamu yang ingin punya koleksi paling spesial.</p>
                  </li>
                  <li>
                    <h5>5.Layanan Pelanggan Responsif & Ramah</h5>
                    <p>Kami mengutamakan kepuasan pelanggan. Ada pertanyaan? Langsung chat kami, dan tim kami akan dengan senang hati membantu kamu.</p>
                  </li>
                </ul>
                </p>
              </blockquote>
            </div>
          </div>
        </div>
        <div class="question2 col-md-5 my-3" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="300">
          <div class="card shadow">
            <div class="card-header fw-bold shadow mb-1">
              Kenapa Harus KiraKira Store?
            </div>
            <div class="card-body">
              <blockquote class="blockquote mb-0">

                <ul>
                  <li class="mt-0"><span>KiraKira Store </span> bukan sekadar toko online biasa—kami adalah tempat berkumpulnya para pecinta anime yang mengerti betul apa yang kamu cari. Dengan produk 100% original, koleksi terlengkap, sistem pre-order langsung dari Jepang, pelayanan yang ramah dan personal, serta bonus menarik di setiap pembelian, kami menghadirkan pengalaman belanja yang tidak hanya menyenangkan tapi juga penuh makna.</li>
                  <li>Kami percaya bahwa setiap merchandise anime bukan hanya barang, tapi bagian dari cerita dan kenangan yang ingin kamu simpan. Dan kami di sini untuk membantu kamu mewujudkannya.</li>
                  <li><span>KiraKira Store </span> Tempat di mana kecintaanmu terhadap anime menjadi nyata. </li>
                </ul>

              </blockquote>
            </div>
          </div>
        </div>
        <div class="question2 col-md-6 my-3" data-aos="fade-up" data-aos-anchor-placement="center-bottom" data-aos-duration="2000">
          <div class="card shadow">
            <div class="card-header fw-bold shadow mb-1">
              Apa Bedanya KiraKira Store dengan Toko Jejepangan Lainnya?
            </div>
            <div class="card-body">
              <blockquote class="blockquote mb-0">
                <p>
                <ul>
                  <li class="mt-0">
                    <h5>1.Fokus pada Kualitas & Originalitas</h5>
                    <p>Di KiraKira Store, kami hanya menjual produk original dari Jepang dan brand resmi. Bukan barang KW, bukan tiruan. Banyak toko mungkin menjual produk serupa, tapi tidak semuanya mengutamakan keaslian seperti kami.</p>
                  </li>
                  <li>
                    <h5>2.Koleksi Lengkap dan Terupdate</h5>
                    <p>Kami aktif menambahkan produk terbaru dari anime-anime yang sedang booming, dari figure, komik, keychain, hingga barang langka. Mau cari karakter dari anime baru? Kemungkinan besar kami sudah punya duluan!</p>
                  </li>
                  <li>
                    <h5>3.Bisa Request & Pre-Order Khusus</h5>
                    <p>Berbeda dari toko lain, kami membuka sistem request & pre-order langsung dari Jepang, khusus buat kamu yang ingin koleksi edisi terbatas, barang eksklusif, atau rilisan event tertentu yang nggak dijual bebas di Indonesia.</p>
                  </li>
                  <li>
                    <h5>4.Pelayanan Personal & Komunitas Otaku</h5>
                    <p>Kami bukan sekadar jualan, kami komunitas penggemar anime juga! Tim kami paham dunia anime, jadi kamu bisa ngobrol santai, tanya-tanya, atau diskusi karakter favorit sambil belanja. Di toko lain, mungkin kamu hanya dianggap "pembeli".</p>
                  </li>
                  <li>
                    <h5>5. Desain Branding yang Estetik & Otaku-Friendly</h5>
                    <p>Website dan kemasan kami dibuat dengan nuansa anime modern, colorful, dan estetik—bukan seperti toko biasa. Belanja di sini terasa seperti masuk ke dunia anime!</p>
                  </li>
                </ul>
                </p>
              </blockquote>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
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
    gsap.to('.desk1', {
      duration: 3,
      text: "KiraKira Store adalah toko online yang menyediakan berbagai macam merchandise anime original, <br> seperti action figure, komik Jepang, gantungan kunci, standee, plushie, dan masih banyak lagi. ",
      ease: "none",
    });
    gsap.to('.desk2', {
      duration: 3,
      delay: 3,
      text: "Kami hadir untuk memenuhi kebutuhan para otaku dan pecinta budaya Jepang di Indonesia!",
      ease: "none"
    });
    gsap.to('.desk3', {
      duration: 3,
      delay: 6,
      text: "Kami menjamin semua produk yang kami jual adalah 100% original dan resmi, <br>  baik yang diimpor langsung dari Jepang maupun rilisan resmi Indonesia.",
      ease: "none"
    });
    gsap.to('.desk4', {
      duration: 3,
      delay: 9,
      text: "Dengan koleksi terlengkap dan harga bersahabat, KiraKira Store siap menjadi destinasi utama belanja merchandise anime Anda.",
      ease: "none"
    });
  </script>
  <!-- Akhir FIle GSAP -->
  <!-- File AOS -->
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true
    });
  </script>
  <!-- File Js Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <!-- End file js bootstrap -->
</body>

</html>