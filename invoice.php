<?php include "header.php"; $id=$_GET['id'];
$o=$conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc(); ?>
<div class="box"><h2>فاتورة VIP CAFE رقم <?=$id?></h2>
<p>الزبون: <?=$o['customer']?></p><table>
<tr><th>المنتج</th><th>السعر</th></tr>
<?php $r=$conn->query("SELECT * FROM order_items WHERE order_id=$id");
while($row=$r->fetch_assoc()) echo "<tr><td>{$row['product_name']}</td><td>{$row['price']}</td></tr>"; ?>
</table><h3>المجموع: <?=$o['total']?> ريال</h3>
<button onclick="window.print()">طباعة</button></div>