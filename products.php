<?php include "header.php";
if(isset($_POST['add'])){
 $img=$_FILES['image']['name'];
 move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$img);
 $conn->query("INSERT INTO products(name,category,price,image) VALUES('{$_POST['name']}','{$_POST['category']}','{$_POST['price']}','$img')");
}
if(isset($_GET['del'])) $conn->query("DELETE FROM products WHERE id=".$_GET['del']);
$search=$_GET['search'] ?? '';
?>
<div class="box">
<form method="post" enctype="multipart/form-data">
<input name="name" placeholder="اسم المنتج" required>
<select name="category"><option>قهوة</option><option>شاي</option><option>عصير</option><option>حلويات</option></select>
<input name="price" type="number" step="0.01" placeholder="السعر" required>
<input name="image" type="file" required>
<button name="add">إضافة</button></form>
<form><input name="search" placeholder="ابحث عن منتج" value="<?=$search?>"><button>بحث</button></form>
</div>
<div class="grid">
<?php $r=$conn->query("SELECT * FROM products WHERE name LIKE '%$search%'");
while($row=$r->fetch_assoc()){ ?>
<div class="card"><img src="uploads/<?=$row['image']?>">
<h3><?=$row['name']?></h3><p><?=$row['category']?> - <?=$row['price']?> ريال</p>
<a href="cart.php?add=<?=$row['id']?>">أضف للسلة</a><br>
<a href="edit.php?id=<?=$row['id']?>">تعديل</a>
<a href="?del=<?=$row['id']?>">حذف</a></div>
<?php } ?></div>