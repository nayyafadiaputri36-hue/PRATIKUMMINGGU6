<?php
session_start();

include "../config/database.php";
include "../models/User.php";

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($user->login($username, $password)) {
        $_SESSION['login'] = true;
        header("Location: ../views/dashboard.php");
        exit;
    } else {
        echo "<script>alert('Login gagal!'); window.location='../views/login.php';</script>";
    }
}
?>