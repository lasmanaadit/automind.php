<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Cek apakah user memiliki motor
$motorFile = 'motor_data.json';
$hasMotor = false;
if (file_exists($motorFile)) {
    $motors = json_decode(file_get_contents($motorFile), true) ?: [];
    
    // Filter motor berdasarkan user
    $userMotors = array_filter($motors, function($motor) use ($user) {
        return isset($motor['user_email']) && $motor['user_email'] === $user['email'];
    });
    
    $hasMotor = !empty($userMotors);
}

// Redirect ke home.php jika sudah memiliki motor
if ($hasMotor) {
    header('Location: home.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garasi Saya - AutoMind</title>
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
            <h1 class="page-title">Garasi Saya</h1>
            <button class="add-motor-btn" onclick="window.location.href='tambahmotor.php'">
                <span class="add-motor-text">Tambahkan Motor</span>
                <div class="add-motor-icon">+</div>
            </button>
        </header>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- My Motor Card (Empty State) -->
            <section class="card my-motor-card" onclick="window.location.href='tambahmotor.php'">
                <h2 class="card-title">Motor Saya</h2>
                <div class="empty-motor-icon">
                    <span>+</span>
                </div>
                <p class="empty-motor-text">Belum ada motor</p>
                <a href="tambahmotor.php" class="add-motor-link">
                    Klik untuk menambahkan motor
                    <span>→</span>
                </a>
            </section>

            <!-- Service History Card -->
            <section class="card service-history-card">
                <h2 class="card-title">Riwayat Servis</h2>
                
                <!-- Search Box -->
                <div class="search-box">
                    <div class="search-icon">
                        <div class="search-circle"></div>
                        <div class="search-line"></div>
                    </div>
                    <input type="text" class="search-input" placeholder="Search">
                </div>

                <!-- Service History Table -->
                <div class="table-container">
                    <div class="service-table">
                        <div class="table-header">
                            <button class="column-header">
                                <span>Servis</span>
                                <div class="sort-icon">▼</div>
                            </button>
                            <button class="column-header">
                                <span>Tanggal</span>
                                <div class="sort-icon">▼</div>
                            </button>
                            <button class="column-header">
                                <span>Kilometer</span>
                                <div class="sort-icon">▼</div>
                            </button>
                        </div>
                        <div class="empty-data">
                            <p>Belum ada data servis</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Choose Motor Card -->
            <section class="card choose-motor-card">
                <h2 class="card-title">Pilih Motor</h2>
                
                <!-- More Options Button -->
                <button class="more-options">
                    <div class="more-icon">⋮</div>
                </button>

                <!-- Choose Motor Table -->
                <div class="table-container">
                    <div class="choose-table">
                        <div class="table-header">
                            <button class="column-header">
                                <span>Title</span>
                                <div class="sort-icon">▼</div>
                            </button>
                            <button class="column-header">
                                <span>Talvun</span>
                                <div class="sort-icon">▼</div>
                            </button>
                        </div>
                        <div class="empty-data">
                            <p>Belum ada motor tersedia</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Next Service Card -->
        <section class="card next-service-card">
            <h2 class="card-title">Next Service</h2>
            
            <!-- More Options Button -->
            <button class="more-options">
                <div class="more-icon">⋮</div>
            </button>

            <!-- Next Service Table -->
            <div class="table-container">
                <div class="next-service-table">
                    <div class="table-header">
                        <button class="column-header">
                            <span>Servis</span>
                            <div class="sort-icon">▼</div>
                        </button>
                        <button class="column-header">
                            <span>Tanggal</span>
                            <div class="sort-icon">▼</div>
                        </button>
                        <button class="column-header">
                            <span>Kilometer</span>
                            <div class="sort-icon">▼</div>
                        </button>
                    </div>
                    <div class="empty-data">
                        <p>Belum ada jadwal servis</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p class="copyright">© <?php echo date('Y'); ?> AutoMind. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="#terms" class="footer-link">Terms of Use</a>
            <a href="#blog" class="footer-link">Blog</a>
        </div>
    </footer>

    <style>
        .empty-motor-icon {
            width: 100px;
            height: 100px;
            background-color: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 40px auto 20px;
        }
        
        .empty-motor-icon span {
            font-size: 40px;
            color: var(--secondary-blue);
        }
        
        .empty-motor-text {
            font-size: 18px;
            color: var(--gray-600);
            text-align: center;
            margin-bottom: 10px;
        }
        
        .add-motor-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--secondary-blue);
            text-decoration: none;
            font-weight: 500;
            margin-top: 10px;
        }
        
        .add-motor-link:hover {
            text-decoration: underline;
        }
        
        .empty-data {
            padding: 40px 20px;
            text-align: center;
            color: var(--gray-600);
        }
    </style>
</body>
</html>