<?php
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = "Manage Skills";
require_once '../includes/header.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!validateCSRFToken($csrf_token)) {
        $message = 'Invalid security token.';
        $messageType = 'error';
    } else {
        $action = $_POST['action'] ?? '';
        switch ($action) {
            case 'add':
                $category = sanitizeInput($_POST['category'] ?? '');
                $name = sanitizeInput($_POST['name'] ?? '');
                $proficiency = isset($_POST['proficiency']) ? (int)$_POST['proficiency'] : 0;
                $proficiency = max(0, min(100, $proficiency));
                $isFramework = isset($_POST['is_framework']) ? 1 : 0;
                $displayOrder = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;

                if ($category && $name && addSkill($category, $name, $proficiency, $isFramework, $displayOrder)) {
                    $message = 'Skill added successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to add skill.';
                    $messageType = 'error';
                }
                break;

            case 'update':
                $id = (int)($_POST['id'] ?? 0);
                $category = sanitizeInput($_POST['category'] ?? '');
                $name = sanitizeInput($_POST['name'] ?? '');
                $proficiency = isset($_POST['proficiency']) ? (int)$_POST['proficiency'] : 0;
                $proficiency = max(0, min(100, $proficiency));
                $isFramework = isset($_POST['is_framework']) ? 1 : 0;
                $displayOrder = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;

                if ($id && $category && $name && updateSkill($id, $category, $name, $proficiency, $isFramework, $displayOrder)) {
                    $message = 'Skill updated successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to update skill.';
                    $messageType = 'error';
                }
                break;

            case 'delete':
                $id = (int)($_POST['id'] ?? 0);
                if ($id && deleteSkill($id)) {
                    $message = 'Skill deleted successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to delete skill.';
                    $messageType = 'error';
                }
                break;
        }
    }
}

$skills = getAllSkills();
$existingCategories = array_keys(getSkillsByCategory());
?>

<div class="admin-container">
    <h1><i class="fas fa-tools"></i> Manage Skills</h1>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="admin-tabs">
        <button class="tab-btn active" onclick="switchTab('view')">
            <i class="fas fa-list"></i> View Skills
        </button>
        <button class="tab-btn" onclick="switchTab('add')">
            <i class="fas fa-plus"></i> Add / Edit Skill
        </button>
    </div>

    <!-- View Skills Tab -->
    <div id="view-tab" class="tab-content active">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Proficiency</th>
                        <th>Framework?</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($skills as $skill): ?>
                        <tr data-id="<?php echo (int)$skill['id']; ?>"
                            data-category="<?php echo htmlspecialchars($skill['category']); ?>"
                            data-name="<?php echo htmlspecialchars($skill['name']); ?>"
                            data-proficiency="<?php echo (int)$skill['proficiency']; ?>"
                            data-isframework="<?php echo (int)$skill['is_framework']; ?>"
                            data-displayorder="<?php echo (int)$skill['display_order']; ?>">
                            <td><?php echo htmlspecialchars($skill['category']); ?></td>
                            <td><?php echo htmlspecialchars($skill['name']); ?></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar" style="width: <?php echo (int)$skill['proficiency']; ?>%">
                                        <?php echo (int)$skill['proficiency']; ?>%
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $skill['is_framework'] ? 'Yes' : 'No'; ?></td>
                            <td><?php echo (int)$skill['display_order']; ?></td>
                            <td class="actions">
                                <button class="btn-edit" onclick="editSkill(<?php echo (int)$skill['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-delete" onclick="confirmDelete(<?php echo (int)$skill['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Skill Tab -->
    <div id="add-tab" class="tab-content">
        <form id="skillForm" method="POST" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="">

            <div class="form-row">
                <div class="form-group">
                    <label for="category">Category *</label>
                    <input list="category-list" type="text" id="category" name="category" required>
                    <datalist id="category-list">
                        <?php foreach ($existingCategories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="form-group">
                    <label for="name">Skill Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="proficiency">Proficiency (0-100)</label>
                    <input type="number" id="proficiency" name="proficiency" value="0" min="0" max="100">
                </div>
                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" id="is_framework" name="is_framework"> Is Framework
                    </label>
                </div>
                <div class="form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" id="display_order" name="display_order" value="0" min="0">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Skill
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
        <p>Are you sure you want to delete this skill? This action cannot be undone.</p>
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
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(tabName + '-tab').classList.add('active');
    event.currentTarget.classList.add('active');
}

function editSkill(id) {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (!row) return;
    document.querySelector('input[name="action"]').value = 'update';
    document.querySelector('input[name="id"]').value = id;
    document.getElementById('category').value = row.dataset.category || '';
    document.getElementById('name').value = row.dataset.name || '';
    document.getElementById('proficiency').value = row.dataset.proficiency || 0;
    document.getElementById('is_framework').checked = (row.dataset.isframework == '1');
    document.getElementById('display_order').value = row.dataset.displayorder || 0;
    document.getElementById('add-tab').classList.add('active');
    document.getElementById('view-tab').classList.remove('active');
    document.querySelectorAll('.tab-btn')[0].classList.remove('active');
    document.querySelectorAll('.tab-btn')[1].classList.add('active');
}

function confirmDelete(id) {
    document.querySelector('#deleteForm input[name="id"]').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

function submitDelete() {
    document.getElementById('deleteForm').submit();
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

function resetForm() {
    document.getElementById('skillForm').reset();
    document.querySelector('input[name="action"]').value = 'add';
    document.querySelector('input[name="id"]').value = '';
}

window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeModal();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>