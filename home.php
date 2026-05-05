<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<header class="header">
<h1>HELLO!</h1>
</header>

<nav class="nav">
<a href="home.php">Home</a>
<a href="profile.php">Profile</a>
<a href="desc.html">Description</a>
</nav>

<main class="main">
<section class="content">

<h2>Input your data here!</h2>

<form action="proses.php" method="POST">

<label>Your Name</label><br>
<input type="text" name="name" required minlength="3"><br><br>

<label>Your Email</label><br>
<input type="email" name="email" required><br><br>

<label>Birth Date</label><br>
<input type="date" name="birth"><br><br>

<label>Phone Number</label><br>
<input type="text" name="phone" required><br><br>

<input type="submit" value="Submit">

</form>

</section>
</main>

<footer class="footer">
<i>We hope we can learn a lot from this class and have fun together!</i>
</footer>

</div>

</body>
</html>