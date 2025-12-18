<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 0) {
    header("Location: login.php");
}
?>
<h1>Halaman Admin</h1>
<p>Selamat datang, Admin</p>
<a href="logout.php">Logout</a>
