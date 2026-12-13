<?php require 'config/config.php';
$items=$pdo->query('SELECT * FROM products ORDER BY status="habis",category,name')->fetchAll(); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=CAFE?> — Kopi & Pastry</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=BASE?>assets/css/style.css"></head><body>
<header class="nav"><div class="wrap"><a class="logo" href="<?=BASE?>">☕ <?=CAFE?></a><a href="#menu" class="muted">Menu</a></div></header>
<section class="hero"><div class="wrap"><p class="eyebrow">Specialty Coffee · Lombok Timur</p>
 <h1>Secangkir hangat untuk setiap cerita.</h1><p>Biji pilihan, diseduh dengan teliti, disajikan dengan ramah.</p>
 <a class="btn gold" href="#menu">Jelajahi Menu</a>
 <div class="info"><span>🕗 Setiap hari 08.00–22.00 WITA</span><span>📍 Jl. Raya Selong, Lombok Timur</span></div></div></section>

<section class="wrap sec" id="menu"><h2>Menu Kami</h2>
 <div class="tools"><input id="q" placeholder="Cari menu..."><span id="chips" style="display:flex;gap:8px;flex-wrap:wrap">
  <button class="chip on" data-c="">Semua</button><?php foreach(CATEGORIES as $c):?><button class="chip" data-c="<?=e($c)?>"><?=e($c)?></button><?php endforeach?></span></div>
 <div class="grid" id="grid"><?php foreach($items as $p): ?>
  <!-- (c) Tampilan foto produk, dengan fallback bila foto kosong / file hilang -->
  <div class="card <?=$p['status']?>" data-cat="<?=e($p['category'])?>" data-name="<?=e(strtolower($p['name']))?>"
       data-p='<?=e(json_encode(['id'=>$p['id'],'name'=>$p['name'],'price'=>(int)$p['price'],'desc'=>$p['description'],'img'=>img_url($p['image_path']),'status'=>$p['status']]))?>'>
   <div class="img"><img loading="lazy" src="<?=e(img_url($p['image_path']))?>" alt="<?=e($p['name'])?>" onerror="this.src='<?=BASE?>assets/img/no-image.svg'">
    <span class="badge <?=$p['status']?>"><?=$p['status']==='tersedia'?'Tersedia':'Habis'?></span></div>
   <div class="body"><small><?=e($p['category'])?></small><h3><?=e($p['name'])?></h3><p><?=e($p['description'])?></p><p class="price"><?=rp($p['price'])?></p></div></div>
 <?php endforeach?></div><p id="empty" class="muted" hidden>Menu tidak ditemukan.</p></section>

<div class="modal" id="modal"><div class="mbox"><img id="mImg" alt=""><div class="mbody"><h2 id="mName"></h2><p class="price" id="mPrice"></p><p id="mDesc" class="muted"></p>
 <label>Jumlah</label><input id="mQty" type="number" min="1" value="1"><label>Catatan (mis. less sugar)</label><textarea id="mNote"></textarea><br>
 <button class="btn gold full" id="mAdd">Tambah ke Keranjang</button><br><button class="btn full" onclick="modal.classList.remove('on')">Tutup</button></div></div></div>
<div class="cartbar" id="bar"><button class="btn dark" id="send"></button></div>
<footer class="foot"><?=CAFE?> · Jl. Raya Selong, Lombok Timur · 08.00–22.00 WITA</footer>

<script>
const $=s=>document.querySelector(s),cards=[...document.querySelectorAll('.card')],rp=n=>'Rp '+n.toLocaleString('id-ID');
let cat='',cart=[],cur=null;
// Filter kategori + pencarian
function filter(){const q=$('#q').value.toLowerCase();let n=0;cards.forEach(c=>{const ok=(!cat||c.dataset.cat===cat)&&c.dataset.name.includes(q);c.hidden=!ok;n+=ok});$('#empty').hidden=n>0}
$('#q').oninput=filter;
document.querySelectorAll('.chip').forEach(b=>b.onclick=()=>{document.querySelectorAll('.chip').forEach(x=>x.classList.remove('on'));b.classList.add('on');cat=b.dataset.c;filter()});
// Modal detail
cards.forEach(c=>c.onclick=()=>{cur=JSON.parse(c.dataset.p);mImg.src=cur.img;mName.textContent=cur.name;mPrice.textContent=rp(cur.price);mDesc.textContent=cur.desc;mQty.value=1;mNote.value='';
 mAdd.disabled=cur.status==='habis';mAdd.textContent=cur.status==='habis'?'Menu sedang habis':'Tambah ke Keranjang';modal.classList.add('on')});
modal.onclick=e=>{if(e.target===modal)modal.classList.remove('on')};
// Keranjang sederhana -> pesan WhatsApp
mAdd.onclick=()=>{cart.push({n:cur.name,q:+mQty.value||1,p:cur.price,note:mNote.value.trim()});modal.classList.remove('on');upd()};
function upd(){bar.classList.toggle('on',cart.length>0);send.textContent='Pesan via WhatsApp ('+cart.length+' item · '+rp(cart.reduce((s,i)=>s+i.p*i.q,0))+')'}
send.onclick=()=>{let t='Halo <?=CAFE?>, saya ingin memesan:\n'+cart.map(i=>'- '+i.q+'x '+i.n+(i.note?' ('+i.note+')':'')).join('\n')+'\nTotal: '+rp(cart.reduce((s,i)=>s+i.p*i.q,0));
 window.open('https://wa.me/<?=WA_NUMBER?>?text='+encodeURIComponent(t),'_blank')};
</script></body></html>
