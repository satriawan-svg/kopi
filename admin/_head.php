<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin <?=CAFE?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=BASE?>assets/css/style.css"></head><body><div class="adm">
<div class="side"><b>ADMIN CAFE</b><br><br><a href="index.php">Dashboard</a><a href="products.php">Daftar Menu</a><a href="product_form.php">+ Tambah Menu</a><a href="<?=BASE?>" target="_blank">Lihat Website</a>
<form method="post" action="logout.php"><?=csrf_field()?><button class="btn sm red">Logout</button></form></div><div class="main">
