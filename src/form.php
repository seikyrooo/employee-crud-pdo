<?php

if ($errors) {
    http_response_code(422);
}

$invalid = fn (string $field) => isset($errors[$field]) ? " aria-invalid=\"true\" aria-describedby=\"$field-error\"" : '';
$message = fn (string $field) => isset($errors[$field]) ? "<p id=\"$field-error\">" . e($errors[$field]) . '</p>' : '';

require __DIR__ . '/head.php';
?>
<body>
<header class="title-bar">
    <h1><?= e($title) ?></h1>
</header>

<form class="record" method="post">
    <label for="nama">Nama</label>
    <div class="cell">
        <input id="nama" name="nama" value="<?= e($employee['nama']) ?>" maxlength="100" required autofocus<?= $invalid('nama') ?>>
        <?= $message('nama') ?>

    </div>

    <label for="alamat">Alamat</label>
    <div class="cell">
        <textarea id="alamat" name="alamat" rows="3" maxlength="255" required<?= $invalid('alamat') ?>><?= e($employee['alamat']) ?></textarea>
        <?= $message('alamat') ?>

    </div>

    <label for="umur">Umur</label>
    <div class="cell">
        <input type="number" id="umur" name="umur" value="<?= e($employee['umur']) ?>" min="15" max="100" required<?= $invalid('umur') ?>>
        <?= $message('umur') ?>

    </div>

    <label for="jenis_kelamin">Jenis Kelamin</label>
    <div class="cell">
        <select id="jenis_kelamin" name="jenis_kelamin" required<?= $invalid('jenis_kelamin') ?>>
            <option value="">Pilih</option>
            <?php foreach (GENDERS as $gender): ?>
                <option<?= $employee['jenis_kelamin'] === $gender ? ' selected' : '' ?>><?= e($gender) ?></option>
            <?php endforeach; ?>
        </select>
        <?= $message('jenis_kelamin') ?>

    </div>

    <div class="buttons">
        <button>Simpan</button>
        <a href="./">Batal</a>
    </div>
</form>
</body>
</html>
