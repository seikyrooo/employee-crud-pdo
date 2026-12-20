<?php

include('connection.php');

$id = $_GET['id'];
$query = $conn->query("SELECT * FROM karyawan WHERE id='$id';");
$result = $query->fetch();


$nama = $result['nama'];
$alamat = $result['alamat'];
$umur = $result['umur'];
$jenis_kelamin = $result['jenis_kelamin'];
?>

<html>
    <form action="update.php" method="post">

        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label for="nama">Nama</label>
        <br>
        <input type="text" name="nama" value="<?php echo $nama ?>">
        <br><br>

        <label for="alamat">Alamat</label>
        <br>
        <textarea name="alamat" cols="30" rows="10"><?php echo $alamat ?></textarea>
        <br><br>

        <label for="umur">Umur</label>
        <br>
        <input type="text" name="umur" value="<?php echo $umur ?>">
        <br><br>

        <label for="jenis_kelamin">Jenis Kelamin</label>
        <br>
        <select name="jenis_kelamin" id="">
            <option value="Laki-laki" <?php echo ($jenis_kelamin == 'Laki-laki') ? 'selected' : '' ?> > Laki-laki</option>
            <option value="Perempuan" <?php echo ($jenis_kelamin == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
        </select>
        <br><br>

        <button type="submit">Confirm</button>
    </form>
</html>