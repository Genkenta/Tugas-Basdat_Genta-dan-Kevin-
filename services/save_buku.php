<?php include_once $_SERVER['DOCUMENT_ROOT'].'/CRUD/services/connection.php'; ?>
<?php 
if(isset($_POST['judul']) && isset($_POST['pengarang']) && isset($_POST['tahun_terbit']) && isset($_POST['genre']) && isset($_POST['stok'])){
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $genre = $_POST['genre'];
    $stok = $_POST['stok'];
    $sql = "INSERT INTO buku (judul, pengarang, tahun_terbit, genre, stok) VALUES('$judul','$pengarang','$tahun_terbit','$genre','$stok')";
    if ($conn->query($sql) === TRUE) {
        header('Location: /CRUD/app/daftar_buku.php'); 
    }else{
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();    
}else{
    echo "Terjadi Kesalahan Saat Menambah Data";
}
?>