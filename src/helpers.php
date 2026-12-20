<?php

const GENDERS = ['Laki-laki', 'Perempuan'];

function e(string|int $value): string
{
    return htmlspecialchars((string) $value);
}

function input_text(int $type, string $name): string
{
    $text = mb_scrub((string) filter_input($type, $name));

    // Browsers send line breaks as \r\n but count them as one character for maxlength.
    return trim(str_replace("\r\n", "\n", $text));
}

/** Returns the submitted employee and one message per invalid field. */
function read_employee(): array
{
    $employee = [
        'nama' => input_text(INPUT_POST, 'nama'),
        'alamat' => input_text(INPUT_POST, 'alamat'),
        'umur' => input_text(INPUT_POST, 'umur'),
        'jenis_kelamin' => input_text(INPUT_POST, 'jenis_kelamin'),
    ];
    $errors = [];

    if ($employee['nama'] === '' || mb_strlen($employee['nama']) > 100) {
        $errors['nama'] = 'Nama harus diisi, paling panjang 100 karakter.';
    }
    if ($employee['alamat'] === '' || mb_strlen($employee['alamat']) > 255) {
        $errors['alamat'] = 'Alamat harus diisi, paling panjang 255 karakter.';
    }
    if (filter_var($employee['umur'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 15, 'max_range' => 100]]) === false) {
        $errors['umur'] = 'Umur harus angka antara 15 dan 100.';
    }
    if (!in_array($employee['jenis_kelamin'], GENDERS, true)) {
        $errors['jenis_kelamin'] = 'Pilih jenis kelamin.';
    }

    return [$employee, $errors];
}

function redirect(string $location): never
{
    // 303 makes the browser load the page with GET, so a refresh does not repeat the action.
    header("Location: $location", true, 303);
    exit;
}
