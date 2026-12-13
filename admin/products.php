<?php require '_auth.php';
if($_SERVER['REQUEST_METHOD']==='POST'&&($_POST['action']??'')==='delete'){ csrf_check(); $id=(int)$_POST['id'];
  // HAPUS: ambil nama file dulu, hapus file fisik, lalu hapus baris DB
  $s=$pdo->prepare('SELECT image_path FROM products WHERE id=?');$s->execute([$id]);
  if($r=$s->fetch()){delete_photo($r['image_path']);$pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);}
  header('Location: products.php');exit;}
$rows=$pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll(); include '_head.php'; ?>
<h2>Daftar Menu</h2><a class="btn gold" href="product_form.php">+ Tambah Menu</a><br><br>
<table class="tbl"><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
<?php foreach($rows as $p):?><tr><td><img src="<?=e(img_url($p['image_path']))?>" alt=""></td><td><b><?=e($p['name'])?></b></td><td><?=e($p['category'])?></td><td><?=rp($p['price'])?></td><td><?=e($p['status'])?></td>
<td><a class="btn dark sm" href="product_form.php?id=<?=$p['id']?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return confirm('Hapus menu dan fotonya?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn red sm">Hapus</button></form></td></tr><?php endforeach?></table>
<?php include '_foot.php'; ?>
