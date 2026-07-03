<?php
require '../config.php';require_admin();$base_path='../';
$id=(int)($_GET['id']??0);$product=['name'=>'','slug'=>'','description'=>'','price'=>'','category'=>'','sizes'=>'S,M,L,XL','colors'=>'Black','stock'=>0,'image'=>'assets/images/black-hoodie.svg','featured'=>0];
if($id){$stmt=$pdo->prepare('SELECT * FROM products WHERE id=?');$stmt->execute([$id]);$product=$stmt->fetch();if(!$product) die('Product not found');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $data=[trim($_POST['name']??''),trim($_POST['slug']??''),trim($_POST['description']??''),(float)($_POST['price']??0),trim($_POST['category']??''),trim($_POST['sizes']??''),trim($_POST['colors']??''),(int)($_POST['stock']??0),trim($_POST['image']??''),isset($_POST['featured'])?1:0];
 if(!$data[0]||!$data[1]||!$data[2]||$data[3]<=0||!$data[4]){$_SESSION['flash']='Please fill required product fields.';header('Location: product_form.php'.($id?'?id='.$id:''));exit;}
 if($id){$stmt=$pdo->prepare('UPDATE products SET name=?,slug=?,description=?,price=?,category=?,sizes=?,colors=?,stock=?,image=?,featured=? WHERE id=?');$stmt->execute([...$data,$id]);$_SESSION['flash']='Product updated.';}
 else{$stmt=$pdo->prepare('INSERT INTO products (name,slug,description,price,category,sizes,colors,stock,image,featured) VALUES (?,?,?,?,?,?,?,?,?,?)');$stmt->execute($data);$_SESSION['flash']='Product added.';}
 header('Location: products.php');exit;
}
$page_title=($id?'Edit':'Add').' Product | VenuB Store';include '../includes/header.php';
?>
<div class="admin-layout"><aside class="admin-sidebar"><h3>Admin Panel</h3><a href="index.php">Dashboard</a><a href="products.php">Products</a><a href="product_form.php">Add Product</a><a href="orders.php">Orders</a><a href="../index.php">Back to Store</a></aside><section><div class="section-title"><h2><?= $id?'Edit':'Add' ?> Product</h2></div><form method="post" class="card product-body form-grid"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><label>Name<input class="input" name="name" value="<?= e($product['name']) ?>" required></label><label>Slug<input class="input" name="slug" value="<?= e($product['slug']) ?>" required></label><label>Description<textarea name="description" required><?= e($product['description']) ?></textarea></label><label>Price<input class="input" type="number" step="0.01" min="0" name="price" value="<?= e($product['price']) ?>" required></label><label>Category<input class="input" name="category" value="<?= e($product['category']) ?>" required></label><label>Sizes comma separated<input class="input" name="sizes" value="<?= e($product['sizes']) ?>"></label><label>Colors comma separated<input class="input" name="colors" value="<?= e($product['colors']) ?>"></label><label>Stock<input class="input" type="number" min="0" name="stock" value="<?= e($product['stock']) ?>"></label><label>Image path<input class="input" name="image" value="<?= e($product['image']) ?>"></label><label class="option"><input type="checkbox" name="featured" <?= (int)$product['featured']?'checked':'' ?>> Featured product</label><button class="btn">Save Product</button></form></section></div>
<?php include '../includes/footer.php'; ?>
