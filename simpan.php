<?php
include 'koneksi.php';
$nama = $_POST['nama'];
$kontak = $_POST['kontak'];
$kategori = $_POST['kategori'];
$laporan = $_POST['laporan'];

mysqli_query($koneksi, "INSERT INTO laporan (nama, kontak, kategori, laporan) VALUES ('$nama', '$kontak', '$kategori', '$laporan')");

echo "<script>
    alert('Laporan berhasil dikirim!');
    window.location.href = 'formPengaduan.html'; // Ganti dengan halaman form Anda
</script>";
?>