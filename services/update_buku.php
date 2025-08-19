<?php 
include_once $_SERVER['DOCUMENT_ROOT'].'/CRUD/services/connection.php';
if(isset($_GET['id'])){
    if($_GET['id']!= NULL){
        $id = $_GET['id'];
        $judul = $_POST['judul'];
        $pengarang = $_POST['pengarang'];
        $tahun_terbit = $_POST['tahun_terbit'];
        $genre = $_POST['genre'];
        $stok = $_POST['stok'];
        $sql = "UPDATE buku SET judul = '$judul', pengarang = '$pengarang', tahun_terbit = $tahun_terbit, genre = '$genre', stok = '$stok'  WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            header('Location: /CRUD/app/daftar_buku.php'); 
        }else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();
    }
}
?>