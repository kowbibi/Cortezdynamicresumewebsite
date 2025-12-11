<?php
require_once __DIR__ . '/../config/paths.php';
require_once 'auth.php';
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>Dynamic Portfolio</title>
    <link rel="stylesheet" href="<?php echo base_url('css/style.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
    <script>
        // Base path for JavaScript
        var BASE_PATH = '<?php echo BASE_PATH; ?>';
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="<?php echo base_url('index.php'); ?>">Kristian Cortez</a>
                <?php if (isLoggedIn()): ?>
                    <span class="user-badge">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <?php endif; ?>
            </div>
            <ul class="nav-links">
                <li><a href="<?php echo base_url('index.php#about'); ?>">About</a></li>
                <li><a href="<?php echo base_url('index.php#skills'); ?>">Skills</a></li>
                <li><a href="<?php echo base_url('index.php#projects'); ?>">Projects</a></li>
                <li><a href="<?php echo base_url('index.php#education'); ?>">Education</a></li>
                <li><a href="<?php echo base_url('index.php#contact'); ?>">Contact</a></li>
                
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo base_url('admin/dashboard.php'); ?>">Dashboard</a></li>
                    <li><a href="<?php echo base_url('logout.php'); ?>">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo base_url('login.php'); ?>">Login</a></li>
                    <li><a href="<?php echo base_url('signup.php'); ?>">Sign Up</a></li>
                <?php endif; ?>
            </ul>
            <button class="theme-toggle" type="button" aria-label="Toggle theme">
                <i class="fas fa-moon"></i>
            </button>
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
            <?php 
            echo htmlspecialchars($_SESSION['message']);
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        </div>
    <?php endif; ?>