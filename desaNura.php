<?php 
include 'koneksi.php';
  // Query untuk mendapatkan total pendapatan dan belanja dari tabel apbdes_pendapatan
  $pendapatan = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total_pendapatan FROM apbdes_pendapatan;");
  $belanja = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total_belanja FROM apbdes_belanja;");
  $data_pendapatan = mysqli_fetch_assoc($pendapatan);
  $data_belanja = mysqli_fetch_assoc($belanja);
  $total_pendapatan = $data_pendapatan['total_pendapatan'];
  $total_belanja = $data_belanja['total_belanja'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Desa Nura</title>
     <link rel="stylesheet" href="style-main.css" />
</head>
<body>
    <div class="header">
      <div class="logo">
        <img src="Logo Desa Nura.png" alt="Logo" class="logo"/>
      </div>
    <div class="title">
    <h3>PEMERINTAH DESA NURA</h3>
    <h4>Bersatu, Berkarya, Berdaya</h4>
    </div>
        <nav class="nav-wrapper">
      <ul class="nav"> 
        <li><a href="#" class="active">Beranda</a></li>
        <li><a href="profilDesa.html">Profil Desa</a></li>
        <li><a href="infografisDesa.html">Infografis</a></li>
        <li><a href="belanjaDesa.html">Belanja</a></li>
        <li><a href="beritaDesa.html">Berita</a></li>
        <li><a href="formPengaduan.html">Pengaduan</a></li>
      </ul>
    </nav>
  </div>
  <section id="beranda"></section>
 <div class="header-image">
    <img src="slide1.png" alt="Desa Nura"/>
    <div class="image-overlay">
      <h2>Selamat Datang di Website Resmi Desa Nura</h2>
  <h3>Situs informasi dan pelayanan masyarakat Desa Nura</h3>
    </div>
  </div>
  <div class="subJudul">
    <h2>TENTANG DESA</h2>
    <h3>Melalui website ini Anda dapat menjelajahi segala hal <br>   yang terkait dengan Desa. 
      Aspek pemerintahan, penduduk,<br> demografi, potensi Desa, dan juga berita tentang Desa.</h3>
  </div>
  <div class="kotak">
    <div class="sambutan-wrapper">
  <!-- Foto Kepala Desa -->
  <img src="Kepala Desa.jpg" alt="Kepala Desa" class="fotoKades"/>
  
  <!-- Teks Sambutan -->
  <div class="sambutan">
    <h2>SAMBUTAN KEPALA DESA</h2>
    <h3>
      Assalamualaikum Warahmatullahi Wabarakatuh, <br>
Puji syukur kita panjatkan ke hadirat Allah Subhanahu Wa Ta’ala, karena atas limpahan rahmat dan karunia-Nya, Website Resmi Desa Nura ini dapat hadir sebagai sarana informasi dan komunikasi bagi seluruh masyarakat.
Dengan adanya website ini, Pemerintah Desa Nura berharap dapat memberikan pelayanan yang lebih cepat, transparan, dan terbuka. Website ini juga menjadi media untuk menyampaikan berbagai informasi penting mengenai pemerintahan desa, kegiatan pembangunan, potensi desa, serta layanan publik yang tersedia bagi masyarakat.
Kami mengajak seluruh warga Desa Nura untuk ikut berpartisipasi aktif dalam memanfaatkan website ini, baik sebagai sarana memperoleh informasi maupun sebagai media aspirasi demi kemajuan desa kita tercinta. Semoga melalui kebersamaan, gotong royong, dan kerja sama yang baik, Desa Nura dapat terus berkembang menjadi desa yang mandiri, maju, dan sejahtera.
Akhir kata, mari kita jaga persatuan dan kekompakan dalam membangun Desa Nura yang lebih baik.<br>
Wassalamualaikum Warahmatullahi Wabarakatuh.
<br><br>
Kepala Desa Nura<br>
Nasirin Andianto
    </h3>
  </div>
</div>
  </div>
  <div class="subJudul">
    <h2>ADMINISTRASI PENDUDUK</h2>
    <h3>Sebuah sistem digital yang dirancang untuk memudahkan pengelolaan data serta informasi <br> kependudukan, sekaligus mendukung pemanfaatannya dalam memberikan layanan publik <br> yang lebih cepat, tepat, dan efisien.</h3>
  </div>
  <!-- Statistik Penduduk Sederhana -->
<div class="statistik-sederhana"> 
  <table class="tabel-statistik">
    <tr>
      <td>
        <span class="angka-besar">1.890</span>
        <span class="label-data">Penduduk</span>
      </td>
      <td>
        <span class="angka-besar">930</span>
        <span class="label-data">Laki-Laki</span>
      </td>
      <td>
        <span class="angka-besar">436</span>
        <span class="label-data">Kepala Keluarga</span>
      </td>
      <td>
        <span class="angka-besar">960</span>
        <span class="label-data">Perempuan</span>
      </td>
    </tr>
    <tr>
      <td>
         <span class="angka-besar">0</span>
        <span class="label-data">Penduduk Sementara</span>
      </td>
      <td>
        <img src="rumah.png" alt="Icon Rumah" class="statistik-sederhana"/>
      </td>
      <td>
        <img src="penduduk.png" alt="Icon Penduduk" class="statistik-sederhana"/>
      </td>
      <td>
        <span class="angka-besar">2</span>
        <span class="label-data">Mutasi Penduduk</span>
      </td>
    </tr>
  </table>
</div>
  <div class="subJudul">
    <h2>APB Desa 2025</h2>
    <h3>Informasi detail mengenai Anggaran Pendapatan dan Belanja Desa tahun 2025 akan segera tersedia.</h3>
  </div>
  <div class="apbdes-container">
  <img src="iconAPBDes.png" class="image-apbdes"/>
  
  <div class="kotak-wrapper">
    <!-- Kotak Pendapatan -->
    <div class="kotakapbdes">
      <h3 class="kotak-judul">Pendapatan</h3>
      <h2 class="kotak-angka">Rp. <?php echo number_format($total_pendapatan, 2, ',', '.'); ?></h2>
    </div>
    
    <!-- Kotak Belanja -->
    <div class="kotakapbdes">
      <h3 class="kotak-judul">Belanja</h3>
      <h2 class="kotak-angka">Rp. <?php echo number_format($total_belanja, 2, ',', '.'); ?></h2>
    </div>
  </div>
</div>
  <div class="subJudul">
    <h2>BERITA DESA</h2>
    <h3>Menyampaikan pembaruan tentang peristiwa, berita, dan artikel-artikel jurnalistik seputar Desa Nura</h3>
  </div>
  <!-- Section Berita Desa -->
<section class="section-berita">
  <div class="grid-berita">
    <!-- Berita 1 - Seluruh kartu bisa diklik -->
    <a href="detail-berita1.html" class="kartu-berita">
      <img src="gotong royong.jpeg" alt="Kegiatan Gotong Royong" class="gambar-berita">
      <div class="konten-berita">
        <div class="tanggal-berita">15 Desember 2024</div>
        <h3 class="judul-berita">Gotong Royong Membersihkan Lingkungan Desa</h3>
        <p class="deskripsi-berita">Warga Desa Nura bersama-sama membersihkan lingkungan dalam rangka memperingati hari lingkungan hidup.</p>
      </div>
    </a>

    <!-- Berita 2 - Seluruh kartu bisa diklik -->
    <a href="detail-berita2.html" class="kartu-berita">
      <img src="pelatihan umkm.jpeg" alt="Pelatihan UMKM" class="gambar-berita">
      <div class="konten-berita">
        <div class="tanggal-berita">10 Desember 2024</div>
        <h3 class="judul-berita">Pelatihan UMKM untuk Meningkatkan Ekonomi Warga</h3>
        <p class="deskripsi-berita">Pemerintah desa mengadakan pelatihan UMKM bagi warga untuk meningkatkan keterampilan dan pendapatan.</p>
      </div>
    </a>

    <!-- Berita 3 - Seluruh kartu bisa diklik -->
    <a href="detail-berita3.html" class="kartu-berita">
      <img src="pembangunan jalan.jpg" alt="Pembangunan Jalan" class="gambar-berita">
      <div class="konten-berita">
        <div class="tanggal-berita">5 Desember 2024</div>
        <h3 class="judul-berita">Pembangunan Jalan Desa Tahap Kedua Dimulai</h3>
        <p class="deskripsi-berita">Proyek pembangunan jalan desa tahap kedua resmi dimulai untuk meningkatkan akses transportasi.</p>
      </div>
    </a>
  </div>

  <!-- Link Lihat Semua Berita (teks biasa) -->
  <a href="" class="link-semua-berita">Lihat Semua Berita →</a>
</section>
   <div class="subJudul">
    <h2>BELI DARI DESA</h2>
    <h3>Layanan promosi produk UMKM yang mendukung pertumbuhan ekonomi masyarakat Desa.</h3>
  </div>
  <!-- Section Produk Desa -->
<section class="section-produk">

  <div class="grid-produk">
    <!-- Produk 1 -->
    <a href="detail-produk1.html" class="kartu-produk">
      <img src="madu.png" alt="Madu Hutan Asli" class="gambar-produk">
      <div class="konten-produk">
        <h3 class="nama-produk">Madu Hutan Asli Nura</h3>
        <p class="deskripsi-produk">Madu murni hasil peternakan lebah hutan desa Nura, tanpa bahan pengawet.</p>
        <div class="harga-produk">Rp 85.000</div>
      </div>
    </a>

    <!-- Produk 2 -->
    <a href="detail-produk2.html" class="kartu-produk">
      <img src="kripik.jpg" alt="Keripik Singkong" class="gambar-produk">
      <div class="konten-produk">
        <h3 class="nama-produk">Keripik Singkong Balado</h3>
        <p class="deskripsi-produk">Keripik singkong renyah dengan bumbu balado khas desa Nura.</p>
        <div class="harga-produk">Rp 15.000</div>
      </div>
    </a>

    <!-- Produk 3 -->
    <a href="detail-produk3.html" class="kartu-produk">
      <img src="kopi.png" alt="Kopi Arabika" class="gambar-produk">
      <div class="konten-produk">
        <h3 class="nama-produk">Kopi Arabika Nura</h3>
        <p class="deskripsi-produk">Kopi arabika pilihan dari perkebunan warga desa Nura, rasa rich dan aroma kuat.</p>
        <div class="harga-produk">Rp 45.000</div>
      </div>
    </a>

  <!-- Link Lihat Semua Produk -->
  <a href="semua-produk.html" class="link-semua-produk">Lihat Semua Produk →</a>
</section>
<div class="subJudul">
    <h2>GALERI DESA</h2>
    <h3>Menampilkan beragam kegiatan yang diadakan di Desa.</h3>
  </div>
  <!-- Section Galeri Desa -->
<section class="section-galeri">  
  <div class="grid-galeri">
    <!-- Gambar 1 -->
    <div class="item-galeri">
      <img src="galeri1.jpg" alt="Panorama Desa" class="gambar-galeri">
      <div class="caption-galeri">
        <p class="judul-galeri">Panorama Alam Desa Nura</p>
      </div>
    </div>

    <!-- Gambar 2 -->
    <div class="item-galeri">
      <img src="galeri2.jpg" alt="Kegiatan Warga" class="gambar-galeri">
      <div class="caption-galeri">
        <p class="judul-galeri">Kegiatan Gotong Royong Warga</p>
      </div>
    </div>

    <!-- Gambar 3 -->
    <div class="item-galeri">
      <img src="galeri3.jpg" alt="Pemandangan Sawah" class="gambar-galeri">
      <div class="caption-galeri">
        <p class="judul-galeri">Hamparan Sawah Desa</p>
      </div>
    </div>

  <!-- Link Lihat Semua Galeri -->
  <a href="semua-galeri.html" class="link-semua-galeri">Lihat Foto Lainnya →</a>
</section>
<!-- Footer Modern -->
<footer class="footer">
  <div class="footer-container">
    <!-- Brand & Description -->
    <div class="footer-section">
      <div class="footer-brand">
        <div class="footer-logo">
          <img src="Logo Desa Nura.png" alt="Logo Desa Nura">
          <div class="footer-logo-text">
            <h3>Desa Nura</h3>
            <p>Bersatu, Berkarya, Berdaya</p>
          </div>
        </div>
        <p class="footer-description">
        Jl. Poros Nura No.05 Dusun Harmoni <br>
Desa Nura, Kecamatan Lembah Indah, Kabupaten Mandala Jaya <br>
Provinsi Sulawesi Raya, 94567
        </p>
      </div>
    </div>

    <!-- Kontak -->
    <div class="footer-section">
      <h4>Kontak Kami</h4>
      <ul class="contact-info">
        <li>
          <i>📞</i>
          <span>+62 822 5034 5977</span>
        </li>
        <li>
          <i>📧</i>
          <span>desanura@email.com</span>
        </li>
      </ul>
    </div>

    <!-- Link Cepat -->
    <div class="footer-section">
      <h4>Link Cepat</h4>
      <ul class="quick-links">
        <li><a href="#">Beranda</a></li>
        <li><a href="profilDesa.html">Profil Desa</a></li>
        <li><a href="infografisDesa.html">Infografis</a></li>
        <li><a href="#">Belanja</a></li>
        <li><a href="beritaDesa.html">Berita</a></li>
        <li><a href="formPengaduan.html">Form Pengaduan</a></li>
      </ul>
    </div>

    <!-- Link Eksternal -->
    <div class="footer-section">
      <h4>Tautan Penting</h4>
      <ul class="quick-links">
        <li><a href="https://kemendesa.go.id" target="_blank">Kementerian Desa</a></li>
        <li><a href="https://kemendagri.go.id" target="_blank">Kementerian Dalam Negeri</a></li>
        <li><a href="https://sekadaukab.go.id" target="_blank">Pemkab Sekadau</a></li>
        <li><a href="https://cekbansos.kemensos.go.id" target="_blank">Cek Bansos Kemensos</a></li>
        <li><a href="https://kalbarprov.go.id" target="_blank">Pemprov Kalbar</a></li>
      </ul>
    </div>
  </div>

  <!-- Copyright -->
  <div class="footer-bottom">
    <p>&copy; 2024 Pemerintah Desa Nura. All rights reserved.</p>
  </div>
</footer>
</body>
</html>