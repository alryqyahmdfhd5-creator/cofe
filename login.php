<?php include "config.php";
if(isset($_POST['login'])){
 $u=$_POST['username']; $p=$_POST['password'];
 $q=$conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
 if($q->num_rows>0){ $_SESSION['user']=$u; header("Location: index.php"); }
 else echo "البيانات غلط";
}?>
<link rel="stylesheet" href="style.css">
<div class="box"><h2>دخول VIP CAFE</h2>
<form method="post">
<input name="username" placeholder="اسم المستخدم">
<input name="password" type="password" placeholder="كلمة السر">
<button name="login">دخول</button>
</form></div>