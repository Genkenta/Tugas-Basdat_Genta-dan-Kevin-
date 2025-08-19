<?php include_once $_SERVER['DOCUMENT_ROOT'].'/CRUD/services/connection.php'; ?>
<?php
$sql = "SELECT * FROM buku";
$result = $conn->query($sql);
?>
<div class="container mt-2">
    <div class="row align-items-center">
        <div class="col-md-10">
        <div class="alert alert-success px-2">
            Tabel Manajemen Data Buku
        </div>
        </div>
        <div class="col-md-2">
            <a class="btn btn-primary" href="tambah_buku.php">Tambah Data</a>
        </div>
    </div>
</div>
<div class="container mt-3">
    <table class="table table-bordered table-stripped" width="100%">
        <thead>
            <tr align="center">
                <th>No</th>
                <th>Judul Buku</th>
                <th>Nama Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Genre</th>
                <th>Stok</th>
                <th>Pilihan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($result) && $result->num_rows > 0) : ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td width="5%" align="center"><?= $row['id'] ?></td>
                        <td><?= $row['judul'] ?></td>
                        <td><?= $row['pengarang'] == '' || $row['pengarang'] ==NULL ? '-' : $row['pengarang'] ?></td>
                        <td><?= $row['tahun_terbit'] ?></td>
                        <td align="center"><?= $row['genre'] ?></td>
                        <td align="center"><?= $row['stok'] ?></td>
                        <td align="center">
                            <a href="edit_buku.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <button type="button" onclick="hapus_buku(<?= $row['id'] ?>)"  class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            <?php $conn->close(); ?>
        </tbody>
    </table>
</div>