<?php 

session_start();

if (!isset($_SESSION['login']) || $_SESSION['username'] !== 'superadmin') {
    header("Location: index.php");
    exit;
}


require 'function.php';

if ( isset($_POST["submit"]) ) {

   



  // Cek apakah data berhasil ditambahkan atau tidak
   if ( tambah($_POST) > 0 ) {
   	echo "
     <script>
           alert ('Data berhasil ditambahkan!')
           document.location.href ='admin.php';
     </script>
   	";
   }else{
   	echo " <script>
           alert ('Data gagal ditambahkan!')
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

    <title>Halaman tambah</title>
  </head>
  <body>
    <div class="container mt-5">
      <h1>Tambah Product</h1>
      <a href="admin.php" class="btn btn-secondary mb-3">Kembali ke Daftar Product</a>
      <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="card_title" class="form-label">Nama Product</label>
          <input type="text" class="form-control" id="card_title" name="card_title" required>
        </div>
        <div class="mb-3">
          <label for="img_product" class="form-label">Gambar Product</label>
          <input type="file" class="form-control" id="img_product" name="img_product" required>
        </div>
        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
        </div>
        <div class="mb-3">
          <label for="harga_product" class="form-label">Harga Product</label>
          <input type="text" class="form-control" id="harga_product" name="harga_product" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Tambah Product</button>
      </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>