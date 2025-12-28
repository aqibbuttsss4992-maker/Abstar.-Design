<?php session_start();
if(isset($_POST['login'])){
if($_POST['user']=='admin' && $_POST['pass']=='12345'){
$_SESSION['admin']=1;header('Location: admin.php');}
}
?>
<form method="post">
<input name="user" placeholder="Username">
<input type="password" name="pass" placeholder="Password">
<button name="login">Login</button>
</form>
