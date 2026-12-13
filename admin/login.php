<?php require_once __DIR__.'/../config/config.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $s=$pdo->prepare('SELECT * FROM admins WHERE username=?');$s->execute([trim($_POST['username']??'')]);$a=$s->fetch();
  if($a&&password_verify($_POST['password']??'',$a['password_hash'])){   // verifikasi password
    session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];header('Location: index.php');exit;}
  $err='Username atau password salah.';}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title>
<link rel="stylesheet" href="<?=BASE?>assets/css/style.css"></head><body><div class="login"><h2>Login Admin</h2>
<?php if($err)echo "<p class='err'>$err</p>"?><form method="post"><?=csrf_field()?>
<p><input name="username" placeholder="Username" required></p><p><input name="password" type="password" placeholder="Password" required></p><button class="btn dark full">Masuk</button></form></div></body></html>
