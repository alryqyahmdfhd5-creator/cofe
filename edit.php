<?php include "header.php";
$id=$_GET['id'];
$p=$conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if(isset($_POST['save'])){
 $conn->query("UPDATE products SET name='{$_POST['name']}',price='{$_POST['price']}' WHERE id=$id");
 header("Location: products.php");
}?>
<div class="box"><form method="post">
<input name="name" value="<?=$p['name']?>">
<input name="price" value="<?=$p['price']?>">
<button name="save">حفظ</button></form></div>