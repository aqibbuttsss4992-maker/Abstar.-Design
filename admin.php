<?php session_start();
if(!isset($_SESSION['admin'])){header('Location: login.php');}
?>
<form action="upload.php" method="post" enctype="multipart/form-data">
<input type="file" name="image">
<textarea name="desc" placeholder="Description"></textarea>
<button name="upload">Upload</button>
</form>
<a href="logout.php">Logout</a>
