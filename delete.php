<?php

include('connection.php');

$id = $_GET['id'];

try {
    $delete = $conn->query("DELETE FROM karyawan WHERE id='$id';");
    header('Location:list.php');
} catch (PDOException $e) {
    echo 'Error' . $e->getMessage();
}