<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=crud_karyawan", "root", "");
} catch (PDOException $e) {
    echo 'Error' . $e->getMessage();
}
