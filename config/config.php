<?php
// ===== Konfigurasi =====
session_start();
const DB_HOST='localhost', DB_NAME='cafe_kopi', DB_USER='root', DB_PASS='';
const BASE='/kopi/';                          // sesuaikan dengan nama folder di htdocs
const CAFE='Kopi Selong';
const WA_NUMBER='6281234567890';              // nomor WhatsApp cafe (format 62...)
const UPLOAD_DIR=__DIR__.'/../assets/uploads/menu/';   // folder fisik upload
const MAX_SIZE=2*1024*1024;                   // 2 MB
const CATEGORIES=['Kopi','Non-Kopi','Pastry'];

$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,
  [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);

function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function rp($n){return 'Rp '.number_format((float)$n,0,',','.');}
function csrf_field(){$_SESSION['csrf']??=bin2hex(random_bytes(32));return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function csrf_check(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??''))die('CSRF token tidak valid.');}

// (c) URL foto produk + FALLBACK: kosong di DB atau file tidak ada di server -> gambar default
function img_url($file){
  return BASE.(($file&&is_file(UPLOAD_DIR.$file))?'assets/uploads/menu/'.$file:'assets/img/no-image.svg');
}

// (b) Proses upload/ganti foto. $old = file lama (saat edit). Return [namaFileBaru|null, pesanError|null]
function handle_upload(?string $old=null):array{
  $f=$_FILES['product_photo']??null;
  if(!$f||$f['error']===UPLOAD_ERR_NO_FILE)return [$old,null];        // tidak upload -> pertahankan foto lama
  if($f['error']!==UPLOAD_ERR_OK)return [$old,'Upload foto gagal.'];
  $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
  if(!in_array($ext,['jpg','jpeg','png','webp'])||!@getimagesize($f['tmp_name']))return [$old,'Foto harus jpg, jpeg, png, atau webp.'];
  if($f['size']>MAX_SIZE)return [$old,'Ukuran foto maksimal 2 MB.'];
  $new='menu_'.bin2hex(random_bytes(8)).'.'.$ext;                        // nama unik
  if(!move_uploaded_file($f['tmp_name'],UPLOAD_DIR.$new))return [$old,'Foto gagal disimpan.'];
  delete_photo($old);                                                    // hapus foto lama
  return [$new,null];
}
function delete_photo(?string $file){
  if($file&&is_file(UPLOAD_DIR.basename($file)))@unlink(UPLOAD_DIR.basename($file));
}
