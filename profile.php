<?php
session_start(); // aktifkan session
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<header class="header">
<h1>HELLO!</h1>

<?php
// tampilkan nama dari session kalau ada
if(isset($_SESSION['name'])){
    echo "<p>Welcome, " . $_SESSION['name'] . "!</p>";
} else {
    echo "<p>Welcome, Guest!</p>";
}
?>

</header>

<nav class="nav">
<a href="home.php">Home</a>
<a href="profile.php">Profile</a>
<a href="desc.html">Description</a>
</nav>

<main class="main">
<section class="content">

<h2>See your profile here!</h2>

<table border="1" class="profile-table">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $row['name']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['phone']; ?></td>
</tr>
<?php } ?>

</tbody>
</table>

</section>
</main>

<footer class="footer">
<i>We hope we can learn a lot from this class and have fun together!</i>
</footer>

</div>

</body>
</html>