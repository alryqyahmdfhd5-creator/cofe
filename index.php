<?php include "header.php";
$products=$conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
$orders=$conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$sales=$conn->query("SELECT SUM(total) s FROM orders")->fetch_assoc()['s'] ?? 0;
?>
<div class="box"><h2>لوحة التحكم</h2>
<p>المنتجات: <?=$products?></p>
<p>الطلبات: <?=$orders?></p>
<p>المبيعات: <?=$sales?> ريال</p></div>