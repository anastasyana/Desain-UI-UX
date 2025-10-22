<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Pemesanan Produk</title>
  <link rel="stylesheet" href="output.css">
</head>
<body>
  <div class="output-container">
    <h1>TERIMA KASIH!</h1>
    <p>Terima kasih telah memesan produk dari <b>Toko Online Kami</b>. Berikut detail pesanan Anda:</p>

    <h2>Informasi Pemesan</h2>
    <p><b>Nama:</b> <?= $_POST['nama'] ?></p>
    <p><b>Alamat:</b> <?= $_POST['alamat'] ?></p>
    <p><b>Nomor Telepon:</b> <?= $_POST['telepon'] ?></p>
    <p><b>Email:</b> <?= $_POST['email'] ?></p>
    <p><b>Instruksi Pengiriman:</b> <?= $_POST['instruksi'] ?></p>

    <h2>Detail Produk</h2>
    <p><b>Jenis Produk:</b> <?= $_POST['produk'] ?></p>
    <p><b>Warna:</b>
      <?php
        if (!empty($_POST['warna'])) {
          echo implode(", ", $_POST['warna']);
        } else {
          echo "Tidak ada warna dipilih.";
        }
      ?>
    </p>
    <p><b>Jumlah:</b> <?= $_POST['jumlah'] ?></p>

    <p class="note">Pesanan ini hanya untuk simulasi tugas. Tidak ada produk yang benar-benar dikirimkan.</p>
  </div>
</body>
</html>