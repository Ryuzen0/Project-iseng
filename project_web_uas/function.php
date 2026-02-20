<?php

$conn = mysqli_connect("localhost", "tommy", "1802005", "batara_panel");

function query($query)
{
	global $conn;
	$result = mysqli_query($conn, $query);
	$rows = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$rows[] = $row;
	}
	return $rows;
}

// fungsi untuk searching
function cari($keyword)
{
	$keyword = htmlspecialchars($keyword);
	$query = "SELECT * FROM product 
            WHERE 
            card_title LIKE '%$keyword%' OR 
            deskripsi LIKE '%$keyword%' OR 
            harga_product LIKE '%$keyword%'
            ";
	return query($query);
}

// Fungsi untuk ascending dan descendin
function sorting($sort)
{
	$sort = htmlspecialchars($sort);
	$query = "SELECT * FROM product 
	ORDER BY harga_product ASC";
	return query($query);
}

function register($data)
{
	global $conn;

	// fungsi stripslashes adalah untuk menghapus karakter backslash (\) pada string
	// fungsi strtolower adalah untuk mengubah string menjadi huruf kecil
	// fungsi mysqli_real_escape_string adalah untuk menghindari serangan SQL injection
	$username = strtolower(stripslashes($data["username"]));
	$email = mysqli_real_escape_string($conn, $data["emailup"]);
	$password = mysqli_real_escape_string($conn, $data["passwordup"]);
	$password2 = mysqli_real_escape_string($conn, $data["passwordup2"]);



	// cek username sudah ada atau belum
	$result = mysqli_query($conn, "SELECT username FROM  users WHERE  username = '$username'");
	// fungsi mysqli_fetch_assoc digunakan untuk mengambil data dari hasil query dalam bentuk array asosiatif
	if (mysqli_fetch_assoc($result)) {
		echo "
     <script>
           alert ('Username yang dipilih sudah terdaftar!');
     </script>";

		return false;
	}

	// cek konfirmasi passowrd
	if ($password !== $password2) {
		echo "
        
        <script>
                alert ('Konfirmasi password tidak sesuai!');
        </script>

    ";
		return false;
	}

	// enkripsi password
	$password = password_hash($password, PASSWORD_DEFAULT);

	// tambahkan user baru ke database
	mysqli_query($conn, "INSERT INTO users (username, email, password)VALUES('$username','$email','$password')");

	return mysqli_affected_rows($conn);
}

function hapus($id)
{
	global $conn;
	mysqli_query($conn, "DELETE FROM product WHERE id_product = $id");

	return mysqli_affected_rows($conn);
}

function upload()
{
    if (!isset($_FILES['img_product']) || $_FILES['img_product']['error'] === 4) {
        // Tidak ada file yang diupload
        return false;
    }

    $namafile = $_FILES['img_product']['name'];
    $ukuranfile = $_FILES['img_product']['size'];
    $error = $_FILES['img_product']['error'];
    $tmpname = $_FILES['img_product']['tmp_name'];

    // (opsional) Validasi ekstensi dan ukuran
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png','webp'];
    $ekstensiGambar = strtolower(pathinfo($namafile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang Anda upload bukan gambar!');</script>";
        return false;
    }

    // Generate nama file unik dan upload
    $namafilebaru = uniqid() . '.' . $ekstensiGambar;
    move_uploaded_file($tmpname, 'img/product-otaku/' . $namafilebaru);

    return $namafilebaru;
}


function tambah($data)
{
	// cek apakah tombol submit sudah ditekan atau belum
	global $conn;
	$title = htmlspecialchars($data["card_title"]);
	$deskripsi = htmlspecialchars($data["deskripsi"]);
	$harga = htmlspecialchars($data["harga_product"]);


	// upload gambar
	$gambar = upload();
	if (!$gambar) {
		return false;
	}

	// Query data
	$query = "INSERT INTO product VALUES
            (null,'$title','$gambar','$deskripsi','$harga');
             ";
	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);
}

function ubah($data)
{
	global $conn;

	$id = $data["id"];
	$card_title = isset($data["nama"]) ? htmlspecialchars($data["nama"]) : '';
	$deskripsi = isset($data["deskripsi"]) ? htmlspecialchars($data["deskripsi"]) : '';
	$harga_product = isset($data["harga_product"]) ? htmlspecialchars($data["harga_product"]) : '';
	$gambarLama = htmlspecialchars($data["gambarLama"]);

	// cek apakah user pilih gambar baru atau tidak
	$gambar = upload();
	if (!$gambar) {
		$gambar = $_POST["gambarLama"] ?? '';
	}


	// Query data
	$query = "UPDATE product SET
              card_title = '$card_title',
              deskripsi = '$deskripsi',
			  harga_product = '$harga_product',
              img_product = '$gambar'
              WHERE id_product = $id";

	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);
}
