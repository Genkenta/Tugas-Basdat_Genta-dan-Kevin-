<div class="container mt-2">
    <div class="alert alert-success text-center">
        Tambah Data Buku
    </div>
    <!--  -->
    <form action="/CRUD/services/save_buku.php" method="POST">
    <div class="card">
        <div class="card-body">
            <div class="form-group mb-2">
                <label for="judul">Judul Buku</label>
                <input type="text" class="form-control" name="judul" id="judul" placeholder="Judul Buku">
            </div>
            <div class="form-group mb-2">
                <label for="pengarang">Nama Pengarang</label>
                <input type="text" class="form-control" name="pengarang" id="pengarang" placeholder="Pengarang">
            </div>
            <div class="form-group mb-2">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="text" class="form-control" name="tahun_terbit" id="tahun_terbit" placeholder="Tahun Terbit">
            </div>
            
            <div class="form-group mb-2">
                <label for="genre">Genre</label>
                <input type="text" class="form-control" name="genre" id="genre" placeholder="Genre Buku">
            </div>
            
            <div class="form-group mb-2">
                <label for="stok">Stok Buku</label>
                <input type="text" class="form-control" name="stok" id="stok" placeholder="Stok Buku">
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">SIMPAN PENGGUNA</button>
        </div>
    </div>
    </form>
</div>