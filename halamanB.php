<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 1) {
    header("Location: login.php");
}
?>
<h1>Halaman User</h1>
<p>Selamat datang, User</p>
<a href="logout.php">Logout</a>
