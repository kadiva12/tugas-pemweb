<?php
session_start(); 

include 'koneksi.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$birth = $_POST['birth'];
$phone = $_POST['phone'];

$_SESSION['name']  = $name;
$_SESSION['email'] = $email;
$_SESSION['birth'] = $birth;
$_SESSION['phone'] = $phone;

$query = "INSERT INTO mahasiswa (name, email, birth, phone)
          VALUES ('$name', '$email', '$birth', '$phone')";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location='profile.php';
          </script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>