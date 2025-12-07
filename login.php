<?php
session_start();

// Simulasi data user (dalam aplikasi nyata, ini dari database)
$users = [
    'balamia@gmail.com' => 'password123',
    'lasmanaadit@gmail.com' => 'password456'
];

$error = '';
$success = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email-username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validasi
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid';
    } elseif (!isset($users[$email]) || $users[$email] !== $password) {
        $error = 'Email atau password salah';
    } else {
        // Login berhasil
        $_SESSION['user'] = [
            'email' => $email,
            'username' => explode('@', $email)[0]
        ];
        $success = 'Login berhasil!';
        
        // Redirect ke halaman home
        header('Refresh: 2; URL=home.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <title>Login to your account</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css" />
    <link rel="stylesheet" href="loginregister.css" />
</head>
<body data-color-mode="light-mode">
    <main class="login-page">
        <form class="login-card" method="post" action="login.php" novalidate>
            <!-- Header -->
            <header class="form-header">
                <h1 class="form-title">Login to your account</h1>
                <?php if ($error): ?>
                    <div style="color: red; margin-top: 10px;"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div style="color: green; margin-top: 10px;"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
            </header>

            <!-- Form Content -->
            <div class="form-content">
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email-username" class="form-label">Email/username</label>
                    <div class="input-container">
                        <input
                            class="input-field"
                            id="email-username"
                            name="email-username"
                            placeholder="balamia@gmail.com"
                            type="email"
                            autocomplete="email"
                            required
                            aria-required="true"
                            value="<?php echo isset($_POST['email-username']) ? htmlspecialchars($_POST['email-username']) : ''; ?>"
                        />
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <div class="form-label-row">
                        <label for="password" class="form-label">Password</label>
                        <a href="#" class="form-link">Lupa?</a>
                    </div>
                    <div class="password-input">
                        <input
                            class="input-field"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            type="password"
                            autocomplete="current-password"
                            required
                            aria-required="true"
                        />
                        <button 
                            type="button" 
                            class="toggle-password" 
                            aria-label="Toggle password visibility"
                            data-password-input="password"
                        >
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23344054' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'%3E%3C/path%3E%3Ccircle cx='12' cy='12' r='3'%3E%3C/circle%3E%3C/svg%3E" 
                                 alt="Show password" 
                                 class="eye-icon"
                            />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="form-footer">
                <button type="submit" class="submit-button">
                    <span>Login</span>
                </button>
                
                <div class="register-prompt">
                    <span class="register-text">Tidak Punya Akun?</span>
                    <a href="register.php" class="form-link">Register</a>
                </div>
            </footer>
        </form>
    </main>

    <script>
        // Toggle password visibility
        document.querySelector('.toggle-password').addEventListener('click', function() {
            const passwordInput = document.getElementById(this.getAttribute('data-password-input'));
            const eyeIcon = this.querySelector('.eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23344054' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24'%3E%3C/path%3E%3Cline x1='1' y1='1' x2='23' y2='23'%3E%3C/line%3E%3C/svg%3E";
                eyeIcon.alt = "Hide password";
                this.setAttribute('aria-label', 'Hide password');
            } else {
                passwordInput.type = 'password';
                eyeIcon.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23344054' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'%3E%3C/path%3E%3Ccircle cx='12' cy='12' r='3'%3E%3C/circle%3E%3C/svg%3E";
                eyeIcon.alt = "Show password";
                this.setAttribute('aria-label', 'Show password');
            }
        });

        // Form validation
        document.querySelector('.login-card').addEventListener('submit', function(e) {
            const emailInput = document.getElementById('email-username');
            const passwordInput = document.getElementById('password');
            let isValid = true;
            
            // Email validation
            if (!emailInput.value || !emailInput.validity.valid) {
                emailInput.style.borderColor = '#F04438';
                isValid = false;
            } else {
                emailInput.style.borderColor = '';
            }
            
            // Password validation
            if (!passwordInput.value) {
                passwordInput.style.borderColor = '#F04438';
                isValid = false;
            } else {
                passwordInput.style.borderColor = '';
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Clear error state on input
        document.querySelectorAll('.input-field').forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '';
            });
        });

        // Theme toggle functionality (optional)
        function toggleTheme() {
            const body = document.body;
            const currentTheme = body.getAttribute('data-color-mode') || 'light-mode';
            const newTheme = currentTheme === 'light-mode' ? 'dark-mode' : 'light-mode';
            body.setAttribute('data-color-mode', newTheme);
        }
    </script>
</body>
</html>