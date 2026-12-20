<?php

require __DIR__ . '/../src/employee.php';
require __DIR__ . '/../src/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    delete_employee((int) filter_input(INPUT_POST, 'id'));
}

redirect('./');
