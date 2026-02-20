<?php
require '../function.php';
$keyword = $_GET['keyword'];

$query = "SELECT * FROM product 
WHERE 
card_title LIKE '%$keyword%' OR 
deskripsi LIKE '%$keyword%' OR 
harga_product LIKE '%$keyword%'
";

$product = query($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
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
<style>
  html {
    height: 100%;
    /* Membuat tinggi dari html sebesar 100% */
  }

  body {
    min-height: 100%;
    /* Membuat body elemen ini minimal tingginya 100% */
    display: flex;
    /* Memakai flexbox untuk mendorong footernya kebawah */
    flex-direction: column;
    /* Arah kolom */
  }

  .footer-distributed {
    margin-top: auto;
    /* Dorong footer kebawah */
  }
</style>

<body>
  <?php if (isset($error)) : ?>
    <div class="d-flex flex-column align-items-center justify-content-center w-100 h-100 mt-3 text-center">
      <img src="img/vector/23629977_6844076-removebg-preview.png" alt="Produk tidak ditemukan" class="mb-3">
      <p class="text-center">Maaf, produk yang Anda cari tidak tersedia.</p>
    </div>
  <?php endif; ?>
  <?php foreach ($product as $prd) : ?>
    <div class="col">
      <div class="card h-100" style="border-radius: 1em;">
        <?php echo '<img src="img/batara-panel-produk/' . htmlspecialchars($prd["img_product"]) . '" class="card-img-top" alt="..." style="border-radius: 1em 1em 0 0;">'; ?>
        <div class="card-body">
          <h5 class="card-title"><?= htmlentities($prd["card_title"]) ?></h5>
          <p class="card-text"><?= nl2br(htmlentities($prd["deskripsi"])) ?></p>
          <a href="#" class="btn btn-primary">Selengkapnya</a>
          <p class="mt-3 mb-0 fw-semibold"><?= htmlentities($prd["harga_product"]) ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <!-- File Js Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <!-- End file js bootstrap -->
</body>

</html>