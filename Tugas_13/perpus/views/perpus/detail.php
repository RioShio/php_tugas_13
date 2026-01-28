<?php include 'views/layout/header.php'; ?>
<?php include 'views/layout/sidebar.php'; ?>

<main>
    <h2>Detail Buku</h2>
    <hr>
    <?php if($item): ?>
        <p><strong>Judul:</strong> <?= $item['judul'] ?></p>
        <p><strong>Penulis:</strong> <?= $item['penulis'] ?></p>
        <p><strong>Penerbit:</strong> <?= $item['penerbit'] ?></p>
        <p><strong>Tahun Terbit:</strong> <?= $item['tahun_terbit'] ?></p>
        <p><strong>Stok:</strong> <?= $item['stok'] ?> unit</p>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>
    
    <br>
    <a href="index.php"> Kembali ke Daftar</a>
</main>

<?php include 'views/layout/footer.php'; ?>