<?php include 'config.php'; $q=mysqli_query($conn,"SELECT * FROM produk"); ?>
<!DOCTYPE html><html><body><h2>Admin Produk</h2><a href="tambah.php">Tambah</a><table border="1">
<tr><th>Nama</th><th>Harga</th></tr>
<?php while($d=mysqli_fetch_assoc($q)){ ?><tr><td><?= $d['nama'] ?></td><td><?= $d['harga'] ?></td></tr><?php } ?>
</table></body></html>