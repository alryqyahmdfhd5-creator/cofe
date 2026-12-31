<?php include "header.php"; ?>
<div class="box"><h2>الطلبات</h2><table>
<tr><th>رقم</th><th>الزبون</th><th>المجموع</th><th>التاريخ</th><th>فاتورة</th></tr>
<?php $r=$conn->query("SELECT * FROM orders ORDER BY id DESC");
while($row=$r->fetch_assoc()){ ?>
<tr><td><?=$row['id']?></td><td><?=$row['customer']?></td><td><?=$row['total']?></td>
<td><?=$row['created_at']?></td><td><a href="invoice.php?id=<?=$row['id']?>">عرض</a></td></tr>
<?php } ?></table></div>