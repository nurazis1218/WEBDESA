<?php
include 'koneksi.php'; // Menghubungkan ke database
$email = $_POST['email']; // Mengambil data 'email' dari form
$password = $_POST['password']; // Mengambil data 'password' dari form

$query = mysqli_query($koneksi, "SELECT * FROM data_admin WHERE email='$email' AND password='$password'"); // Query untuk memeriksa kecocokan data

$cek = mysqli_num_rows($query); // Menghitung jumlah baris hasil query

if($cek > 0){ // Jika ada data yang cocok
    header("location: dashboardAdmin.php"); // Redirect ke halaman dashboard
} else {
    echo "<script>
    alert('Login gagal! Password atau username anda salah. Silakan coba lagi.');
    window.location.href = 'admin.html'; // Ganti dengan halaman login Anda
</script>"; // Pesan gagal login
}
 ?>