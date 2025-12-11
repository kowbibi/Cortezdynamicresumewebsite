<?php
require_once __DIR__ . '/../config/database.php';

// Database helper functions
function getAllAboutSections() {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare("SELECT * FROM about_sections ORDER BY display_order ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllSkills() {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare("SELECT * FROM skills ORDER BY category ASC, display_order ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getSkillsByCategory() {
    $skills = getAllSkills();
    $categorized = [];
    
    foreach ($skills as $skill) {
        $category = $skill['category'];
        if (!isset($categorized[$category])) {
            $categorized[$category] = [];
        }
        $categorized[$category][] = $skill;
    }
    
    return $categorized;
}

function getAllProjects() {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare("SELECT * FROM projects ORDER BY display_order ASC, year DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllEducation() {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare("SELECT * FROM education ORDER BY display_order ASC, end_year DESC, start_year DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

// CRUD operations for About sections
function addAboutSection($title, $content, $iconClass = null, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO about_sections (title, content, icon_class, display_order) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$title, $content, $iconClass, $displayOrder]);
}

function updateAboutSection($id, $title, $content, $iconClass = null, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("UPDATE about_sections SET title = ?, content = ?, icon_class = ?, display_order = ? WHERE id = ?");
    return $stmt->execute([$title, $content, $iconClass, $displayOrder, $id]);
}

function deleteAboutSection($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("DELETE FROM about_sections WHERE id = ?");
    return $stmt->execute([$id]);
}

// CRUD operations for Skills
function addSkill($category, $name, $proficiency = 0, $isFramework = false, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO skills (category, name, proficiency, is_framework, display_order) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$category, $name, $proficiency, $isFramework, $displayOrder]);
}

function updateSkill($id, $category, $name, $proficiency = 0, $isFramework = false, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("UPDATE skills SET category = ?, name = ?, proficiency = ?, is_framework = ?, display_order = ? WHERE id = ?");
    return $stmt->execute([$category, $name, $proficiency, $isFramework, $displayOrder, $id]);
}

function deleteSkill($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    return $stmt->execute([$id]);
}

// CRUD operations for Projects
function addProject($title, $description, $technologies, $year, $features = null, $imagePath = null, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO projects (title, description, technologies, year, features, image_path, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$title, $description, $technologies, $year, $features, $imagePath, $displayOrder]);
}

function updateProject($id, $title, $description, $technologies, $year, $features = null, $imagePath = null, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, technologies = ?, year = ?, features = ?, image_path = ?, display_order = ? WHERE id = ?");
    return $stmt->execute([$title, $description, $technologies, $year, $features, $imagePath, $displayOrder, $id]);
}

function deleteProject($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    return $stmt->execute([$id]);
}

// CRUD operations for Education
function addEducation($institution, $degree, $field, $startYear, $endYear, $description, $isCertification = false, $certValidUntil = null, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO education (institution, degree, field, start_year, end_year, description, is_certification, cert_valid_until, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$institution, $degree, $field, $startYear, $endYear, $description, $isCertification, $certValidUntil, $displayOrder]);
}

function updateEducation($id, $institution, $degree, $field, $startYear, $endYear, $description, $isCertification = false, $certValidUntil = null, $displayOrder = 0) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("UPDATE education SET institution = ?, degree = ?, field = ?, start_year = ?, end_year = ?, description = ?, is_certification = ?, cert_valid_until = ?, display_order = ? WHERE id = ?");
    return $stmt->execute([$institution, $degree, $field, $startYear, $endYear, $description, $isCertification, $certValidUntil, $displayOrder, $id]);
}

function deleteEducation($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("DELETE FROM education WHERE id = ?");
    return $stmt->execute([$id]);
}

// User management
function getUserByUsername($username) {
    $pdo = getDBConnection();
    if (!$pdo) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function createUser($username, $email, $password, $role = 'editor') {
    $pdo = getDBConnection();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$username, $email, $hashedPassword, $role]);
}

// Search functions
function searchProjects($keyword) {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE title LIKE ? OR description LIKE ? OR technologies LIKE ? ORDER BY year DESC");
    $searchTerm = "%$keyword%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

// Statistics
function getPortfolioStats() {
    $pdo = getDBConnection();
    if (!$pdo) {
        return ['projects' => 0, 'skills' => 0, 'education' => 0, 'certifications' => 0];
    }
    
    $stats = [
        'projects' => $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
        'skills' => $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn(),
        'education' => $pdo->query("SELECT COUNT(*) FROM education")->fetchColumn(),
        'certifications' => $pdo->query("SELECT COUNT(*) FROM education WHERE is_certification = 1")->fetchColumn()
    ];
    
    return $stats;
}

// Get category icon based on category name
function getCategoryIcon($category) {
    $icons = [
        'Programming Languages' => 'code',
        'Languages' => 'code',
        'Frameworks' => 'layer-group',
        'Tools' => 'tools',
        'Databases' => 'database',
        'Cloud' => 'cloud',
        'DevOps' => 'server',
        'Other' => 'star'
    ];
    
    foreach ($icons as $key => $icon) {
        if (stripos($category, $key) !== false) {
            return $icon;
        }
    }
    
    return 'code'; // Default icon
}

// Quick availability check for database connectivity
function db_is_available() {
    return getDBConnection() !== null;
}
?>