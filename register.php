<?php
session_start();

// Simulasi database users
$usersFile = 'users.json';

// Load existing users
$users = [];
if (file_exists($usersFile)) {
    $users = json_decode(file_get_contents($usersFile), true) ?: [];
}

$errors = [];
$success = '';

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? '';
    $terms = isset($_POST['terms']) && $_POST['terms'] === 'on';
    
    // Validasi username
    if (empty($username)) {
        $errors['username'] = 'Username harus diisi';
    } elseif (strlen($username) < 3) {
        $errors['username'] = 'Username minimal 3 karakter';
    } elseif (strlen($username) > 20) {
        $errors['username'] = 'Username maksimal 20 karakter';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors['username'] = 'Username hanya boleh mengandung huruf, angka, dan underscore';
    }
    
    // Validasi email
    if (empty($email)) {
        $errors['email'] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    } else {
        // Cek apakah email sudah terdaftar
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $errors['email'] = 'Email sudah terdaftar';
                break;
            }
        }
    }
    
    // Validasi password
    if (empty($password)) {
        $errors['password'] = 'Password harus diisi';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password minimal 8 karakter';
    } elseif (!preg_match('/[a-zA-Z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Password harus mengandung huruf dan angka';
    }
    
    // Validasi konfirmasi password
    if (empty($confirmPassword)) {
        $errors['confirm-password'] = 'Konfirmasi password harus diisi';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm-password'] = 'Password tidak cocok';
    }
    
    // Validasi terms
    if (!$terms) {
        $errors['terms'] = 'Anda harus menyetujui terms and conditions';
    }
    
    // Jika tidak ada error, simpan user
    if (empty($errors)) {
        // Hash password (dalam produksi gunakan password_hash())
        $hashedPassword = md5($password); // Hanya contoh, gunakan password_hash() di production
        
        $userData = [
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Tambahkan user baru
        $users[] = $userData;
        
        // Simpan ke file
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
        
        // Set session
        $_SESSION['user'] = [
            'username' => $username,
            'email' => $email
        ];
        
        $success = 'Registrasi berhasil! Anda akan dialihkan ke halaman login.';
        
        // Redirect ke login setelah 3 detik
        header('Refresh: 3; URL=login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <title>Register - AutoMind</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css" />
    <link rel="stylesheet href="loginregister.css" />
</head>
<body data-color-mode="light-mode">
    <main class="register-page">
        <form class="register-card" method="post" action="register.php" novalidate>
            <!-- Header -->
            <header class="form-header">
                <h1 class="form-title">Create Account</h1>
                <p class="form-subtitle">Join AutoMind to manage your vehicle maintenance</p>
                <?php if ($success): ?>
                    <div style="color: green; margin-top: 10px;"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
            </header>

            <!-- Form Content -->
            <div class="form-content">
                <!-- Username Field -->
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-container">
                        <input
                            class="input-field <?php echo isset($errors['username']) ? 'error' : ''; ?>"
                            id="username"
                            name="username"
                            placeholder="Your Name"
                            type="text"
                            autocomplete="username"
                            required
                            aria-required="true"
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        />
                        <?php if (isset($errors['username'])): ?>
                            <div class="error-message show"><?php echo htmlspecialchars($errors['username']); ?></div>
                        <?php else: ?>
                            <div class="error-message" id="username-error">Username must be at least 3 characters</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-container">
                        <input
                            class="input-field <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                            id="email"
                            name="email"
                            placeholder="balamia@gmail.com"
                            type="email"
                            autocomplete="email"
                            required
                            aria-required="true"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        />
                        <?php if (isset($errors['email'])): ?>
                            <div class="error-message show"><?php echo htmlspecialchars($errors['email']); ?></div>
                        <?php else: ?>
                            <div class="error-message" id="email-error">Please enter a valid email address</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-input">
                        <input
                            class="input-field <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                            id="password"
                            name="password"
                            placeholder="Create a strong password"
                            type="password"
                            autocomplete="new-password"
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
                    <?php if (isset($errors['password'])): ?>
                        <div class="error-message show"><?php echo htmlspecialchars($errors['password']); ?></div>
                    <?php else: ?>
                        <div class="error-message" id="password-error">Password must be at least 8 characters with letters and numbers</div>
                    <?php endif; ?>
                </div>

                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label for="confirm-password" class="form-label">Konfirmasi Password</label>
                    <div class="password-input">
                        <input
                            class="input-field <?php echo isset($errors['confirm-password']) ? 'error' : ''; ?>"
                            id="confirm-password"
                            name="confirm-password"
                            placeholder="Confirm your password"
                            type="password"
                            autocomplete="new-password"
                            required
                            aria-required="true"
                        />
                        <button 
                            type="button" 
                            class="toggle-password" 
                            aria-label="Toggle password visibility"
                            data-password-input="confirm-password"
                        >
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23344054' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'%3E%3C/path%3E%3Ccircle cx='12' cy='12' r='3'%3E%3C/circle%3E%3C/svg%3E" 
                                 alt="Show password" 
                                 class="eye-icon"
                            />
                        </button>
                    </div>
                    <?php if (isset($errors['confirm-password'])): ?>
                        <div class="error-message show"><?php echo htmlspecialchars($errors['confirm-password']); ?></div>
                    <?php else: ?>
                        <div class="error-message" id="confirm-password-error">Passwords do not match</div>
                    <?php endif; ?>
                </div>

                <!-- Terms and Conditions -->
                <div class="terms-checkbox">
                    <input type="checkbox" id="terms" name="terms" <?php echo isset($_POST['terms']) ? 'checked' : ''; ?> />
                    <label for="terms" class="terms-label">
                        I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a>
                    </label>
                </div>
                <?php if (isset($errors['terms'])): ?>
                    <div class="error-message show"><?php echo htmlspecialchars($errors['terms']); ?></div>
                <?php else: ?>
                    <div class="error-message" id="terms-error">You must accept the terms and conditions</div>
                <?php endif; ?>
            </div>

            <!-- Success Message -->
            <?php if ($success): ?>
                <div class="success-message show" id="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Footer -->
            <footer class="form-footer">
                <button type="submit" class="submit-button" id="submit-button">
                    <span>Create Account</span>
                </button>
                
                <div class="login-prompt">
                    <span class="login-text">Already have an account?</span>
                    <a href="login.php" class="form-link">Login</a>
                </div>
            </footer>
        </form>
    </main>

    <script>
        // Toggle password visibility for both password fields
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const inputId = this.getAttribute('data-password-input');
                const passwordInput = document.getElementById(inputId);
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
        });

        // Client-side validation
        function validateUsername(username) {
            const minLength = 3;
            const maxLength = 20;
            const usernameRegex = /^[a-zA-Z0-9_]+$/;
            
            if (username.length < minLength) {
                return { isValid: false, message: `Username must be at least ${minLength} characters` };
            }
            if (username.length > maxLength) {
                return { isValid: false, message: `Username must be less than ${maxLength} characters` };
            }
            if (!usernameRegex.test(username)) {
                return { isValid: false, message: 'Username can only contain letters, numbers, and underscores' };
            }
            return { isValid: true, message: '' };
        }

        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!emailRegex.test(email)) {
                return { isValid: false, message: 'Please enter a valid email address' };
            }
            return { isValid: true, message: '' };
        }

        function validatePassword(password) {
            const minLength = 8;
            const hasLetter = /[a-zA-Z]/.test(password);
            const hasNumber = /\d/.test(password);
            
            if (password.length < minLength) {
                return { isValid: false, message: `Password must be at least ${minLength} characters` };
            }
            if (!hasLetter || !hasNumber) {
                return { isValid: false, message: 'Password must contain both letters and numbers' };
            }
            return { isValid: true, message: '' };
        }

        function validateConfirmPassword(password, confirmPassword) {
            if (password !== confirmPassword) {
                return { isValid: false, message: 'Passwords do not match' };
            }
            return { isValid: true, message: '' };
        }

        function showError(inputId, errorId, message) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            
            if (input) input.classList.add('error');
            if (error) {
                error.textContent = message;
                error.classList.add('show');
            }
        }

        function clearError(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            
            if (input) input.classList.remove('error', 'success');
            if (error) error.classList.remove('show');
        }

        // Real-time validation
        document.getElementById('username')?.addEventListener('input', function() {
            const validation = validateUsername(this.value);
            if (this.value === '') {
                clearError('username', 'username-error');
            } else if (!validation.isValid) {
                showError('username', 'username-error', validation.message);
            } else {
                clearError('username', 'username-error');
            }
        });

        document.getElementById('email')?.addEventListener('input', function() {
            const validation = validateEmail(this.value);
            if (this.value === '') {
                clearError('email', 'email-error');
            } else if (!validation.isValid) {
                showError('email', 'email-error', validation.message);
            } else {
                clearError('email', 'email-error');
            }
        });

        document.getElementById('password')?.addEventListener('input', function() {
            const validation = validatePassword(this.value);
            const confirmPassword = document.getElementById('confirm-password').value;
            
            if (this.value === '') {
                clearError('password', 'password-error');
            } else if (!validation.isValid) {
                showError('password', 'password-error', validation.message);
            } else {
                clearError('password', 'password-error');
            }
            
            if (confirmPassword) {
                const confirmValidation = validateConfirmPassword(this.value, confirmPassword);
                if (!confirmValidation.isValid) {
                    showError('confirm-password', 'confirm-password-error', confirmValidation.message);
                } else {
                    clearError('confirm-password', 'confirm-password-error');
                }
            }
        });

        document.getElementById('confirm-password')?.addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const validation = validateConfirmPassword(password, this.value);
            
            if (this.value === '') {
                clearError('confirm-password', 'confirm-password-error');
            } else if (!validation.isValid) {
                showError('confirm-password', 'confirm-password-error', validation.message);
            } else {
                clearError('confirm-password', 'confirm-password-error');
            }
        });

        // Clear error state on input
        document.querySelectorAll('.input-field').forEach(input => {
            input.addEventListener('input', function() {
                const errorId = this.id + '-error';
                const errorElement = document.getElementById(errorId);
                if (errorElement) {
                    errorElement.classList.remove('show');
                }
            });
        });

        // Clear terms error when checkbox is checked
        document.getElementById('terms')?.addEventListener('change', function() {
            document.getElementById('terms-error')?.classList.remove('show');
        });
    </script>
</body>
</html>