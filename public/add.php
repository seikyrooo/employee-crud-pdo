<?php

require __DIR__ . '/../src/employee.php';
require __DIR__ . '/../src/helpers.php';

$employee = ['nama' => '', 'alamat' => '', 'umur' => '', 'jenis_kelamin' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$employee, $errors] = read_employee();
    if (!$errors) {
        redirect('./#karyawan-' . insert_employee($employee));
    }
}

$title = 'Tambah Karyawan';
require __DIR__ . '/../src/form.php';
