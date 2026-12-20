<?php
include('connection.php');

$keyword = $_GET['keyword'];

$query = $conn->query("SELECT * FROM karyawan WHERE nama LIKE '%$keyword%'");
$result = $query->fetchAll();

?>
<html>
    <body>
        <a href="add.php">Input Data</a>
        <br><br>
        
        <form action="search.php" method="get">
            <input type="text" name="keyword" placeholder="Keyword" value="<?php echo $keyword ?>">
            <button type="submit">Search</button>
        </form>

        <br><br>
        <table border="1">
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Umur</th>
                <th>Jenis Kelamin</th>
                <th>Option</th>
            </tr>
            <?php foreach($result as $key => $value): ; ?>
                <tr>
                    <td><?php echo $value['nama'] ?></td>
                    <td><?php echo $value['alamat'] ?></td>
                    <td><?php echo $value['umur'] ?></td>
                    <td><?php echo $value['jenis_kelamin'] ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $value['id']  ?>">Edit</a>
                        <a href="delete.php?id=<?php echo $value['id']  ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </body>
</html>