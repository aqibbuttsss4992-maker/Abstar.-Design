<?php include 'db.php';
if(isset($_POST['upload'])){
$img=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];
$desc=$_POST['desc'];
move_uploaded_file($tmp,"images/$img");
mysqli_query($conn,"INSERT INTO designs(image,description) VALUES('$img','$desc')");
header('Location: admin.php');
}
?>