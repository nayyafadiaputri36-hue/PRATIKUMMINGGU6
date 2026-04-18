<?php
class Data {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function simpan($nama, $file) {
        $query = "INSERT INTO data (nama, file) VALUES ('$nama', '$file')";
        return $this->conn->query($query);
    }

    public function tampil() {
        return $this->conn->query("SELECT * FROM data");
    }

    public function hapus($id) {
        return $this->conn->query("DELETE FROM data WHERE id=$id");
    }
}
?>