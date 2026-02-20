<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['username'] !== 'superadmin') {
    header("Location: index.php");
    exit;
}

require 'function.php';

// ambil data dari url
$id = $_GET["id"];
// Query data mahasiswa berdasarkan id
$product = query("SELECT * FROM product WHERE id_product = $id")[0];





if (isset($_POST["submit"])) {
    // Cek apakah data berhasil ditambahkan atau tidak

    // Cek apakah data berhasil diubah atau tidak
    if (ubah($_POST) > 0) {
        echo "
     <script>
           alert ('Data berhasil diubah!')
           document.location.href ='admin.php';
     </script>
   	";
    } else {
        echo " <script>
           alert ('Data gagal diubah!')
           document.location.href ='admin.php';
     </script>";
    }
}










?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Halaman edit</title>
</head>

<body>
    <div class="container mt-5">
        <h1>Ubah Product</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product["id_product"]; ?>">
            <input type="hidden" name="gambarLama" value="<?= $product["img_product"]; ?>">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama product</label>
                <input type="text" class="form-control" id="nama" name="nama" required value="<?= $product["card_title"]; ?>">
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                <input type="file" class="form-control" id="img_product" name="img_product">
                <img src="img/product-otaku/<?= $product["img_product"]; ?>" width="100">
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <input type="text" class="form-control" id="deskripsi" name="deskripsi" required value="<?= $product["deskripsi"]; ?>">
            </div>
            <div class="mb-3">
                <label for="harga_product" class="form-label">Harga Product</label>
                <input type="text" class="form-control" id="harga_product" name="harga_product" required value="<?= $product["harga_product"]; ?>">
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Ubah Data</button>
        </form>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>