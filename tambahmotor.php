<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Simulasi data motor
$motorFile = 'motor_data.json';
$motors = [];
if (file_exists($motorFile)) {
    $motors = json_decode(file_get_contents($motorFile), true) ?: [];
}

$success = '';
$errors = [];

// Proses form tambah motor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $merk = trim($_POST['merk'] ?? '');
    $tipe = trim($_POST['tipe'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');
    $kilometer = trim($_POST['kilometer'] ?? '');
    $transmisi = trim($_POST['transmisi'] ?? '');
    
    // Handle file upload
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/motors/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['foto']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        // Cek tipe file
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($_FILES['foto']['tmp_name']);
        
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadFile)) {
                $foto = $uploadFile;
            } else {
                $errors[] = 'Gagal mengunggah foto';
            }
        } else {
            $errors[] = 'Tipe file tidak diizinkan. Hanya JPG, PNG, dan GIF yang diperbolehkan';
        }
    } else {
        $errors[] = 'Foto motor harus diunggah';
    }
    
    // Validasi
    if (empty($merk)) {
        $errors[] = 'Merk motor harus diisi';
    }
    
    if (empty($tipe)) {
        $errors[] = 'Tipe motor harus diisi';
    }
    
    if (empty($tahun)) {
        $errors[] = 'Tahun pembuatan harus diisi';
    } elseif (!is_numeric($tahun) || $tahun < 1900 || $tahun > date('Y')) {
        $errors[] = 'Tahun pembuatan tidak valid';
    }
    
    if (empty($kilometer)) {
        $errors[] = 'Kilometer motor harus diisi';
    } elseif (!is_numeric($kilometer)) {
        $errors[] = 'Kilometer harus berupa angka';
    }
    
    if (empty($transmisi)) {
        $errors[] = 'Transmisi harus dipilih';
    }
    
    // Jika tidak ada error, simpan data
    if (empty($errors) && $foto) {
        // Format kilometer
        $kilometerFormatted = number_format($kilometer, 0, ',', '.');
        
        // Data motor baru
        $newMotor = [
            'id' => uniqid(),
            'user_email' => $user['email'],
            'merk' => $merk,
            'tipe' => $tipe,
            'tahun' => $tahun,
            'kilometer' => $kilometerFormatted,
            'kilometer_raw' => $kilometer,
            'transmisi' => $transmisi,
            'gambar' => $foto,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Tambah ke array
        $motors[] = $newMotor;
        
        // Simpan ke file
        file_put_contents($motorFile, json_encode($motors, JSON_PRETTY_PRINT));
        
        $success = 'Motor berhasil ditambahkan! Mengarahkan ke halaman garasi...';
        
        // Redirect ke halaman home setelah 2 detik
        header('Refresh: 2; URL=home.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Motor - AutoMind</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-text">Auto<span>Mind</span></div>
        </div>
        <div class="separator"></div>
        <nav class="nav-menu">
            <a href="home.php" class="nav-item">
                <div class="fas fa-home"></div>
                Dashboard
            </a>
            <a href="profile.php" class="nav-item profile">
                <i class="fas fa-user"></i>
                Profile
            </a>
            <a href="logout.php" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i>
                Log Out
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <h1 class="page-title">Tambah Motor</h1>
            <button class="back-btn" onclick="window.history.back()">
                <span class="back-icon">←</span>
                Kembali ke Garasi
            </button>
        </header>

        <!-- Form Container -->
        <div class="form-container-tm">
            <!-- Upload Photo Card -->
            <section class="upload-card">
                <h2 class="upload-title">Upload Foto motor</h2>
                
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('photoInput').click()">
                    <div class="upload-icon">
                        <span>📷</span>
                    </div>
                    <p class="upload-text">Klik untuk mengunggah foto</p>
                    <p class="upload-hint">atau seret dan lepas file di sini</p>
                </div>

                <div class="preview-container" id="previewContainer">
                    <img src="" alt="Preview" class="preview-image" id="previewImage">
                </div>

                <div class="progress-bar" id="progressBar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>

                <input type="file" id="photoInput" name="foto" accept="image/*" style="display: none;">
            </section>

            <!-- Form Card -->
            <section class="form-card">
                <h2 class="form-title">Masukan Data Motor</h2>
                
                <?php if ($success): ?>
                    <div style="color: green; margin-bottom: 20px;"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div style="color: red; margin-bottom: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form id="motorForm" method="post" action="tambahmotor.php" enctype="multipart/form-data">
                    <div class="form-grid">
                        <!-- Merk Motor -->
                        <div class="form-group">
                            <label class="form-label">Merk Motor</label>
                            <div class="select-wrapper">
                                <select class="form-input" name="merk" required>
                                    <option value="" disabled selected>Pilih merk motor</option>
                                    <option value="yamaha" <?php echo (isset($_POST['merk']) && $_POST['merk'] === 'yamaha') ? 'selected' : ''; ?>>Yamaha</option>
                                    <option value="honda" <?php echo (isset($_POST['merk']) && $_POST['merk'] === 'honda') ? 'selected' : ''; ?>>Honda</option>
                                    <option value="suzuki" <?php echo (isset($_POST['merk']) && $_POST['merk'] === 'suzuki') ? 'selected' : ''; ?>>Suzuki</option>
                                    <option value="kawasaki" <?php echo (isset($_POST['merk']) && $_POST['merk'] === 'kawasaki') ? 'selected' : ''; ?>>Kawasaki</option>
                                    <option value="vespa" <?php echo (isset($_POST['merk']) && $_POST['merk'] === 'vespa') ? 'selected' : ''; ?>>Vespa</option>
                                    <option value="lainnya" <?php echo (isset($_POST['merk']) && $_POST['merk'] === 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tipe Motor -->
                        <div class="form-group">
                            <label class="form-label">Tipe Motor</label>
                            <input type="text" 
                                   class="form-input" 
                                   name="tipe"
                                   placeholder="Contoh: Aerox 155" 
                                   value="<?php echo isset($_POST['tipe']) ? htmlspecialchars($_POST['tipe']) : ''; ?>"
                                   required>
                        </div>

                        <!-- Tahun Pembuatan -->
                        <div class="form-group">
                            <label class="form-label">Tahun Pembuatan</label>
                            <input type="number" 
                                   class="form-input" 
                                   name="tahun"
                                   placeholder="Contoh: 2024" 
                                   min="1900" 
                                   max="<?php echo date('Y'); ?>" 
                                   value="<?php echo isset($_POST['tahun']) ? htmlspecialchars($_POST['tahun']) : ''; ?>"
                                   required>
                        </div>

                        <!-- Kilometer Motor -->
                        <div class="form-group full-width">
                            <label class="form-label">Kilometer Motor (ODO)</label>
                            <input type="number" 
                                   class="form-input" 
                                   name="kilometer"
                                   placeholder="Contoh: 1500" 
                                   min="0" 
                                   value="<?php echo isset($_POST['kilometer']) ? htmlspecialchars($_POST['kilometer']) : ''; ?>"
                                   required>
                        </div>

                        <!-- Transmisi -->
                        <div class="form-group">
                            <label class="form-label">Transmisi</label>
                            <div class="select-wrapper">
                                <select class="form-input" name="transmisi" required>
                                    <option value="" disabled selected>Pilih tipe transmisi</option>
                                    <option value="matic" <?php echo (isset($_POST['transmisi']) && $_POST['transmisi'] === 'matic') ? 'selected' : ''; ?>>Matic (CVT)</option>
                                    <option value="manual" <?php echo (isset($_POST['transmisi']) && $_POST['transmisi'] === 'manual') ? 'selected' : ''; ?>>Manual Kopling</option>
                                    <option value="semi-auto" <?php echo (isset($_POST['transmisi']) && $_POST['transmisi'] === 'semi-auto') ? 'selected' : ''; ?>>Manual Kopling otomatis</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn">Tambahkan Motor</button>
                </form>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p class="copyright">© <?php echo date('Y'); ?> AutoMind. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="#terms" class="footer-link">Terms of Use</a>
            <a href="#blog" class="footer-link">Blog</a>
        </div>
    </footer>

    <script>
        // Upload Foto
        const uploadArea = document.getElementById('uploadArea');
        const photoInput = document.getElementById('photoInput');
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const progressBar = document.getElementById('progressBar');
        const progressFill = document.getElementById('progressFill');

        // Drag and Drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = 'var(--secondary-blue)';
            uploadArea.style.backgroundColor = 'rgba(38, 0, 255, 0.05)';
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.style.borderColor = 'var(--gray-300)';
            uploadArea.style.backgroundColor = 'transparent';
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = 'var(--gray-300)';
            uploadArea.style.backgroundColor = 'transparent';
            
            if (e.dataTransfer.files.length) {
                handleFileUpload(e.dataTransfer.files[0]);
            }
        });

        photoInput.addEventListener('change', (e) => {
            if (e.target.files.length) {
                handleFileUpload(e.target.files[0]);
            }
        });

        function handleFileUpload(file) {
            if (!file.type.startsWith('image/')) {
                alert('Hanya file gambar yang diizinkan!');
                return;
            }

            // Validasi ukuran file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 5MB');
                return;
            }

            // Tampilkan progress bar
            progressBar.style.display = 'block';
            
            // Simulasi upload progress
            let progress = 0;
            const interval = setInterval(() => {
                progress += 10;
                progressFill.style.width = progress + '%';
                
                if (progress >= 100) {
                    clearInterval(interval);
                    
                    // Baca file sebagai URL data
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewImage.src = e.target.result;
                        previewContainer.style.display = 'block';
                        uploadArea.style.display = 'none';
                        progressBar.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            }, 50);
        }

        // Form validation
        document.getElementById('motorForm')?.addEventListener('submit', function(e) {
            if (!photoInput.files.length) {
                e.preventDefault();
                alert('Silakan upload foto motor terlebih dahulu!');
                return;
            }
        });
    </script>
</body>
</html>