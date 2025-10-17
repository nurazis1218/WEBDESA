<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga - Website Desa</title>
    <link rel="stylesheet" href="style-dashboardWarga.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-area">
            <img src="logo-desa.png" alt="Logo Desa">
            <div class="logo-text">
                <h3>Warga Desa</h3>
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
                <a href="#">
                    <i class="fas fa-file-alt"></i>
                    <span>Pengajuan Saya</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Konten Utama -->
    <div class="main-content">
        <div class="dashboard-header">
            <h1>Dashboard Warga</h1>
            <div class="user-info">
                <div class="user-avatar">WS</div>
                <span>Warga Surya, NIK: 3301123456789012</span>
            </div>
        </div>
        
        <!-- Statistik Ringkas -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>5</h3>
                    <p>Total Pengajuan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>3</h3>
                    <p>Disetujui</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>1</h3>
                    <p>Menunggu</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>1</h3>
                    <p>Ditolak</p>
                </div>
            </div>
        </div>
        
        <!-- Form Pengajuan -->
        <div class="form-section">
            <div class="section-header">
                <h2>Form Pengajuan Keperluan</h2>
            </div>
            
            <form id="formPengajuan">
                <div class="form-group">
                    <label for="nik">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" id="nik" class="form-control" placeholder="Masukkan NIK Anda" required>
                </div>
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label for="jenisKeperluan">Jenis Keperluan</label>
                    <select id="jenisKeperluan" class="form-control" required>
                        <option value="">Pilih Jenis Keperluan</option>
                        <optgroup label="Layanan Kependudukan">
                            <option value="ktp">Kartu Tanda Penduduk (KTP)</option>
                            <option value="kk">Kartu Keluarga (KK)</option>
                            <option value="akta_lahir">Akta Kelahiran</option>
                            <option value="akta_kematian">Akta Kematian</option>
                            <option value="pindah_datang">Surat Pindah/Datang</option>
                        </optgroup>
                        <optgroup label="Surat Keterangan">
                            <option value="usaha">Surat Keterangan Usaha</option>
                            <option value="domisili">Surat Keterangan Domisili</option>
                            <option value="tidak_mampu">Surat Keterangan Tidak Mampu</option>
                            <option value="skck">Surat Keterangan Catatan Kepolisian (SKCK)</option>
                            <option value="belum_menikah">Surat Keterangan Belum Menikah</option>
                        </optgroup>
                        <optgroup label="Administrasi Pembangunan">
                            <option value="imb">Izin Mendirikan Bangunan (IMB)</option>
                            <option value="sertifikat_tanah">Sertifikat Tanah</option>
                            <option value="pengaduan">Pengaduan/Permasalahan</option>
                            <option value="bantuan">Permohonan Bantuan</option>
                        </optgroup>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan Tambahan</label>
                    <textarea id="keterangan" class="form-control" placeholder="Jelaskan keperluan Anda secara detail"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="noWa">Nomor WhatsApp</label>
                    <input type="text" id="noWa" class="