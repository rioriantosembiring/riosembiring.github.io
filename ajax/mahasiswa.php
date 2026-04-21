<?php 

require '../functions.php';

$key = $_GET["key"];
$query = "SELECT * FROM mahasiswa
                WHERE
                nama LIKE '%$key%' OR
                nim LIKE '%$key%' OR
                email LIKE '%$key%' OR
                jurusan LIKE '%$key%' 
                 ";

$mahasiswa = query($query);

?>

<table border="1" cellpadding="9" cellspacing="0">

        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>Gambar</th>
            <th>Nim</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach($mahasiswa as $row) : ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
                <a href="ubah.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Yakin Ingin dibuah ?');">Ubah</a> | <a href="hapus.php?id=<?php echo $row["id"]; ?>" onclick="return confirm
                ('Yakin ingin menghapus ?');">Hapus</a>
            </td>

            <td><img src="img/<?php echo $row["gambar"]; ?>" alt="" height="90" width="90"></td>
            <td><?php echo $row["nim"]; ?></td>
            <td><?php echo $row["nama"]; ?></td>
            <td><?php echo $row["email"]; ?></td>
            <td><?php echo $row["jurusan"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>

    </table>