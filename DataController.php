<?php
include "../config/database.php";
include "../models/Data.php";

$db = new Database();
$conn = $db->connect();

$data = new Data($conn);

// SIMPAN + UPLOAD
if(isset($_POST['simpan'])) {

    $nama = $_POST['nama'];

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    move_uploaded_file($tmp, "../upload/".$file);

    $data->simpan($nama, $file);

    header("Location: ../views/dashboard.php");
}

// HAPUS
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data->hapus($id);

    header("Location: ../views/dashboard.php");
}
?>