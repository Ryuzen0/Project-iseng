
<?php
// cek apakah yang login adalah admin
session_start();
if (!isset($_SESSION['login']) || $_SESSION['username'] !== 'superadmin') {
    header("Location: index.php");
    exit;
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

    <title>CRUD</title>
</head>

<body>
    <div class="container">
        <h1 class="mt-5">Daftar Product</h1>
        <a href="tambah.php" class="btn btn-primary mb-3">Tambah Product</a>
        <a href="index.php" class="btn btn-secondary mb-3">Kembali ke Home</a>
        <a href="logout.php" class="btn btn-danger mb-3"onclick="return confirm('Yakin ingin keluar?');">Logout</a>
        <table class="table table-striped table-hover table-bordered">
           <tr>
                <th scope="col">No</th>
                <th scope="col">Product</th>
                <th scope="col">image Product</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Harga Product</th>
                <th scope="col">Aksi</th>
           </tr>
              <?php
                require 'function.php';
                $products = query("SELECT * FROM product");
                $i = 1;
                foreach ($products as $product) : ?>
                <tr>
                    <td><?= $i; ?></td>
                    <td><?= $product['card_title']; ?></td>
                    <td><img src="img/product-otaku/<?= $product['img_product']; ?>" alt="<?= $product['card_title']; ?>" width="100"></td>
                    <td><?= $product['deskripsi']; ?></td>
                    <td><?= $product['harga_product']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $product['id_product']; ?>" class="btn btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $product['id_product']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Delete</a>
                    </td>
                </tr>
                <?php $i++; endforeach; ?>
        </table>
    </div>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>