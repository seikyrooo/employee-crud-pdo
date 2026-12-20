<?php

require __DIR__ . '/../src/employee.php';
require __DIR__ . '/../src/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');
$employee = find_employee($id);
$errors = [];

if ($employee === null) {
    redirect('./');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$employee, $errors] = read_employee();
    if (!$errors) {
        update_employee($id, $employee);
        redirect("./#karyawan-$id");
    }
}

$title = 'Ubah Karyawan';
require __DIR__ . '/../src/form.php';
