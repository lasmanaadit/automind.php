<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Simulasi data servis
$servisFile = 'servis_data.json';
$servisData = [];
if (file_exists($servisFile)) {
    $servisData = json_decode(file_get_contents($servisFile), true) ?: [];
}

$success = '';

// Proses form servis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');
    $kilometer = trim($_POST['kilometer'] ?? '');
    $item = trim($_POST['item'] ?? '');
    $last_oil = trim($_POST['last_oil'] ?? '');
    
    // Validasi
    $errors = [];
    
    if (empty($keterangan)) {
        $errors[] = 'Keterangan servis harus diisi';
    }
    
    if (empty($tanggal)) {
        $errors[] = 'Tanggal harus diisi';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $errors[] = 'Format tanggal tidak valid';
    }
    
    if (empty($kilometer)) {
        $errors[] = 'Kilometer harus diisi';
    } elseif (!is_numeric($kilometer)) {
        $errors[] = 'Kilometer harus berupa angka';
    }
    
    if (empty($item)) {
        $errors[] = 'Item yang diganti harus diisi';
    }
    
    if (empty($errors)) {
        // Format kilometer
        $kilometerFormatted = number_format($kilometer, 0, ',', '.');
        
        // Data servis baru
        $newServis = [
            'id' => uniqid(),
            'user_email' => $user['email'],
            'keterangan' => $keterangan,
            'tanggal' => $tanggal,
            'kilometer' => $kilometerFormatted,
            'item' => $item,
            'last_oil' => $last_oil,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Tambah ke array
        $servisData[] = $newServis;
        
        // Simpan ke file
        file_put_contents($servisFile, json_encode($servisData, JSON_PRETTY_PRINT));
        
        // Simpan tanggal terakhir ganti oli
        if (!empty($last_oil)) {
            $_SESSION['last_oil_change'] = $last_oil;
        }
        
        $success = 'Data servis berhasil ditambahkan!';
        
        // Redirect ke halaman home setelah 2 detik
        header('Refresh: 2; URL=home.php');
    } else {
        $success = implode('<br>', $errors);
    }
}

// Ambil tanggal terakhir ganti oli dari session
$lastOilChange = $_SESSION['last_oil_change'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Servis - AutoMind</title>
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
            <h1 class="page-title">Servis</h1>
            <button class="back-btn" onclick="window.history.back()">
                <span class="back-icon">←</span>
                Kembali
            </button>
        </header>

        <!-- Form Container -->
        <div class="form-container">
            <!-- Form Card -->
            <section class="form-card">
                <h2 class="form-title">Catat Servis</h2>
                
                <?php if ($success): ?>
                    <div style="<?php echo strpos($success, 'berhasil') !== false ? 'color: green;' : 'color: red;'; ?> margin-bottom: 20px;">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form id="servisForm" method="post" action="cataservis.php">
                    <!-- Keterangan Servis -->
                    <div class="form-group">
                        <label class="form-label">Keterangan servis</label>
                        <textarea 
                            class="form-input" 
                            name="keterangan"
                            placeholder="Deskripsikan servis yang dilakukan..." 
                            required><?php echo isset($_POST['keterangan']) ? htmlspecialchars($_POST['keterangan']) : ''; ?></textarea>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-group">
                        <label class="form-label">Tanggal</label>
                        <div class="date-input">
                            <input type="date" 
                                   class="form-input" 
                                   name="tanggal"
                                   value="<?php echo isset($_POST['tanggal']) ? htmlspecialchars($_POST['tanggal']) : date('Y-m-d'); ?>"
                                   required>
                        </div>
                        <span class="date-hint">Format: dd/mm/yyyy</span>
                    </div>

                    <!-- Kilometer -->
                    <div class="form-group">
                        <label class="form-label">Kilometer</label>
                        <input type="number" 
                               class="form-input" 
                               name="kilometer"
                               placeholder="Contoh: 2.500" 
                               min="0" 
                               value="<?php echo isset($_POST['kilometer']) ? htmlspecialchars($_POST['kilometer']) : ''; ?>"
                               required>
                    </div>

                    <!-- Item yang diganti -->
                    <div class="form-group">
                        <label class="form-label">Item yang diganti</label>
                        <textarea 
                            class="form-input" 
                            name="item"
                            placeholder="Tuliskan item yang diganti, pisahkan dengan koma jika lebih dari satu..."
                            required><?php echo isset($_POST['item']) ? htmlspecialchars($_POST['item']) : ''; ?></textarea>
                    </div>

                    <!-- Terakhir Ganti oli (Opsional) -->
                    <div class="form-group">
                        <label class="form-label">
                            Terakhir Ganti oli <span class="optional">(Opsional)</span>
                        </label>
                        <div class="date-input">
                            <input type="date" 
                                   class="form-input" 
                                   name="last_oil"
                                   value="<?php echo isset($_POST['last_oil']) ? htmlspecialchars($_POST['last_oil']) : $lastOilChange; ?>"
                                   placeholder="Pilih tanggal terakhir ganti oli">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn">Tambahkan Data</button>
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
        // Format input kilometer
        document.querySelector('input[name="kilometer"]')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
            }
            e.target.value = value;
        });

        // Set max date to today
        document.querySelectorAll('input[type="date"]').forEach(input => {
            input.max = new Date().toISOString().split('T')[0];
        });

        // Form validation
        document.getElementById('servisForm')?.addEventListener('submit', function(e) {
            const kilometerInput = this.querySelector('input[name="kilometer"]');
            if (kilometerInput) {
                let value = kilometerInput.value.replace(/\./g, '');
                kilometerInput.value = value;
            }
        });
    </script>
</body>
</html>