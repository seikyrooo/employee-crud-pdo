<?php

include('connection.php');

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$umur = $_POST['umur'];
$jenis_kelamin = $_POST['jenis_kelamin'];


try {
    $insert = $conn->query("INSERT INTO karyawan (nama, alamat, umur, jenis_kelamin) VALUES ('$nama', '$alamat', '$umur', '$jenis_kelamin')");
    header('Location:list.php');
} catch (PDOException $e) {
    echo 'Error' . $e->getMessage();
}
