<?php require '_auth.php'; include '_head.php';
$n=fn($w)=>(int)$pdo->query("SELECT COUNT(*) FROM products $w")->fetchColumn(); ?>
<h2>Dashboard</h2><div class="stats">
<div class="stat">Menu Aktif (Tersedia)<b><?=$n("WHERE status='tersedia'")?></b></div>
<div class="stat">Menu Habis<b><?=$n("WHERE status='habis'")?></b></div>
<div class="stat">Total Produk<b><?=$n('')?></b></div></div>
<a class="btn gold" href="product_form.php">+ Tambah Menu</a>
<?php include '_foot.php'; ?>
