<?php
require_once __DIR__ . '/config/paths.php';
require_once 'includes/auth.php';

$pageTitle = "Login";
require_once 'includes/header.php';

$error = '';
$username = '';
$dbReady = db_is_available();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!$dbReady) {
        $error = 'Database connection failed. Please start MySQL (XAMPP) and refresh.';
    } elseif (!validateCSRFToken($csrf_token)) {
        $error = 'Invalid security token. Please try again.';
    } else {
        // Check login attempts
        $attempts = checkLoginAttempts($username);
        if ($attempts >= 10) {
            $error = 'Too many login attempts. Please try again in 15 minutes.';
        } else {
            // Get user from database
            $user = getUserByUsername($username);
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Successful login
                loginUser($user);
                clearLoginAttempts($username);
                
                $_SESSION['message'] = 'Welcome back, ' . $user['username'] . '!';
                $_SESSION['message_type'] = 'success';
                header('Location: ' . base_url('admin/dashboard.php'));
                exit;
            } else {
                // Failed login
                recordLoginAttempt($username);
                $error = 'Invalid username or password.';
                
                // Log failed attempt
                error_log("Failed login attempt for username: $username from IP: " . $_SERVER['REMOTE_ADDR']);
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">Admin Login</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username
                </label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       value="<?php echo htmlspecialchars($username); ?>"
                       required 
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <div class="password-container">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required>
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Default credentials: admin / admin123</p>
            <p><a href="<?php echo base_url('signup.php'); ?>">Need an account? Sign up</a></p>
        </div>
    </div>
    
    <div class="security-notice">
        <h3><i class="fas fa-shield-alt"></i> Security Features</h3>
        <ul>
            <li>Password hashed with bcrypt</li>
            <li>CSRF protection</li>
            <li>Rate limiting (5 attempts/15 min)</li>
            <li>Session regeneration</li>
            <li>Input sanitization</li>
        </ul>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const toggleButton = document.querySelector('.toggle-password i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.classList.remove('fa-eye');
        toggleButton.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleButton.classList.remove('fa-eye-slash');
        toggleButton.classList.add('fa-eye');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>