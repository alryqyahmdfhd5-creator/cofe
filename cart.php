<?php include "header.php";
if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
if(isset($_GET['add'])) $_SESSION['cart'][]=$_GET['add'];
if(isset($_GET['clear'])) $_SESSION['cart']=[];
$total=0; $items=[];
foreach($_SESSION['cart'] as $id){
 $p=$conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
 $items[]=$p; $total+=$p['price'];
}
if(isset($_POST['checkout']) && $total>0){
 $conn->query("INSERT INTO orders(customer,total) VALUES('{$_POST['customer']}',$total)");
 $oid=$conn->insert_id;
 foreach($items as $p) $conn->query("INSERT INTO order_items(order_id,product_name,price,qty) VALUES($oid,'{$p['name']}',{$p['price']},1)");
 $_SESSION['cart']=[];
 header("Location: invoice.php?id=$oid");
}?>
<div class="box"><h2>السلة</h2>
<?php foreach($items as $p) echo $p['name']." - ".$p['price']." ريال<br>"; ?>
<h3>المجموع: <?=$total?> ريال</h3>
<form method="post"><input name="customer" placeholder="اسم الزبون" required>
<button name="checkout">إتمام الطلب</button></form>
<a href="?clear=1">إفراغ السلة</a></div>