<?php 
include 'koneksi.php';

// Hitung total berita
$queryBerita = mysqli_query($koneksi, "SELECT COUNT(no_berita) AS total_berita FROM berita WHERE deleted = 0");
$dataBerita = mysqli_fetch_assoc($queryBerita);
$jumlahBerita = $dataBerita['total_berita'];

// Hitung total produk
$queryProduk = mysqli_query($koneksi, "SELECT COUNT(no_produk) AS total_produk FROM produk_umkm WHERE deleted = 0");
$dataProduk = mysqli_fetch_assoc($queryProduk);
$jumlahProduk = $dataProduk['total_produk'];

// Hitung total aduan
$queryAduan = mysqli_query($koneksi, "SELECT COUNT(no_laporan) AS total_aduan FROM laporan WHERE deleted = 0");
$dataAduan = mysqli_fetch_assoc($queryAduan);
$jumlahAduan = $dataAduan['total_aduan'];

$queryBerita = mysqli_query($koneksi, "SELECT no_berita, judul_berita, berita, tgl_unggah FROM berita WHERE deleted = 0 ORDER BY tgl_unggah DESC");

$queryProduk = mysqli_query($koneksi, "SELECT no_produk, produk, harga, kontak_penjual FROM produk_umkm WHERE deleted = 0 ORDER BY no_produk DESC");

$queryLaporan = mysqli_query($koneksi, "SELECT no_laporan, nama, kontak, kategori, laporan, tgl_unggah, status FROM laporan WHERE deleted = 0 ORDER BY tgl_unggah DESC");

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

// SOFT DELETE - Hapus Berita
if (isset($_GET['hapus_berita'])) {
    $no_berita = $_GET['hapus_berita'];
    
    $query = "UPDATE berita SET deleted = 1 WHERE no_berita='$no_berita'";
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
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal mengupdate produk");
        exit();
    }
}

// SOFT DELETE - Hapus Produk
if (isset($_GET['hapus_produk'])) {
    $no_produk = $_GET['hapus_produk'];
    
    $query = "UPDATE produk_umkm SET deleted = 1 WHERE no_produk='$no_produk'";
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

// SOFT DELETE - Hapus Laporan
if (isset($_GET['hapus_laporan'])) {
    $no_laporan = $_GET['hapus_laporan'];
    
    $query = "UPDATE laporan SET deleted = 1 WHERE no_laporan='$no_laporan'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Laporan berhasil dihapus");
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menghapus laporan");
    }
}

// Query APBDes
$queryAPBDesBelanja = mysqli_query($koneksi, "SELECT nomor, detail_belanja, jumlah, tgl_belanja FROM apbdes_belanja ORDER BY tgl_belanja DESC");
$queryAPBDesPembiayaan = mysqli_query($koneksi, "SELECT nomor, detail_pembiayaan, jumlah, tgl_pembiayaan FROM apbdes_pembiayaan ORDER BY tgl_pembiayaan DESC");
$queryAPBDesPendapatan = mysqli_query($koneksi, "SELECT nomor, detail_pendapatan, jumlah, tgl_pendapatan FROM apbdes_pendapatan ORDER BY tgl_pendapatan DESC");

// CREATE - Tambah APBDes Belanja

if (isset($_POST['tambah_apbdes'])) {
    $detail = mysqli_real_escape_string($koneksi, $_POST['detail_belanja']);
    $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah_belanja']);
    $tgl_belanja = $_POST['tgl_belanja'];
    
    $query = "INSERT INTO apbdes_belanja (detail_belanja, jumlah, tgl_belanja) VALUES ('$detail', '$jumlah', '$tgl_belanja')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Data APBDes berhasil ditambahkan");
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menambahkan data APBDes");
        exit();
    }
}

// CREATE - Tambah APBDes Pembiayaan
if (isset($_POST['tambah_pembiayaan'])) {
    $detail = mysqli_real_escape_string($koneksi, $_POST['detail_pembiayaan']);
    $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah_pembiayaan']);
    $tgl_pembiayaan = $_POST['tgl_pembiayaan'];
    
    $query = "INSERT INTO apbdes_pembiayaan (detail_pembiayaan, jumlah, tgl_pembiayaan) VALUES ('$detail', '$jumlah', '$tgl_pembiayaan')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Data Pembiayaan berhasil ditambahkan");
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menambahkan data Pembiayaan");
        exit();
    }
}

// CREATE - Tambah APBDes Pendapatan
if (isset($_POST['tambah_pendapatan'])) {
    $detail = mysqli_real_escape_string($koneksi, $_POST['detail_pendapatan']);
    $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah_pendapatan']);
    $tgl_pendapatan = $_POST['tgl_pendapatan'];
    
    $query = "INSERT INTO apbdes_pendapatan (detail_pendapatan, jumlah, tgl_pendapatan) VALUES ('$detail', '$jumlah', '$tgl_pendapatan')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Data Pendapatan berhasil ditambahkan");
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menambahkan data Pendapatan");
        exit();
    }
}

// Query untuk data admin
$queryAdmin = mysqli_query($koneksi, "SELECT id_admin, email, username, password FROM data_admin ORDER BY id_admin DESC");

// CREATE - Tambah Admin
if (isset($_POST['tambah_admin'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email_admin']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username_admin']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password_admin']);
    
    $query = "INSERT INTO data_admin (email, username, password) VALUES ('$email', '$username', '$password')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Admin berhasil ditambahkan");
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menambahkan admin");
        exit();
    }
}

// UPDATE - Edit Admin
if (isset($_POST['edit_admin'])) {
    $id_admin = $_POST['id_admin'];
    $email = mysqli_real_escape_string($koneksi, $_POST['email_admin']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username_admin']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password_admin']);
    
    $query = "UPDATE data_admin SET email='$email', username='$username', password='$password' WHERE id_admin='$id_admin'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Admin berhasil diupdate");
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal mengupdate admin");
        exit();
    }
}

// DELETE - Hapus Admin
if (isset($_GET['hapus_admin'])) {
    $id_admin = $_GET['hapus_admin'];
    
    $query = "DELETE FROM data_admin WHERE id_admin='$id_admin'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboardAdmin.php?success=Admin berhasil dihapus");
        exit();
    } else {
        header("Location: dashboardAdmin.php?error=Gagal menghapus admin");
        exit();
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
                    <i class="fas fa-sliders-h"></i>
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
                <a href="#aduan">
                    <i class="fas fa-comment-dots"></i>
                    <span>Aduan Warga</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#apbdes">
                    <i class="fas fa-chart-bar"></i>
                    <span>APBDes</span>
                </a>
            </li>
             <li class="menu-item">
                <a href="#admin">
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
                    <i class="fas fa-comment-dots"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $jumlahAduan; ?></h3>
                    <p>Aduan Masuk</p>
                </div>
            </div>
        </div>
        
        <!-- Tabel Berita Terbaru -->
    <section id="berita">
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
                    if(mysqli_num_rows($queryBerita) > 0) {
                        while($data = mysqli_fetch_assoc($queryBerita)) {
                            $isi_berita = $data['berita'];
                            if(strlen($isi_berita) > 50) {
                                $isi_berita = substr($isi_berita, 0, 50) . '...';
                            }
                            
                            $tanggal = date('d M Y', strtotime($data['tgl_unggah']));
                            
                            echo "
                            <tr>
                                <td>{$data['judul_berita']}</td>
                                <td title='".htmlspecialchars($data['berita'], ENT_QUOTES)."'>".htmlspecialchars($isi_berita)."</td>
                                <td>$tanggal</td>
                                <td class='action-buttons'>
                                    <button class='btn btn-sm btn-delete' onclick='hapusBerita({$data['no_berita']})'>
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
    </section>
  
        <section id="produk">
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
            if(mysqli_num_rows($queryProduk) > 0) {
                while($data = mysqli_fetch_assoc($queryProduk)) {
                    $harga = "Rp " . number_format($data['harga'], 0, ',', '.');
                    
                    echo "
                    <tr>
                        <td>{$data['produk']}</td>
                        <td>$harga</td>
                        <td>{$data['kontak_penjual']}</td>
                        <td class='action-buttons'>
                            <button class='btn btn-sm btn-edit' onclick='editProduk({$data['no_produk']}, \"".htmlspecialchars($data['produk'], ENT_QUOTES)."\", {$data['harga']}, \"".htmlspecialchars($data['kontak_penjual'], ENT_QUOTES)."\")'>
                                <i class='fas fa-edit'></i> Edit
                            </button>
                            <button class='btn btn-sm btn-delete' onclick='hapusProduk({$data['no_produk']})'>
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
        </section>

    <section id="aduan">
        <!-- Tabel Laporan Warga -->
        <div class="data-section">
            <div class="section-header">
                <h2>Aduan Warga</h2>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Pengadu</th>
                        <th>Kontak</th>
                        <th>Kategori</th>
                        <th>Aduan</th>
                        <th>Tanggal Unggah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($queryLaporan) > 0) {
                        while($data = mysqli_fetch_assoc($queryLaporan)) {
                            $laporan = $data['laporan'];
                            if(strlen($laporan) > 50) {
                                $laporan = substr($laporan, 0, 50) . '...';
                            }
                            
                            $tanggal = date('d M Y', strtotime($data['tgl_unggah']));
                            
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
                                    <button class='btn btn-sm btn-edit' onclick='editLaporan({$data['no_laporan']}, \"{$data['status']}\")'>
                                        <i class='fas fa-edit'></i> Edit Status
                                    </button>
                                    <button class='btn btn-sm btn-delete' onclick='hapusLaporan({$data['no_laporan']})'>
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
    </section>

    <section id="apbdes">
    <!-- Tabel APBDes Belanja -->
    <div class="data-section">
        <div class="section-header">
            <h2>APBDes Belanja</h2>
            <button class="btn" id="tambahAPBDes">
                <i class="fas fa-plus"></i> Tambah Data
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Detail Belanja</th>
                    <th>Jumlah</th>
                    <th>Tanggal Belanja</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($queryAPBDesBelanja) > 0) {
                    while($data = mysqli_fetch_assoc($queryAPBDesBelanja)) {
                        $tanggal = date('d M Y', strtotime($data['tgl_belanja']));
                        echo "
                        <tr>
                            <td>{$data['detail_belanja']}</td>
                            <td>Rp. " . number_format($data['jumlah'], 0, ',', '.') . "</td>
                            <td>$tanggal</td>
                        </tr>
                        ";
                    }
                } else {
                    echo "
                    <tr>
                        <td colspan='3' style='text-align: center; padding: 20px; color: #666;'>
                            <i class='fas fa-money-bill-wave' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                            Tidak ada data Belanja
                        </td>
                    </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Tabel APBDes Pembiayaan -->
    <div class="data-section">
        <div class="section-header">
            <h2>APBDes Pembiayaan</h2>
            <button class="btn" id="tambahPembiayaan">
                <i class="fas fa-plus"></i> Tambah Data
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Detail Pembiayaan</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pembiayaan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($queryAPBDesPembiayaan) > 0) {
                    while($data = mysqli_fetch_assoc($queryAPBDesPembiayaan)) {
                        $tanggal = date('d M Y', strtotime($data['tgl_pembiayaan']));
                        echo "
                        <tr>
                            <td>{$data['detail_pembiayaan']}</td>
                            <td>Rp. " . number_format($data['jumlah'], 0, ',', '.') . "</td>
                            <td>$tanggal</td>
                        </tr>
                        ";
                    }
                } else {
                    echo "
                    <tr>
                        <td colspan='3' style='text-align: center; padding: 20px; color: #666;'>
                            <i class='fas fa-hand-holding-usd' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                            Tidak ada data Pembiayaan
                        </td>
                    </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Tabel APBDes Pendapatan -->
    <div class="data-section">
        <div class="section-header">
            <h2>APBDes Pendapatan</h2>
            <button class="btn" id="tambahPendapatan">
                <i class="fas fa-plus"></i> Tambah Data
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Detail Pendapatan</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($queryAPBDesPendapatan) > 0) {
                    while($data = mysqli_fetch_assoc($queryAPBDesPendapatan)) {
                        $tanggal = date('d M Y', strtotime($data['tgl_pendapatan']));
                        echo "
                        <tr>
                            <td>{$data['detail_pendapatan']}</td>
                            <td>Rp. " . number_format($data['jumlah'], 0, ',', '.') . "</td>
                            <td>$tanggal</td>
                        </tr>
                        ";
                    }
                } else {
                    echo "
                    <tr>
                        <td colspan='3' style='text-align: center; padding: 20px; color: #666;'>
                            <i class='fas fa-chart-line' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                            Tidak ada data Pendapatan
                        </td>
                    </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

<section id="admin">
    <!-- Tabel Data Admin -->
    <div class="data-section">
        <div class="section-header">
            <h2>Data Admin</h2>
            <button class="btn" id="tambahAdmin">
                <i class="fas fa-plus"></i> Tambah Admin
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($queryAdmin) > 0) {
                    while($data = mysqli_fetch_assoc($queryAdmin)) {
                        
                        echo "
                        <tr>
                            <td>{$data['email']}</td>
                            <td>{$data['username']}</td>
                            <td>{$data['password']}</td>
                            <td class='action-buttons'>
                                <button class='btn btn-sm btn-edit' onclick='editAdmin({$data['id_admin']}, \"".htmlspecialchars($data['email'], ENT_QUOTES)."\", \"".htmlspecialchars($data['username'], ENT_QUOTES)."\", \"".htmlspecialchars($data['password'], ENT_QUOTES)."\")'>
                                    <i class='fas fa-edit'></i> Edit
                                </button>
                                <button class='btn btn-sm btn-delete' onclick='hapusAdmin({$data['id_admin']})'>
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
                            <i class='fas fa-user-cog' style='font-size: 48px; margin-bottom: 10px; display: block; color: #ddd;'></i>
                            Tidak ada data Admin
                        </td>
                    </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

    <!-- Modal Edit Status Aduan -->
    <div class="modal" id="modalEditLaporan">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Status Aduan</h3>
                <button class="close-modal">&times;</button>
            </div>
            <form method="POST" action="dashboardAdmin.php">
                <div class="modal-body">
                    <input type="hidden" id="noLaporan" name="no_laporan">
                    <div class="form-group">
                        <label for="statusLaporan">Status Aduan</label>
                        <select id="statusLaporan" name="status" class="form-control" required>
                            <option value="belum">Belum</option>
                            <option value="sudah">Sudah</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline">Batal</button>
                    <button type="submit" name="edit_laporan" class="btn">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Berita -->
    <div class="modal" id="modalTambahBerita">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Berita Baru</h3>
                <button class="close-modal">&times;</button>
            </div>
            <form method="POST" action="dashboardAdmin.php">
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
            <form method="POST" action="dashboardAdmin.php">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="namaProduk">Nama Produk</label>
                        <input type="text" id="namaProduk" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="form-group">
                        <label for="hargaProduk">Harga</label>
                        <input type="text" id="hargaProduk" name="harga_produk" class="form-control" placeholder="Masukkan harga produk" required>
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

    <!-- Modal Edit Produk -->
<div class="modal" id="modalEditProduk">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Produk</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="dashboardAdmin.php">
            <div class="modal-body">
                <input type="hidden" id="noProdukEdit" name="no_produk">
                <div class="form-group">
                    <label for="namaProdukEdit">Nama Produk</label>
                    <input type="text" id="namaProdukEdit" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required readonly>
                </div>
                <div class="form-group">
                    <label for="hargaProdukEdit">Harga</label>
                    <input type="number" id="hargaProdukEdit" name="harga_produk" class="form-control" placeholder="Masukkan harga produk" required>
                </div>
                <div class="form-group">
                    <label for="kontakProdukEdit">Kontak Penjual</label>
                    <input type="text" id="kontakProdukEdit" name="kontak_produk" class="form-control" placeholder="Masukkan kontak penjual" required readonly>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditProduk')">Batal</button>
                <button type="submit" name="edit_produk" class="btn">Update Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah APBDes -->
<div class="modal" id="modalTambahAPBDes">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Data APBDes Belanja</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="dashboardAdmin.php">
            <div class="modal-body">
                <div class="form-group">
                    <label for="detailBelanja">Detail Belanja</label>
                    <input type="text" id="detailBelanja" name="detail_belanja" class="form-control" placeholder="Masukkan detail belanja" required>
                </div>
                <div class="form-group">
                    <label for="jumlahBelanja">Jumlah</label>
                    <input type="text" id="jumlahBelanja" name="jumlah_belanja" class="form-control" placeholder="Contoh: Rp 5.000.000" required>
                </div>
                <div class="form-group">
                    <label for="tglBelanja">Tanggal Belanja</label>
                    <input type="date" id="tglBelanja" name="tgl_belanja" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahAPBDes')">Batal</button>
                <button type="submit" name="tambah_apbdes" class="btn">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Pembiayaan -->
<div class="modal" id="modalTambahPembiayaan">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Data APBDes Pembiayaan</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="dashboardAdmin.php">
            <div class="modal-body">
                <div class="form-group">
                    <label for="detailPembiayaan">Detail Pembiayaan</label>
                    <input type="text" id="detailPembiayaan" name="detail_pembiayaan" class="form-control" placeholder="Masukkan detail pembiayaan" required>
                </div>
                <div class="form-group">
                    <label for="jumlahPembiayaan">Jumlah</label>
                    <input type="text" id="jumlahPembiayaan" name="jumlah_pembiayaan" class="form-control" placeholder="Contoh: Rp 5.000.000" required>
                </div>
                <div class="form-group">
                    <label for="tglPembiayaan">Tanggal Pembiayaan</label>
                    <input type="date" id="tglPembiayaan" name="tgl_pembiayaan" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahPembiayaan')">Batal</button>
                <button type="submit" name="tambah_pembiayaan" class="btn">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Pendapatan -->
<div class="modal" id="modalTambahPendapatan">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Data APBDes Pendapatan</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="dashboardAdmin.php">
            <div class="modal-body">
                <div class="form-group">
                    <label for="detailPendapatan">Detail Pendapatan</label>
                    <input type="text" id="detailPendapatan" name="detail_pendapatan" class="form-control" placeholder="Masukkan detail pendapatan" required>
                </div>
                <div class="form-group">
                    <label for="jumlahPendapatan">Jumlah</label>
                    <input type="text" id="jumlahPendapatan" name="jumlah_pendapatan" class="form-control" placeholder="Contoh: Rp 10.000.000" required>
                </div>
                <div class="form-group">
                    <label for="tglPendapatan">Tanggal Pendapatan</label>
                    <input type="date" id="tglPendapatan" name="tgl_pendapatan" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahPendapatan')">Batal</button>
                <button type="submit" name="tambah_pendapatan" class="btn">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Admin -->
<div class="modal" id="modalTambahAdmin">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Admin Baru</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="dashboardAdmin.php">
            <div class="modal-body">
                <div class="form-group">
                    <label for="emailAdmin">Email</label>
                    <input type="email" id="emailAdmin" name="email_admin" class="form-control" placeholder="Masukkan email admin" required>
                </div>
                <div class="form-group">
                    <label for="usernameAdmin">Username</label>
                    <input type="text" id="usernameAdmin" name="username_admin" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label for="passwordAdmin">Password</label>
                    <input type="password" id="passwordAdmin" name="password_admin" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahAdmin')">Batal</button>
                <button type="submit" name="tambah_admin" class="btn">Simpan Admin</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Admin -->
<div class="modal" id="modalEditAdmin">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Data Admin</h3>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="dashboardAdmin.php">
            <div class="modal-body">
                <input type="hidden" id="idAdminEdit" name="id_admin">
                <div class="form-group">
                    <label for="emailAdminEdit">Email</label>
                    <input type="email" id="emailAdminEdit" name="email_admin" class="form-control" placeholder="Masukkan email admin" required>
                </div>
                <div class="form-group">
                    <label for="usernameAdminEdit">Username</label>
                    <input type="text" id="usernameAdminEdit" name="username_admin" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label for="passwordAdminEdit">Password</label>
                    <input type="text" id="passwordAdminEdit" name="password_admin" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditAdmin')">Batal</button>
                <button type="submit" name="edit_admin" class="btn">Update Admin</button>
            </div>
        </form>
    </div>
</div>

    <script>
        // Fungsi untuk modal
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Event listeners untuk modal
        document.getElementById('tambahBerita').addEventListener('click', function() {
            openModal('modalTambahBerita');
        });

        document.getElementById('tambahProduk').addEventListener('click', function() {
            openModal('modalTambahProduk');
        });

        // Fungsi edit produk
function editProduk(no_produk, produk, harga, kontak) {
    document.getElementById('noProdukEdit').value = no_produk;
    document.getElementById('namaProdukEdit').value = produk;
    document.getElementById('hargaProdukEdit').value = harga;
    document.getElementById('kontakProdukEdit').value = kontak;
    openModal('modalEditProduk');
}

// Tambahkan event listener untuk tombol batal di modal edit produk
document.querySelectorAll('.btn-outline').forEach(button => {
    if (button.closest('#modalEditProduk')) {
        button.addEventListener('click', function() {
            closeModal('modalEditProduk');
        });
    }
});

        // Close modal ketika klik tombol close
        document.querySelectorAll('.close-modal').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.modal').style.display = 'none';
            });
        });

        // Close modal ketika klik di luar konten modal
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });

        // Fungsi hapus dengan konfirmasi
        function hapusBerita(no_berita) {
            if (confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
                window.location.href = 'dashboardAdmin.php?hapus_berita=' + no_berita;
            }
        }

        function hapusProduk(no_produk) {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                window.location.href = 'dashboardAdmin.php?hapus_produk=' + no_produk;
            }
        }

        function hapusLaporan(no_laporan) {
            if (confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
                window.location.href = 'dashboardAdmin.php?hapus_laporan=' + no_laporan;
            }
        }

        // Fungsi edit status laporan
        function editLaporan(no_laporan, status) {
            document.getElementById('noLaporan').value = no_laporan;
            document.getElementById('statusLaporan').value = status;
            openModal('modalEditLaporan');
        }

        // Event listener untuk tambah APBDes
document.getElementById('tambahAPBDes').addEventListener('click', function() {
    openModal('modalTambahAPBDes');
});

document.getElementById('tambahPembiayaan').addEventListener('click', function() {
    openModal('modalTambahPembiayaan');
});

document.getElementById('tambahPendapatan').addEventListener('click', function() {
    openModal('modalTambahPendapatan');
});

// Set tanggal hari ini sebagai default di form APBDes
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tglBelanja').value = today;
    document.getElementById('tglPembiayaan').value = today;
    document.getElementById('tglPendapatan').value = today;
});

// Event listener untuk tambah Admin
document.getElementById('tambahAdmin').addEventListener('click', function() {
    openModal('modalTambahAdmin');
});

// Fungsi edit admin
function editAdmin(id_admin, email, username, password) {
    document.getElementById('idAdminEdit').value = id_admin;
    document.getElementById('emailAdminEdit').value = email;
    document.getElementById('usernameAdminEdit').value = username;
    document.getElementById('passwordAdminEdit').value = password;
    openModal('modalEditAdmin');
}

// Fungsi hapus admin dengan konfirmasi
function hapusAdmin(id_admin) {
    if (confirm('Apakah Anda yakin ingin menghapus admin ini?')) {
        window.location.href = 'dashboardAdmin.php?hapus_admin=' + id_admin;
    }
}

// Close modal ketika klik tombol batal
document.querySelectorAll('.btn-outline').forEach(button => {
    if (button.closest('#modalEditAdmin')) {
        button.addEventListener('click', function() {
            closeModal('modalEditAdmin');
        });
    }
    if (button.closest('#modalTambahAdmin')) {
        button.addEventListener('click', function() {
            closeModal('modalTambahAdmin');
        });
    }
});
    </script>
</body>
</html>