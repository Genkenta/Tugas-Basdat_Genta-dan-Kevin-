<?php 
include_once $_SERVER['DOCUMENT_ROOT'].'/CRUD/services/connection.php';
if(isset($_GET['id'])){
    if($_GET['id']!= NULL){
        $id = $_GET['id'];
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $user_id = $_POST['user_id'];
        $role = $_POST['role'];
        $sql = "UPDATE users SET nama = '$nama', username = '$username', user_id = $user_id, role = '$role' WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            header('Location: /CRUD/app/daftar_user.php'); 
        }else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();
    }
}
?>