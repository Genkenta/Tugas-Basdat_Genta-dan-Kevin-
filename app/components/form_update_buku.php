<?php include_once $_SERVER['DOCUMENT_ROOT'].'/CRUD/services/connection.php'; ?>
<div class="container mt-2">
<?php if(isset($_GET['id'])): ?>
    <?php
    $id = $_GET['id'];
    $sql = "SELECT * FROM buku WHERE id = $id";
    $result = $conn->query($sql);        
    ?>
    <?php if ($result->num_rows == 1) :?>
    <?php $data = $result->fetch_all(MYSQLI_ASSOC)[0];?>
    <?php $conn->close(); ?>
    <div class="alert alert-info text-center">
        Update Data User
    </div>
    <!--  -->
    <form action="/CRUD/services/update_buku.php?id=<?= $_GET['id'] ?>" method="POST">
    <div class="card">
        <div class="card-body">
            <div class="form-group mb-2">
                <label for="judul">Judul Buku</label>
                <input type="text" class="form-control" name="judul" id="judul" value="<?= $data['judul'] ?>">
            </div>
            <div class="form-group mb-2">
                <label for="pengarang">Nama Pengarang</label>
                <input type="text" class="form-control" name="pengarang" id="pengarang" value="<?= $data['pengarang'] ?>">
            </div>
            
            <div class="form-group mb-2">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="text" class="form-control" name="tahun_terbit" id="tahun_terbit" value="<?= $data['tahun_terbit'] ?>">
            </div>
            
            <div class="form-group mb-2">
                <label for="genre">Genre</label>
                <input type="text" class="form-control" name="genre" id="genre" value="<?= $data['genre'] ?>">
            </div>
            
            <div class="form-group mb-2">
                <label for="stok">Stok</label>
                <input type="text" class="form-control" name="stok" id="stok" value="<?= $data['stok'] ?>">
            </div>

        </div>
        <div class="card-footer d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">SIMPAN PERUBAHAN</button>
        </div>
    </div>
    </form>
    <!--  -->
    <?php else: ?>
        <div class="alert alert-danger">
            <h3 class="text-center">Data Tidak Ditemukan Database !!!</h3>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="alert alert-danger">
        <h3 class="text-center">Parameter Data Tidak Ditemukan !!!</h3>
    </div>
<?php endif; ?>
</div>