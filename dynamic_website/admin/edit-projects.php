<?php
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = "Manage Projects";
require_once '../includes/header.php';

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!validateCSRFToken($csrf_token)) {
        $message = 'Invalid security token.';
        $messageType = 'error';
    } else {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'add':
                $title = sanitizeInput($_POST['title']);
                $description = sanitizeInput($_POST['description']);
                $technologies = sanitizeInput($_POST['technologies']);
                $year = (int)$_POST['year'];
                $features = sanitizeInput($_POST['features']);
                $displayOrder = (int)$_POST['display_order'];
                
                // Handle file upload
                $imagePath = null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    list($valid, $errors) = validateUploadedFile($_FILES['image']);
                    if ($valid) {
                        $uploadDir = '../uploads/';
                        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                        $targetPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                            $imagePath = $fileName;
                        }
                    }
                }
                
                if (addProject($title, $description, $technologies, $year, $features, $imagePath, $displayOrder)) {
                    $message = 'Project added successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to add project.';
                    $messageType = 'error';
                }
                break;
                
            case 'update':
                $id = (int)$_POST['id'];
                $title = sanitizeInput($_POST['title']);
                $description = sanitizeInput($_POST['description']);
                $technologies = sanitizeInput($_POST['technologies']);
                $year = (int)$_POST['year'];
                $features = sanitizeInput($_POST['features']);
                $displayOrder = (int)$_POST['display_order'];
                
                // Handle image update
                $imagePath = $_POST['current_image'] ?? null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    list($valid, $errors) = validateUploadedFile($_FILES['image']);
                    if ($valid) {
                        $uploadDir = '../uploads/';
                        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                        $targetPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                            // Delete old image if exists
                            if ($imagePath && file_exists($uploadDir . $imagePath)) {
                                unlink($uploadDir . $imagePath);
                            }
                            $imagePath = $fileName;
                        }
                    }
                }
                
                if (updateProject($id, $title, $description, $technologies, $year, $features, $imagePath, $displayOrder)) {
                    $message = 'Project updated successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to update project.';
                    $messageType = 'error';
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                if (deleteProject($id)) {
                    $message = 'Project deleted successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to delete project.';
                    $messageType = 'error';
                }
                break;
        }
    }
}

// Get all projects
$projects = getAllProjects();
?>

<div class="admin-container">
    <h1><i class="fas fa-project-diagram"></i> Manage Projects</h1>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <div class="admin-tabs">
        <button class="tab-btn active" onclick="switchTab('view')">
            <i class="fas fa-list"></i> View Projects
        </button>
        <button class="tab-btn" onclick="switchTab('add')">
            <i class="fas fa-plus"></i> Add New Project
        </button>
    </div>
    
    <!-- View Projects Tab -->
    <div id="view-tab" class="tab-content active">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Year</th>
                        <th>Technologies</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($project['title']); ?></td>
                            <td><?php echo htmlspecialchars($project['year']); ?></td>
                            <td>
                                <div class="tech-tags-small">
                                    <?php
                                    $techs = explode(',', $project['technologies']);
                                    foreach (array_slice($techs, 0, 3) as $tech):
                                    ?>
                                        <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($techs) > 3): ?>
                                        <span class="more-tag">+<?php echo count($techs) - 3; ?> more</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo $project['display_order']; ?></td>
                            <td class="actions">
                                <button class="btn-edit" onclick="editProject(<?php echo $project['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-delete" onclick="confirmDelete(<?php echo $project['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add/Edit Project Tab -->
    <div id="add-tab" class="tab-content">
        <form id="projectForm" method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="">
            <input type="hidden" name="current_image" value="">
            
            <div class="form-group">
                <label for="title">Project Title *</label>
                <input type="text" id="title" name="title" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="year">Year *</label>
                    <select id="year" name="year" required>
                        <option value="">Select Year</option>
                        <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                            <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" id="display_order" name="display_order" value="0" min="0">
                </div>
            </div>
            
            <div class="form-group">
                <label for="technologies">Technologies (comma-separated) *</label>
                <input type="text" id="technologies" name="technologies" 
                       placeholder="React, Node.js, MongoDB" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="features">Features (one per line)</label>
                <textarea id="features" name="features" rows="4" 
                          placeholder="Feature 1&#10;Feature 2&#10;Feature 3"></textarea>
            </div>
            
            <div class="form-group">
                <label for="image">Project Image</label>
                <div class="file-upload">
                    <input type="file" id="image" name="image" accept="image/*">
                    <div class="file-info">Max size: 5MB | Allowed: JPG, PNG, GIF, WebP</div>
                </div>
                <div id="image-preview" class="image-preview"></div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Project
                </button>
                <button type="button" class="btn-secondary" onclick="resetForm()">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <h3>Confirm Deletion</h3>
        <p>Are you sure you want to delete this project? This action cannot be undone.</p>
        <form id="deleteForm" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="">
        </form>
        <div class="modal-actions">
            <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
            <button type="button" class="btn-danger" onclick="submitDelete()">Delete</button>
        </div>
    </div>
</div>

<script>
// Tab switching
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    document.getElementById(tabName + '-tab').classList.add('active');
    event.currentTarget.classList.add('active');
}

// Edit project
function editProject(id) {
    fetch(`get-project.php?id=${id}`)
        .then(response => response.json())
        .then(project => {
            document.querySelector('input[name="action"]').value = 'update';
            document.querySelector('input[name="id"]').value = project.id;
            document.querySelector('input[name="title"]').value = project.title;
            document.querySelector('select[name="year"]').value = project.year;
            document.querySelector('input[name="technologies"]').value = project.technologies;
            document.querySelector('textarea[name="description"]').value = project.description;
            document.querySelector('textarea[name="features"]').value = project.features;
            document.querySelector('input[name="display_order"]').value = project.display_order;
            document.querySelector('input[name="current_image"]').value = project.image_path || '';
            
            // Show image preview if exists
            if (project.image_path) {
                document.getElementById('image-preview').innerHTML = `
                    <img src="../uploads/${project.image_path}" alt="${project.title}">
                    <p>Current image: ${project.image_path}</p>
                `;
            }
            
            switchTab('add');
        });
}

// Delete confirmation
let projectToDelete = null;

function confirmDelete(id) {
    projectToDelete = id;
    document.querySelector('#deleteForm input[name="id"]').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

function submitDelete() {
    document.getElementById('deleteForm').submit();
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
    projectToDelete = null;
}

// Reset form
function resetForm() {
    document.getElementById('projectForm').reset();
    document.querySelector('input[name="action"]').value = 'add';
    document.querySelector('input[name="id"]').value = '';
    document.querySelector('input[name="current_image"]').value = '';
    document.getElementById('image-preview').innerHTML = '';
}

// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            preview.appendChild(img);
        }
        
        reader.readAsDataURL(this.files[0]);
    }
});

// Close modal on outside click
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeModal();
    }
}

// Initialize CKEditor
CKEDITOR.replace('description', {
    toolbar: [
        ['Bold', 'Italic', 'Underline', '-', 'NumberedList', 'BulletedList', '-', 'Link', 'Unlink']
    ],
    height: 150
});
</script>

<?php require_once '../includes/footer.php'; ?>