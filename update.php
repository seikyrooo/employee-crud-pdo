<?php

include('connection.php');

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$umur = $_POST['umur'];
$jenis_kelamin = $_POST['jenis_kelamin'];

try {
    $update = $conn->query("UPDATE karyawan SET nama='$nama', alamat='$alamat', umur='$umur', jenis_kelamin='$jenis_kelamin' WHERE id='$id';");
    header('Location:list.php');
} catch (PDOException $e) {
    echo 'Error' . $e->getMessage();
}