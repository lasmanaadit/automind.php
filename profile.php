<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];
$message = '';

// Simulasi database motor
$motorFile = 'motor_data.json';
$motors = [];
if (file_exists($motorFile)) {
    $motors = json_decode(file_get_contents($motorFile), true) ?: [];
}

// Proses update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        if (!empty($username) && !empty($email)) {
            // Update session
            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['email'] = $email;
            $user = $_SESSION['user'];
            
            // Simpan ke file (dalam aplikasi nyata, simpan ke database)
            $users = json_decode(file_get_contents('users.json'), true) ?: [];
            foreach ($users as &$u) {
                if ($u['email'] === $_SESSION['user']['email']) {
                    $u['username'] = $username;
                    break;
                }
            }
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            
            $message = 'Profile updated successfully!';
        }
    } elseif ($action === 'update_avatar') {
        // Handle avatar upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = uniqid() . '_' . basename($_FILES['avatar']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadFile)) {
                $_SESSION['user']['avatar'] = $uploadFile;
                $user = $_SESSION['user'];
                $message = 'Profile picture updated successfully!';
            } else {
                $message = 'Failed to upload profile picture.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <title>Profile - AutoMind</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="profile-container">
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
            <header class="page-header">
                <h1 class="page-title">Profile</h1>
                <?php if ($message): ?>
                    <div style="color: green; margin-top: 10px;"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
            </header>

            <!-- Profile Section -->
            <section class="profile-section">
                <form method="post" enctype="multipart/form-data" id="profileForm">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="profile-content">
                        <!-- Avatar Section -->
                        <div class="avatar-section">
                            <div class="avatar-container">
                                <img src="<?php echo isset($user['avatar']) ? htmlspecialchars($user['avatar']) : '93.png'; ?>" 
                                     alt="Profile picture" 
                                     class="avatar-image" 
                                     id="avatarPreview" />
                                <button type="button" 
                                        class="edit-avatar-btn"
                                        aria-label="Edit profile picture"
                                        onclick="document.getElementById('avatarInput').click()">
                                    Edit
                                </button>
                                <input type="file" 
                                       id="avatarInput" 
                                       name="avatar" 
                                       accept="image/*" 
                                       style="display: none;"
                                       onchange="uploadAvatar(this)">
                            </div>
                        </div>

                        <!-- Profile Fields -->
                        <div class="profile-fields">
                            <!-- Username Field -->
                            <div class="profile-field">
                                <label for="username-input" class="field-label">Username</label>
                                <div class="field-wrapper">
                                    <input type="text"
                                           id="username-input"
                                           name="username"
                                           value="<?php echo htmlspecialchars($user['username'] ?? 'Lasmanaadit'); ?>"
                                           class="field-input editable"
                                           required />
                                    <button type="button"
                                            class="edit-field-btn"
                                            aria-label="Edit username"
                                            onclick="enableEdit('username-input')">
                                        <span class="visually-hidden">Edit</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Email Field -->
                            <div class="profile-field">
                                <label for="email-input" class="field-label">Email</label>
                                <div class="field-wrapper">
                                    <input type="email"
                                           id="email-input"
                                           name="email"
                                           value="<?php echo htmlspecialchars($user['email'] ?? 'lasmanaadit@gmail.com'); ?>"
                                           class="field-input editable"
                                           required />
                                    <button type="button"
                                            class="edit-field-btn"
                                            aria-label="Edit email"
                                            onclick="enableEdit('email-input')">
                                        <span class="visually-hidden">Edit</span>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Save Button -->
                            <div class="profile-field">
                                <button type="submit" class="submit-btn" style="margin-top: 20px;">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </main>

        <!-- Footer -->
        <footer class="page-footer">
            <p class="copyright">© <?php echo date('Y'); ?> AutoMind. All Rights Reserved.</p>
        </footer>
    </div>

    <script>
        // Enable field editing
        function enableEdit(fieldId) {
            const field = document.getElementById(fieldId);
            field.readOnly = false;
            field.focus();
            field.classList.add('editable');
        }

        // Upload avatar
        function uploadAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarPreview').src = e.target.result;
                    
                    // Submit form untuk upload avatar
                    const form = document.getElementById('profileForm');
                    const actionInput = form.querySelector('input[name="action"]');
                    actionInput.value = 'update_avatar';
                    
                    // Buat FormData baru untuk upload file
                    const formData = new FormData();
                    formData.append('action', 'update_avatar');
                    formData.append('avatar', input.files[0]);
                    
                    fetch('profile.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(() => {
                        location.reload();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to upload avatar');
                    });
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Handle form submission
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validasi form
            const username = document.getElementById('username-input').value.trim();
            const email = document.getElementById('email-input').value.trim();
            
            if (!username || !email) {
                alert('Please fill in all fields');
                return;
            }
            
            if (!validateEmail(email)) {
                alert('Please enter a valid email address');
                return;
            }
            
            // Submit form
            this.submit();
        });

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    </script>
</body>
</html>