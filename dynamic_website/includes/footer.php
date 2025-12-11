    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Kristian Cortez. All rights reserved.</p>
            <p>Built with PHP, MySQL, and modern web technologies</p>
            <?php if (isLoggedIn()): ?>
                <p class="admin-info">
                    <i class="fas fa-shield-alt"></i> Admin Mode: Active
                    | Session: <?php echo time() - $_SESSION['login_time']; ?> seconds
                </p>
            <?php endif; ?>
        </div>
    </footer>

    <script src="<?php echo base_url('js/main.js'); ?>"></script>
    <?php if (isLoggedIn()): ?>
        <script src="<?php echo base_url('js/admin.js'); ?>"></script>
    <?php endif; ?>
</body>
</html>