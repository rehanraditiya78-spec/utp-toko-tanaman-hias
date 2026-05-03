<?php include 'config.php';
if(isset($_POST['simpan'])){
mysqli_query($conn,"INSERT INTO produk(nama,harga,stok,deskripsi) VALUES('$_POST[nama]','$_POST[harga]','$_POST[stok]','$_POST[deskripsi]')");
header("Location: admin.php"); } ?>
<form method="post">
<input name="nama" placeholder="Nama">
<input name="harga" placeholder="Harga">
<input name="stok" placeholder="Stok">
<textarea name="deskripsi"></textarea>
<button name="simpan">Simpan</button></form>