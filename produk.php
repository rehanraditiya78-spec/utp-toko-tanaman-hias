<?php include 'config.php'; $q=mysqli_query($conn,"SELECT * FROM produk"); ?>
<!DOCTYPE html><html><head><meta charset="utf-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4"><h2>Produk</h2><div class="row">
<?php while($d=mysqli_fetch_assoc($q)){ ?>
<div class="col-md-4 mb-3"><div class="card"><div class="card-body">
<h5><?= $d['nama'] ?></h5><p>Rp<?= number_format($d['harga']) ?></p>
<a href="detail.php?id=<?= $d['id'] ?>" class="btn btn-success">Detail</a>
</div></div></div><?php } ?>
</div></div></body></html>