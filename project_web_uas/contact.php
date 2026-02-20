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
  <title>Contact Us</title>
  <link rel="stylesheet" href="css/contact.css">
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
  <!-- SVG -->
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
      <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
    </symbol>
    <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
      <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
    </symbol>
    <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
      <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
    </symbol>
  </svg>
  <!-- Akhir SVG -->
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
            <a class="nav-link active" href="contact.php">Contact Us</a>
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
  <!-- Contact -->
  <div class="containeri">
    <main class="rower">

      <!--  *******   Left Section (Column) Starts   *******  -->

      <section class="col left">

        <!--  *******   Title Starts   *******  -->

        <div class="contactTitle">
          <h2>Contact Us</h2>
          <p> <span>KiraKira </span> Store</p>
        </div>

        <!--  *******   Title Ends   *******  -->

        <!--  *******   Contact Info Starts   *******  -->

        <div class="contactInfo">

          <div class="iconGroup">
            <div class="icon">
              <i class="fa-solid fa-phone"></i>
            </div>
            <div class="details">
              <span>Phone</span>
              <span>0812 3456 7890</span>
            </div>
          </div>

          <div class="iconGroup">
            <div class="icon">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <div class="details">
              <span>Email</span>
              <span>kirakirastore@gmail.com</span>
            </div>
          </div>

          <div class="iconGroup">
            <div class="icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <div class="details">
              <span>Location</span>
              <span>Harapan indah</span>
            </div>
          </div>

        </div>

        <!--  *******   Contact Info Ends   *******  -->

        <!--  *******   Social Media Starts   *******  -->

        <div class="socialMedia">
          <a href="https://www.facebook.com/batara.panel.market"><i class="fa-brands fa-facebook-f"></i></a>

        </div>

        <!--  *******   Social Media Ends   *******  -->

      </section>

      <!--  *******   Left Section (Column) Ends   *******  -->

      <!--  *******   Right Section (Column) Starts   *******  -->

      <section class="col right">

        <!--  *******   Form Starts   *******  -->
        <div class="alert alert-success alert-dismissible fade show d-none my-alert" role="alert">
          <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
            <use xlink:href="#check-circle-fill" />
          </svg>
          <strong>Terimakasih!</strong> Pesan anda sudah berhasil kami terima
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <div class="alert alert-danger alert-dismissible fade show d-none my-danger" role="alert">
          <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:">
            <use xlink:href="#exclamation-triangle-fill" />
          </svg>
          <strong>Maaf!</strong> Pesan anda mengalami Error
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <form class="messageForm" name="web-contact-form">

          <div class="inputGroup halfWidth">
            <input type="text" name="name" required="required">
            <label>Your Name</label>
          </div>

          <div class="inputGroup halfWidth">
            <input type="email" name="email" required="required">
            <label>Email</label>
          </div>

          <div class="inputGroup fullWidth">
            <input type="text" name="subject" required="required">
            <label>Subject</label>
          </div>

          <div class="inputGroup fullWidth">
            <textarea required="required" name="pesan"></textarea>
            <label>Say Something</label>
          </div>

          <div class="inputGroup fullWidth">
            <button type="submit" class="btn-kirim">Send Message</button>
            <button class="btn btn-primary btn-loading d-none" type="button" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Loading...
            </button>
          </div>

        </form>

        <!--  *******   Form Ends   *******  -->
      </section>

      <!--  *******   Right Section (Column) Ends   *******  -->

    </main>
  </div>
  <!-- Akhir Contact -->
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
  <!-- File Js Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <!-- End file js bootstrap -->
  <script>
    const scriptURL = 'https://script.google.com/macros/s/AKfycbyMOlqXLAT8aBkUX1W-jRdUsD8Q277x8BXz_3j43MEzkSqQ8W6-EKTqP6S7TDhAl933/exec';
    const form = document.forms['web-contact-form'];
    const btnKirim = document.querySelector('.btn-kirim');
    const btnLoading = document.querySelector('.btn-loading');
    const myAlert = document.querySelector('.my-alert');
    const myDanger = document.querySelector('.my-danger');

    form.addEventListener('submit', e => {
      e.preventDefault();
      // Ketika tombol submit diklik
      // Tampilkan tombol loading, hilangkan tombol kirim
      btnLoading.classList.toggle('d-none');
      btnKirim.classList.toggle('d-none');
      fetch(scriptURL, {
          method: 'POST',
          body: new FormData(form)
        })
        .then(response => {
          // Tampilkan tombol kirim, hilangkan tombol loading
          btnLoading.classList.toggle('d-none');
          btnKirim.classList.toggle('d-none');
          // tampilkan alert success jika pesan berhasil terkirim
          myAlert.classList.toggle('d-none');
          // Reset formnya
          form.reset();
          console.log('Success!', response)
        })
        .catch(error => {
          // tampilkan Alert danger jika error
          myDanger.classList.toggle('d-none');
          // Reset formnya
          form.reset();
          console.error('Error!', error.message)
        })
    });
   
  </script>
</body>

</html>