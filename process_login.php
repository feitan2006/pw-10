<?php
require_once "config/Database.php";
require_once "classes/Auth.php";

$db = new Database();
$conn = $db->connect();

$auth = new Auth($conn);
$auth->login($_POST['username'], $_POST['password']);