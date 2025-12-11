<?php
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = "Admin Dashboard";
require_once '../includes/header.php';

$stats = getPortfolioStats();
?>

<main class="container admin-page">
<div class="dashboard">
    <div class="dashboard-header">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <div class="user-info">
            <span class="user-role"><?php echo $_SESSION['role']; ?></span>
            <span class="login-time">Logged in since <?php echo date('H:i', $_SESSION['login_time']); ?></span>
        </div>
    </div>
    
    <!-- Stats Overview -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #3b82f6;">
                <i class="fas fa-project-diagram"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['projects']; ?></h3>
                <p>Projects</p>
            </div>
            <a href="edit-projects.php" class="stat-link">Manage <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #10b981;">
                <i class="fas fa-code"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['skills']; ?></h3>
                <p>Skills</p>
            </div>
            <a href="edit-skills.php" class="stat-link">Manage <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #8b5cf6;">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['education']; ?></h3>
                <p>Education Items</p>
            </div>
            <a href="edit-education.php" class="stat-link">Manage <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #f59e0b;">
                <i class="fas fa-certificate"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['certifications']; ?></h3>
                <p>Certifications</p>
            </div>
            <a href="edit-education.php?filter=cert" class="stat-link">Manage <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
        <div class="actions-grid">
            <a href="edit-about.php" class="action-card">
                <i class="fas fa-user-edit"></i>
                <h4>Edit About Section</h4>
                <p>Update personal information and bio</p>
            </a>
            
            <a href="edit-projects.php?action=add" class="action-card">
                <i class="fas fa-plus-circle"></i>
                <h4>Add New Project</h4>
                <p>Create a new project entry</p>
            </a>
            
            <a href="upload.php" class="action-card">
                <i class="fas fa-upload"></i>
                <h4>Upload Images</h4>
                <p>Upload project images or media</p>
            </a>
            
            <a href="../index.php" class="action-card" target="_blank">
                <i class="fas fa-eye"></i>
                <h4>View Portfolio</h4>
                <p>Preview your portfolio</p>
            </a>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="recent-activity">
        <h2><i class="fas fa-history"></i> Recent Activity</h2>
        <div class="activity-list">
            <?php
            $pdo = getDBConnection();
            $recentUpdates = $pdo->query("
                SELECT type, title, updated_at FROM (
                    SELECT 'Project' AS type, title, COALESCE(updated_at, created_at) AS updated_at FROM projects
                    UNION ALL
                    SELECT 'Skill' AS type, name AS title, created_at AS updated_at FROM skills
                    UNION ALL
                    SELECT 'Education' AS type, institution AS title, COALESCE(updated_at, created_at) AS updated_at FROM education
                ) AS activity
                ORDER BY updated_at DESC
                LIMIT 5
            ")->fetchAll();
            
            foreach ($recentUpdates as $activity):
            ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-<?php 
                            switch($activity['type']) {
                                case 'Project': echo 'project-diagram'; break;
                                case 'Skill': echo 'code'; break;
                                case 'Education': echo 'graduation-cap'; break;
                                default: echo 'edit';
                            }
                        ?>"></i>
                    </div>
                    <div class="activity-content">
                        <h4><?php echo htmlspecialchars($activity['title']); ?></h4>
                        <p><?php echo $activity['type']; ?> • <?php echo date('M d, Y H:i', strtotime($activity['updated_at'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- System Info -->
    <div class="system-info">
        <h2><i class="fas fa-info-circle"></i> System Information</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">PHP Version:</span>
                <span class="info-value"><?php echo phpversion(); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Database:</span>
                <span class="info-value">MySQL</span>
            </div>
            <div class="info-item">
                <span class="info-label">Server:</span>
                <span class="info-value"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Session ID:</span>
                <span class="info-value"><?php echo substr(session_id(), 0, 8) . '...'; ?></span>
            </div>
        </div>
    </div>
</div>

</main>

<?php require_once '../includes/footer.php'; ?>