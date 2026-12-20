<?php

require __DIR__ . '/../src/employee.php';
require __DIR__ . '/../src/helpers.php';

$keyword = input_text(INPUT_GET, 'keyword');
$employees = search_employees($keyword);
$ages = array_column($employees, 'umur');

$title = 'Data Karyawan';
require __DIR__ . '/../src/head.php';
?>
<body>
<header class="title-bar">
    <h1>Data Karyawan</h1>
    <a href="add.php">Tambah</a>
</header>

<form class="formula-bar" role="search">
    <span aria-hidden="true">fx</span>
    <input type="search" name="keyword" value="<?= e($keyword) ?>" placeholder="Cari nama" aria-label="Cari nama">
    <button>Cari</button>
    <?php if ($keyword !== ''): ?>
        <a href="./">Tampilkan semua</a>
    <?php endif; ?>
</form>

<main class="sheet">
    <table>
        <thead>
            <tr>
                <td></td>
                <th scope="col">Nama</th>
                <th scope="col">Alamat</th>
                <th scope="col">Umur</th>
                <th scope="col">Jenis Kelamin</th>
                <td></td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $i => $employee): ?>
                <tr id="karyawan-<?= $employee['id'] ?>">
                    <td><?= $i + 1 ?></td>
                    <td><?= e($employee['nama']) ?></td>
                    <td><?= e($employee['alamat']) ?></td>
                    <td><?= $employee['umur'] ?></td>
                    <td><?= e($employee['jenis_kelamin']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $employee['id'] ?>">Ubah</a>
                        <form action="delete.php" method="post" data-nama="<?= e($employee['nama']) ?>" onsubmit="return confirm(`Hapus ${this.dataset.nama}?`)">
                            <button name="id" value="<?= $employee['id'] ?>">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$employees): ?>
                <tr>
                    <td></td>
                    <td colspan="5"><?= $keyword === '' ? 'Belum ada karyawan.' : 'Tidak ada nama yang cocok.' ?></td>
                </tr>
            <?php endif; ?>
            <tr class="blank" aria-hidden="true"><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </tbody>
    </table>
</main>

<footer class="status-bar">
    <span><?= $keyword === '' ? 'Siap' : 'Nama yang mengandung "' . e($keyword) . '"' ?></span>
    <?php if ($ages): ?>
        <span>Rata-rata umur: <?= number_format(array_sum($ages) / count($ages), 1, ',', '.') ?></span>
    <?php endif; ?>
    <span>Jumlah: <?= count($employees) ?></span>
</footer>
</body>
</html>
