<?php 
    include 'koneksi.php';

    // Hitung total berita
    $queryBerita = mysqli_query($koneksi, "SELECT COUNT(no_berita) AS total_berita FROM berita");
    $dataBerita = mysqli_fetch_assoc($queryBerita);
    $jumlahBerita = $dataBerita['total_berita'];

    // Hitung total produk
    $queryProduk = mysqli_query($koneksi, "SELECT COUNT(no_produk) AS total_produk FROM produk_umkm");
    $dataProduk = mysqli_fetch_assoc($queryProduk);
    $jumlahProduk = $dataProduk['total_produk'];

    // Hitung total galeri
    $queryGaleri = mysqli_query($koneksi, "SELECT COUNT(no_dokumentasi) AS total_galeri FROM dokumentasi");
    $dataGaleri = mysqli_fetch_assoc($queryGaleri);
    $jumlahGaleri = $dataGaleri['total_galeri'];

    $queryBerita = mysqli_query($koneksi, "SELECT judul_berita, berita, tgl_unggah FROM berita ORDER BY tgl_unggah DESC");

    $queryProduk = mysqli_query($koneksi, "SELECT produk, harga, kontak_penjual FROM produk_umkm ORDER BY no_produk DESC");

    $queryLaporan = mysqli_query($koneksi, "SELECT nama, kontak, kategori, laporan, tgl_unggah, status FROM laporan ORDER BY tgl_unggah DESC");

    // CREATE - Tambah Berita
if (isset($_POST['tambah_berita'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul_berita']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi_berita']);
    
    $query = "INSERT INTO berita (judul_berita, berita) VALUES ('$judul', '$isi')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Berita berhasil ditambahkan");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menambahkan berita");
    }
}

// UPDATE - Edit Berita
if (isset($_POST['edit_berita'])) {
    $no_berita = $_POST['no_berita'];
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul_berita']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi_berita']);
    
    $query = "UPDATE berita SET judul_berita='$judul', berita='$isi' WHERE no_berita='$no_berita'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Berita berhasil diupdate");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal mengupdate berita");
    }
}

// DELETE - Hapus Berita
if (isset($_GET['hapus_berita'])) {
    $no_berita = $_GET['hapus_berita'];
    
    $query = "DELETE FROM berita WHERE no_berita='$no_berita'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Berita berhasil dihapus");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menghapus berita");
    }
}

// CREATE - Tambah Produk
if (isset($_POST['tambah_produk'])) {
    $produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = $_POST['harga_produk'];
    $kontak = mysqli_real_escape_string($koneksi, $_POST['kontak_produk']);
    
    $query = "INSERT INTO produk_umkm (produk, harga, kontak_penjual) VALUES ('$produk', '$harga', '$kontak')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Produk berhasil ditambahkan");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menambahkan produk");
    }
}

// UPDATE - Edit Produk
if (isset($_POST['edit_produk'])) {
    $no_produk = $_POST['no_produk'];
    $produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = $_POST['harga_produk'];
    $kontak = mysqli_real_escape_string($koneksi, $_POST['kontak_produk']);
    
    $query = "UPDATE produk_umkm SET produk='$produk', harga='$harga', kontak_penjual='$kontak' WHERE no_produk='$no_produk'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Produk berhasil diupdate");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal mengupdate produk");
    }
}

// DELETE - Hapus Produk
if (isset($_GET['hapus_produk'])) {
    $no_produk = $_GET['hapus_produk'];
    
    $query = "DELETE FROM produk_umkm WHERE no_produk='$no_produk'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Produk berhasil dihapus");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menghapus produk");
    }
}

// UPDATE - Edit Status Laporan
if (isset($_POST['edit_laporan'])) {
    $no_laporan = $_POST['no_laporan'];
    $status = $_POST['status'];
    
    $query = "UPDATE laporan SET status='$status' WHERE no_laporan='$no_laporan'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Status laporan berhasil diupdate");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal mengupdate status laporan");
    }
}

// DELETE - Hapus Laporan
if (isset($_GET['hapus_laporan'])) {
    $no_laporan = $_GET['hapus_laporan'];
    
    $query = "DELETE FROM laporan WHERE no_laporan='$no_laporan'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Laporan berhasil dihapus");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menghapus laporan");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Website Resmi Desa Nura</title>
    <link rel="stylesheet" href="style-dashboardAdmin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-area">
            <img src="Logo Desa Nura.png" alt="Logo Desa">
            <div class="logo-text">
                <h3>Admin Desa</h3>
                <p>Dashboard</p>
            </div>
        </div>
        
        <ul class="menu">
            <li class="menu-item">
                <a href="#" class="active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#berita">
                    <i class="fas fa-newspaper"></i>
                    <span>Berita</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#produk">
                    <i class="fas fa-store"></i>
                    <span>Produk</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <i class="fas fa-images"></i>
                    <span>Galeri</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <i class="fas fa-chart-bar"></i>
                    <span>APBDes</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <i class="fas fa-users"></i>
                    <span>Warga</span>
                </a>
            </li>
             <li class="menu-item">
                <a href="#">
                    <i class="fas fa-user-cog"></i>
                    <span>Admin</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="admin.html">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Konten Utama -->
    <div class="main-content">
        <div class="dashboard-header">
            <h1>Dashboard Admin</h1>
            <div class="user-info">
                <div class="user-avatar">AD</div>
                <span>Admin Desa</span>
            </div>
        </div>
        
        <!-- Statistik Ringkas -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $jumlahBerita; ?></h3>
                    <p>Berita Terbit</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $jumlahProduk; ?></h3>
                    <p>Produk Desa</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $jumlahGaleri; ?></h3>
                    <p>Foto Galeri</p>
                </div>
            </div>
        </div>
        
        <!-- Tabel Berita Terbaru -->
<div class="data-section">
    <div class="section-header">
        <h2>Berita Terbaru</h2>
        <button class="btn" id="tambahBerita">
            <i class="fas fa-plus"></i> Tambah Berita
        </button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Cek apakah ada data
            if(mysqli_num_rows($queryBerita) > 0) {
                while($data = mysqli_fetch_assoc($queryBerita)) {
                    // Format teks berita (potong jika terlalu panjang)
                    $isi_berita = $data['berita'];
                    if(strlen($isi_berita) > 50) {
                        $isi_berita = substr($isi_berita, 0, 50) . '...';
                    }
                    
                    // Format tanggal
                    $tanggal = date('d M Y', strtotime($data['tgl_unggah']));
                    
                    echo "
                    <tr>
                        <td>{$data['judul_berita']}</td>
                        <td title='".htmlspecialchars($data['berita'], ENT_QUOTES)."'>".htmlspecialchars($isi_berita)."</td>
                        <td>$tanggal</td>
                        <td class='action-buttons'>
                            <button class='btn btn-sm btn-edit' onclick='editBerita(this)' 
                                    data-judul='".htmlspecialchars($data['judul_berita'], ENT_QUOTES)."' 
                                    data-berita='".htmlspecialchars($data['berita'], ENT_QUOTES)."' 
                                    data-tanggal='".htmlspecialchars($data['tgl_unggah'], ENT_QUOTES)."'>
                                <i class='fas fa-edit'></i> Edit
                            </button>
                            <button class='btn btn-sm btn-delete' onclick='hapusBerita(this)'>
                                <i class='fas fa-trash'></i> Hapus
                            </button>
                        </td>
                    </tr>
                    ";
                }
            } else {
                echo "
                <tr>
                    <td colspan='4' style='text-align: center; padding: 20px; color: #666;'>
                        <i class='fas fa-newspaper' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                        Tidak ada berita
                    </td>
                </tr>
                ";
            }
            ?>
        </tbody>
    </table>
</div>
        
        <!-- Tabel Produk Desa -->
<div class="data-section">
    <div class="section-header">
        <h2>Produk Unggulan Desa</h2>
        <button class="btn" id="tambahProduk">
            <i class="fas fa-plus"></i> Tambah Produk
        </button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Cek apakah ada data
            if(mysqli_num_rows($queryProduk) > 0) {
                while($data = mysqli_fetch_assoc($queryProduk)) {
                    // Format harga ke format Rupiah
                    $harga = "Rp " . number_format($data['harga'], 0, ',', '.');
                    
                    echo "
                    <tr>
                        <td>{$data['produk']}</td>
                        <td>$harga</td>
                        <td>{$data['kontak_penjual']}</td>
                        <td class='action-buttons'>
                            <button class='btn btn-sm btn-edit' onclick='editProduk(this)' 
                                    data-produk='".htmlspecialchars($data['produk'], ENT_QUOTES)."' 
                                    data-harga='".htmlspecialchars($data['harga'], ENT_QUOTES)."' 
                                    data-kontak='".htmlspecialchars($data['kontak_penjual'], ENT_QUOTES)."'>
                                <i class='fas fa-edit'></i> Edit
                            </button>
                            <button class='btn btn-sm btn-delete' onclick='hapusProduk(this)'>
                                <i class='fas fa-trash'></i> Hapus
                            </button>
                        </td>
                    </tr>
                    ";
                }
            } else {
                echo "
                <tr>
                    <td colspan='4' style='text-align: center; padding: 20px; color: #666;'>
                        <i class='fas fa-box-open' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                        Tidak ada produk UMKM
                    </td>
                </tr>
                ";
            }
            ?>
        </tbody>
    </table>
</div>

        <!-- Tabel Laporan Warga -->
<div class="data-section">
    <div class="section-header">
        <h2>Laporan Warga</h2>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Pelapor</th>
                <th>Kontak</th>
                <th>Kategori</th>
                <th>Laporan</th>
                <th>Tanggal Unggah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Cek apakah ada data
            if(mysqli_num_rows($queryLaporan) > 0) {
                while($data = mysqli_fetch_assoc($queryLaporan)) {
                    // Format teks laporan (potong jika terlalu panjang)
                    $laporan = $data['laporan'];
                    if(strlen($laporan) > 50) {
                        $laporan = substr($laporan, 0, 50) . '...';
                    }
                    
                    // Format tanggal
                    $tanggal = date('d M Y', strtotime($data['tgl_unggah']));
                    
                    // Warna status
                    $warnaStatus = ($data['status'] == 'sudah') ? 'green' : 'orange';
                    $teksStatus = ($data['status'] == 'sudah') ? 'Sudah' : 'Belum';
                    
                    echo "
                    <tr>
                        <td>{$data['nama']}</td>
                        <td>{$data['kontak']}</td>
                        <td>{$data['kategori']}</td>
                        <td title='".htmlspecialchars($data['laporan'], ENT_QUOTES)."'>".htmlspecialchars($laporan)."</td>
                        <td>$tanggal</td>
                        <td><span style='color: $warnaStatus; font-weight: bold;'>$teksStatus</span></td>
                        <td class='action-buttons'>
                            <button class='btn btn-sm btn-edit' onclick='editLaporan(this)' 
                                    data-nama='".htmlspecialchars($data['nama'], ENT_QUOTES)."' 
                                    data-kontak='".htmlspecialchars($data['kontak'], ENT_QUOTES)."' 
                                    data-kategori='".htmlspecialchars($data['kategori'], ENT_QUOTES)."' 
                                    data-laporan='".htmlspecialchars($data['laporan'], ENT_QUOTES)."' 
                                    data-status='".htmlspecialchars($data['status'], ENT_QUOTES)."'>
                                <i class='fas fa-edit'></i> Edit
                            </button>
                            <button class='btn btn-sm btn-delete' onclick='hapusLaporan(this)'>
                                <i class='fas fa-trash'></i> Hapus
                            </button>
                        </td>
                    </tr>
                    ";
                }
            } else {
                echo "
                <tr>
                    <td colspan='7' style='text-align: center; padding: 20px; color: #666;'>
                        <i class='fas fa-inbox' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                        Tidak ada laporan warga
                    </td>
                </tr>
                ";
            }
            ?>
        </tbody>
    </table>
</div>
    
    
    <!-- Modal Tambah Berita -->
<div class="modal" id="modalTambahBerita">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Berita Baru</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="">
            <div class="modal-body">
                <div class="form-group">
                    <label for="judulBerita">Judul Berita</label>
                    <input type="text" id="judulBerita" name="judul_berita" class="form-control" placeholder="Masukkan judul berita" required>
                </div>
                <div class="form-group">
                    <label for="isiBerita">Isi Berita</label>
                    <textarea id="isiBerita" name="isi_berita" class="form-control" placeholder="Tulis isi berita di sini" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline">Batal</button>
                <button type="submit" name="tambah_berita" class="btn">Simpan Berita</button>
            </div>
        </form>
    </div>
</div>

   <!-- Modal Tambah Produk -->
<div class="modal" id="modalTambahProduk">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Produk Baru</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="">
            <div class="modal-body">
                <div class="form-group">
                    <label for="namaProduk">Nama Produk</label>
                    <input type="text" id="namaProduk" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
                </div>
                <div class="form-group">
                    <label for="hargaProduk">Harga</label>
                    <input type="number" id="hargaProduk" name="harga_produk" class="form-control" placeholder="Masukkan harga produk" required>
                </div>
                <div class="form-group">
                    <label for="kontakProduk">Kontak Penjual</label>
                    <input type="text" id="kontakProduk" name="kontak_produk" class="form-control" placeholder="Masukkan kontak penjual" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline">Batal</button>
                <button type="submit" name="tambah_produk" class="btn">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>


    
    <script>
        // Modal functionality untuk berita
    const modalBerita = document.getElementById('modalTambahBerita');
    const btnTambahBerita = document.getElementById('tambahBerita');
    const closeModalBerita = document.querySelector('#modalTambahBerita .close-modal');
    
    // Modal functionality untuk produk
    const modalProduk = document.getElementById('modalTambahProduk');
    const btnTambahProduk = document.getElementById('tambahProduk');
    const closeModalProduk = document.querySelector('#modalTambahProduk .close-modal');
    
    // Event listener untuk tombol tambah berita
    btnTambahBerita.addEventListener('click', function() {
        modalBerita.style.display = 'flex';
    });
    
    // Event listener untuk tombol tambah produk
    btnTambahProduk.addEventListener('click', function() {
        modalProduk.style.display = 'flex';
    });
    
    // Event listener untuk tombol close modal berita
    closeModalBerita.addEventListener('click', function() {
        modalBerita.style.display = 'none';
    });
    
    // Event listener untuk tombol close modal produk
    closeModalProduk.addEventListener('click', function() {
        modalProduk.style.display = 'none';
    });
    
    // Close modal ketika klik di luar modal
    window.addEventListener('click', function(event) {
        if (event.target === modalBerita) {
            modalBerita.style.display = 'none';
        }
        if (event.target === modalProduk) {
            modalProduk.style.display = 'none';
        }
    });
    </script>
</body>
</html>