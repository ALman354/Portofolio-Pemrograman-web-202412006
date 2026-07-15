<?php
$conn = new mysqli("localhost","root","","db_toko");

if ($conn->connect_error) {
    die("Koneksi gagal");
}
?>