<?php
// Koneksi database dan query
include 'koneksi.php';

// Query untuk mendapatkan total pendapatan dari tabel apbdes_pendapatan
$sql = "SELECT SUM(jumlah) as total_pendapatan FROM apbdes_pendapatan";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_pendapatan = $row['total_pendapatan'] ? $row['total_pendapatan'] : 0;
    $total_pendapatan_formatted = "Rp " . number_format($total_pendapatan, 2, ',', '.');
} else {
    $total_pendapatan_formatted = "Rp0,00";
}

// Query untuk mendapatkan total belanja dari tabel apbdes_belanja
$sql = "SELECT SUM(jumlah) as total_belanja FROM apbdes_belanja";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_belanja = $row['total_belanja'] ? $row['total_belanja'] : 0;
    $total_belanja_formatted = "Rp " . number_format($total_belanja, 2, ',', '.');
} else {
    $total_belanja_formatted = "Rp0,00";
}

// Query untuk mendapatkan total pembiayaan dari tabel apbdes_pembiayaan
$sql = "SELECT SUM(jumlah) as total_pembiayaan FROM apbdes_pembiayaan";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_pembiayaan = $row['total_pembiayaan'] ? $row['total_pembiayaan'] : 0;
    $total_pembiayaan_formatted = "Rp " . number_format($total_pembiayaan, 2, ',', '.');
} else {
    $total_pembiayaan_formatted = "Rp0,00";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infografis | Website Resmi Desa Nura</title>
    <link rel="stylesheet" href="style-infografis.css">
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
                <li><a href="desaNura.php">Beranda</a></li>
                <li><a href="profilDesa.html">Profil Desa</a></li>
                <li><a href="infografisDesa.html" class="active">Infografis</a></li>
                <li><a href="belanjaDesa.html">Belanja</a></li>
                <li><a href="beritaDesa.html">Berita</a></li>
                <li><a href="formPengaduan.html">Pengaduan</a></li>
            </ul>
        </nav>
    </div>

    <div class="infografis-container">
        <h1 class="section-title">Infografis Desa Nura</h1>
        
        <!-- APBDES SECTION -->
<div class="apbdes-modern">
    <div class="apbdes-header">
        <h2>APBDes Desa Nura Tahun 2025</h2>
        <p>Desa Nura, Kecamatan Lembah Indah, Kabupaten Mandala Jaya, Provinsi Sulawesi Raya</p>
    </div>
    
    <div class="apbdes-main-cards">
        <div class="apbdes-card pendapatan">
            <div class="apbdes-card-header">
                <span class="apbdes-icon">⬆️</span>
                <span>Pendapatan</span>
            </div>
            <div class="apbdes-nominal">
                <?php echo $total_pendapatan_formatted; ?>
            </div>
        </div>
        
        <div class="apbdes-card belanja">
            <div class="apbdes-card-header">
                <span class="apbdes-icon">⬇️</span>
                <span>Belanja</span>
            </div>
            <div class="apbdes-nominal">
                <?php echo $total_belanja_formatted; ?>
            </div>
        </div>
    </div>
    
    <!-- BAGIAN PEMBIAYAAN BARU -->
    <div class="pembiayaan-section">
        <div class="pembiayaan-title">Pembiayaan</div>
        <div class="pembiayaan-table">
            <div class="pembiayaan-row">
                <div class="pembiayaan-col">
                    <div class="pembiayaan-label">Penerimaan</div>
                    <div class="pembiayaan-value">
                        <?php echo $total_pembiayaan_formatted; ?>
                    </div>
                </div>
                <div class="pembiayaan-col">
                    <div class="pembiayaan-label">Pengeluaran</div>
                    <div class="pembiayaan-value">Rp0,00</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="apbdes-summary">
        <div class="apbdes-summary-label">Surplus/Defisit</div>
        <div class="apbdes-summary-value minus">-Rp141.074,52</div>
    </div>
</div>
        
        <!-- STATISTIK WARGA SECTION -->
        <h2 class="section-title">Statistik Kependudukan</h2>
        
        <div class="statistik-container">
            <div class="statistik-card">
                <div class="statistik-header">
                    <div class="statistik-icon icon-penduduk">👥</div>
                    <div class="statistik-title">Total Penduduk</div>
                </div>
                <div class="statistik-value">2.547</div>
                <div class="statistik-detail">Jiwa</div>
            </div>
            
            <div class="statistik-card">
                <div class="statistik-header">
                    <div class="statistik-icon icon-keluarga">👨‍💼</div>
                    <div class="statistik-title">Kepala Keluarga</div>
                </div>
                <div class="statistik-value">307</div>
                <div class="statistik-detail">Jiwa</div>
            </div>

            <div class="statistik-card">
                <div class="statistik-header">
                    <div class="statistik-icon icon-keluarga">👩</div>
                    <div class="statistik-title">Perempuan</div>
                </div>
                <div class="statistik-value">547</div>
                <div class="statistik-detail">Jiwa</div>
            </div>

            <div class="statistik-card">
                <div class="statistik-header">
                    <div class="statistik-icon icon-keluarga">👨</div>
                    <div class="statistik-title">Laki-laki</div>
                </div>
                <div class="statistik-value">607</div>
                <div class="statistik-detail">Jiwa</div>
            </div>
            
            <div class="statistik-card">
                <div class="statistik-header">
                    <div class="statistik-icon icon-pendidikan">🎓</div>
                    <div class="statistik-title">Tingkat Pendidikan</div>
                </div>
                <div class="statistik-value">
                    <div>SD: 42%</div>
                    <div>SMP: 28%</div>
                    <div>SMA: 20%</div>
                    <div>Perguruan Tinggi: 10%</div>
                </div>
            </div>
            
            <div class="statistik-card">
                <div class="statistik-header">
                    <div class="statistik-icon icon-pekerjaan">💼</div>
                    <div class="statistik-title">Jenis Pekerjaan</div>
                </div>
                <div class="statistik-value">
                    <div>Petani: 45%</div>
                    <div>Wiraswasta: 25%</div>
                    <div>PNS: 10%</div>
                    <div>Lainnya: 20%</div>
                </div>
            </div>
        </div>
        
        <!-- GRAFIK SECTION -->
        <h2 class="section-title">Distribusi Usia Penduduk</h2>
        
        <div class="grafik-container">
            <div class="grafik-title">Piramida Penduduk Desa Nura</div>
            <div class="grafik">
                <div class="grafik-item">
                    <div class="grafik-bar" style="height: 160px; background: #4CAF50;"></div>
                    <div class="grafik-label">0-14 Tahun</div>
                    <div class="grafik-value">28%</div>
                </div>
                <div class="grafik-item">
                    <div class="grafik-bar" style="height: 200px; background: #2196F3;"></div>
                    <div class="grafik-label">15-64 Tahun</div>
                    <div class="grafik-value">64%</div>
                </div>
                <div class="grafik-item">
                    <div class="grafik-bar" style="height: 80px; background: #FF9800;"></div>
                    <div class="grafik-label">65+ Tahun</div>
                    <div class="grafik-value">8%</div>
                </div>
            </div>
        </div>
        <!-- BANSOS SECTION -->
<h2 class="section-title">Jumlah Penerima Bansos</h2>

<div class="bansos-container">
    <div class="bansos-card">
        <div class="bansos-header">
            <div class="bansos-icon">📦</div>
            <div class="bansos-title">BANTUAN PANGAN NON TUNAI</div>
        </div>
        <div class="bansos-value">6</div>
        <div class="bansos-label">Penduduk</div>
        <div class="bansos-footer">mendapatkan bantuan</div>
    </div>
    
    <div class="bansos-card">
        <div class="bansos-header">
            <div class="bansos-icon">🏦</div>
            <div class="bansos-title">PKH</div>
        </div>
        <div class="bansos-value">4</div>
        <div class="bansos-label">Penduduk</div>
        <div class="bansos-footer">mendapatkan bantuan</div>
    </div>
    
    <div class="bansos-card">
        <div class="bansos-header">
            <div class="bansos-icon">💵</div>
            <div class="bansos-title">BLT</div>
        </div>
        <div class="bansos-value">3</div>
        <div class="bansos-label">Penduduk</div>
        <div class="bansos-footer">mendapatkan bantuan</div>
    </div>
</div>
    </div>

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
        <li><a href="desaNura.php">Beranda</a></li>
        <li><a href="profilDesa.html">Profil Desa</a></li>
        <li><a href="#">Infografis</a></li>
        <li><a href="belanjaDesa.html">Belanja</a></li>
        <li><a href="beritaDesa.html">Berita</a></li>
        <li><a href="formPengaduan.html">Pengaduan</a></li>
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
    <script>
        // Animasi untuk grafik
        document.addEventListener('DOMContentLoaded', function() {
            const bars = document.querySelectorAll('.grafik-bar');
            bars.forEach(bar => {
                const height = bar.style.height;
                bar.style.height = '0';
                setTimeout(() => {
                    bar.style.height = height;
                }, 300);
            });
            
            // Animasi untuk statistik card
            const statCards = document.querySelectorAll('.statistik-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });
    </script>
</body>
</html>