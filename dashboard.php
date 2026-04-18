<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-between items-center bg-purple-600 text-white p-4">
        <h1 class="text-xl font-bold">Dashboard</h1>
        <a href="logout.php" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>

    <div class="p-6">
        <h2 class="text-2xl font-semibold">Selamat Datang 👋</h2>
        <p class="text-gray-600 mt-2">Login berhasil menggunakan OOP PHP</p>
    </div>

</body>
</html>