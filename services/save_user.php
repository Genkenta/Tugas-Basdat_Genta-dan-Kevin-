<?php include_once $_SERVER['DOCUMENT_ROOT'].'/CRUD/services/connection.php'; ?>
<?php 
if(isset($_POST['username']) && isset($_POST['password']) && isset($_POST['role']) && isset($_POST['user_id'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $user_id = $_POST['user_id'];
    $password = sha1($_POST['password']);
    $sql = "INSERT INTO users (nama, username, role, password, user_id) VALUES('$nama','$username','$role','$password',$user_id)";
    if ($conn->query($sql) === TRUE) {
        header('Location: /CRUD/app/daftar_user.php'); 
    }else{
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();    
}else{
    echo "Terjadi Kesalahan Saat Menambah Data";
}
?>