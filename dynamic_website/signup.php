<?php
require_once __DIR__ . '/config/paths.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$pageTitle = "Sign Up";
require_once 'includes/header.php';

$errors = [];
$username = '';
$email = '';

$dbReady = db_is_available();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!$dbReady) {
        $errors[] = 'Database connection failed. Please start MySQL (XAMPP) and refresh.';
    } elseif (!validateCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        if (strlen($username) < 3) {
            $errors[] = 'Username must be at least 3 characters.';
        }
        if (!validateEmail($email)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (!validatePassword($password)) {
            $errors[] = 'Password must be 8+ chars with uppercase, lowercase, and a number.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $existing = getUserByUsername($username);
            if ($existing) {
                $errors[] = 'Username already taken.';
            } else {
                $created = createUser($username, $email, $password, 'editor');
                if ($created) {
                    $_SESSION['message'] = 'Account created. Please log in.';
                    $_SESSION['message_type'] = 'success';
                    header('Location: ' . base_url('login.php'));
                    exit;
                } else {
                    $errors[] = 'Failed to create account. Please try again.';
                }
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">Create Account</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div><?php echo htmlspecialchars($err); ?></div>
                <?php endforeach; ?>
            </div>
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
                <label for="email">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="<?php echo htmlspecialchars($email); ?>"
                       required>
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
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('password', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small>Password must be 8+ chars with upper, lower, and number.</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">
                    <i class="fas fa-lock"></i> Confirm Password
                </label>
                <div class="password-container">
                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           required>
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('confirm_password', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary btn-block">
                <i class="fas fa-user-plus"></i> Sign Up
            </button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="<?php echo base_url('login.php'); ?>">Log in</a></p>
        </div>
    </div>

    <div class="security-notice">
        <h3><i class="fas fa-info-circle"></i> Quick Tips</h3>
        <ul>
            <li>Use a strong password.</li>
            <li>Keep your credentials secure.</li>
            <li>Admins can promote users if needed.</li>
        </ul>
    </div>
</div>

<script>
function togglePasswordVisibility(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

