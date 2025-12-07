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
            <a href="login.html" class="nav-item logout">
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
            <button class="add-motor-btn">
                <span class="add-motor-text">Tambahkan Motor</span>
                <div class="fa fa-plus"></div>
            </button>
        </header>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- My Motor Card -->
            <section class="card my-motor-card">
                <h2 class="card-title">Motor Saya</h2>
                <img src="image-1.png" alt="Yamaha Aerox 2024" class="motor-image">
                <h3 class="motor-name">Yamaha Aerox (2024)</h3>
                <button class="service-btn">Catat Servis</button>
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
                <div class="service-table">
                    <div class="table-header">
                        <button class="column-header">
                            <span>Servis</span>
                            <div class="sort-icon flex-center">▼</div>
                        </button>
                        <button class="column-header">
                            <span>Tanggal</span>
                            <div class="sort-icon flex-center">▼</div>
                        </button>
                        <button class="column-header">
                            <span>Kilometer</span>
                            <div class="sort-icon flex-center">▼</div>
                        </button>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Ganti Oil</div>
                        <div class="table-data">12/09/2025</div>
                        <div class="table-data">2.458</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Pembernihan CYT</div>
                        <div class="table-data">12/09/2025</div>
                        <div class="table-data">2.458</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Ganti Oil Garden</div>
                        <div class="table-data">12/09/2025</div>
                        <div class="table-data">2.458</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Ganti Vibelt</div>
                        <div class="table-data">12/09/2025</div>
                        <div class="table-data">2.887</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Ganti Ban</div>
                        <div class="table-data">12/09/2025</div>
                        <div class="table-data">2.458</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Overhaul</div>
                        <div class="table-data">12/09/2025</div>
                        <div class="table-data">2.458</div>
                    </div>
                </div>
            </section>

            <!-- Choose Motor Card -->
            <section class="card choose-motor-card">
                <h2 class="card-title">Pilih Motor</h2>
                
                <!-- More Options Button -->
                <button class="more-options">
                    <div class="more-icon flex-center">⋮</div>
                </button>

                <!-- Choose Motor Table -->
                <div class="choose-table">
                    <div class="table-header">
                        <button class="column-header">
                            <span>Title</span>
                            <div class="sort-icon flex-center">▼</div>
                        </button>
                        <button class="column-header">
                            <span>Talvun</span>
                            <div class="sort-icon flex-center">▼</div>
                        </button>
                    </div>

                    <div class="table-row">
                        <div class="table-data">KIM</div>
                        <div class="table-data">2018</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Yamaha Aerox</div>
                        <div class="table-data">2024</div>
                    </div>

                    <div class="table-row">
                        <div class="table-data">Honda Genio</div>
                        <div class="table-data">2019</div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Next Service Card (Positioned Absolutely) -->
        <section class="card next-service-card">
            <h2 class="card-title">Next Service</h2>
            
            <!-- More Options Button -->
            <button class="more-options">
                <div class="more-icon flex-center">⋮</div>
            </button>

            <!-- Next Service Table -->
            <div class="next-service-table">
                <div class="table-header">
                    <button class="column-header">
                        <span>Servis</span>
                        <div class="sort-icon flex-center">▼</div>
                    </button>
                    <button class="column-header">
                        <span>Tanggal</span>
                        <div class="sort-icon flex-center">▼</div>
                    </button>
                    <button class="column-header">
                        <span>Kilometer</span>
                        <div class="sort-icon flex-center">▼</div>
                    </button>
                </div>

                <div class="table-row">
                    <div class="table-data">Ganti Oil</div>
                    <div class="table-data">12/10/2025</div>
                    <div class="table-data">3.458</div>
                </div>

                <div class="table-row">
                    <div class="table-data">Pembernihan CYT</div>
                    <div class="table-data">12/12/2025</div>
                    <div class="table-data">6.485</div>
                </div>

                <div class="table-row">
                    <div class="table-data">Ganti Oil Garden</div>
                    <div class="table-data">28/12/2025</div>
                    <div class="table-data">6.438</div>
                </div>

                <div class="table-row">
                    <div class="table-data">Ganti Vibelt</div>
                    <div class="table-data">27/09/2026</div>
                    <div class="table-data">20.438</div>
                </div>

                <div class="table-row">
                    <div class="table-data">Ganti ban</div>
                    <div class="table-data">19/12/2027</div>
                    <div class="table-data">30.434</div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p class="copyright">© 2022 AutoMind. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="#terms" class="footer-link">Terms of Use</a>
            <a href="#blog" class="footer-link">Blog</a>
        </div>
    </footer>
</body>
</html>