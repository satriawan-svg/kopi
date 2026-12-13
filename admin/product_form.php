<?php require '_auth.php';
// Satu file untuk TAMBAH (tanpa ?id) dan EDIT (?id=..)
$id=(int)($_GET['id']??0);
$p=['name'=>'','category'=>'Kopi','price'=>'','description'=>'','status'=>'tersedia','image_path'=>null];
if($id){$s=$pdo->prepare('SELECT * FROM products WHERE id=?');$s->execute([$id]);$p=$s->fetch()?:die('Menu tidak ditemukan');}
$errs=[];
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $d=['name'=>trim($_POST['name']),'category'=>$_POST['category'],'price'=>(int)$_POST['price'],'description'=>trim($_POST['description']),'status'=>$_POST['status']];
  if($d['name']==='')$errs[]='Nama menu wajib diisi.';
  if(!in_array($d['category'],CATEGORIES))$errs[]='Kategori tidak valid.';
  if($d['price']<=0)$errs[]='Harga harus lebih dari 0.';
  if(!in_array($d['status'],['tersedia','habis']))$errs[]='Status tidak valid.';
  if(!$errs){
    // (b) Upload / ganti foto: foto lama otomatis dihapus bila ada foto baru
    [$img,$uerr]=handle_upload($p['image_path']);
    if($uerr)$errs[]=$uerr; else{
      $d['image_path']=$img;
      if($id){$d['id']=$id;$pdo->prepare('UPDATE products SET name=:name,category=:category,price=:price,description=:description,status=:status,image_path=:image_path WHERE id=:id')->execute($d);}
      else{$pdo->prepare('INSERT INTO products(name,category,price,description,status,image_path) VALUES(:name,:category,:price,:description,:status,:image_path)')->execute($d);$id=(int)$pdo->lastInsertId();}
      header("Location: products.php");exit;}
  }
  $p=array_merge($p,$d);}
include '_head.php'; $v=fn($k)=>e($p[$k]??''); ?>
<h2><?=$id?'Edit':'Tambah'?> Menu</h2><?php foreach($errs as $x)echo "<p class='err'>".e($x)."</p>"?>
<!-- (a) FORM UPLOAD FOTO: enctype multipart wajib; name="product_photo" -->
<form method="post" enctype="multipart/form-data" class="fgrid"><?=csrf_field()?>
 <label>Nama menu<input name="name" value="<?=$v('name')?>" required></label>
 <label>Kategori<select name="category"><?php foreach(CATEGORIES as $c)echo "<option ".($p['category']==$c?'selected':'').">".e($c)."</option>"?></select></label>
 <label>Harga (Rp)<input type="number" name="price" min="1" value="<?=$v('price')?>" required></label>
 <label>Status<select name="status"><option value="tersedia" <?=$p['status']=='tersedia'?'selected':''?>>Tersedia</option><option value="habis" <?=$p['status']=='habis'?'selected':''?>>Habis</option></select></label>
 <label class="w">Deskripsi<textarea name="description"><?=$v('description')?></textarea></label>
 <label class="w">Foto produk <?=$id?'(kosongkan jika tidak ingin mengganti)':''?>
  <?php if($id):?><br><img class="cur" src="<?=e(img_url($p['image_path']))?>" alt="Foto saat ini"><br><?php endif?>
  <input type="file" name="product_photo" accept="image/*"><span class="muted">jpg, jpeg, png, webp · maks 2 MB</span></label>
 <div class="w"><button class="btn gold">Simpan</button> <a href="products.php">Kembali</a></div></form>
<?php include '_foot.php'; ?>
