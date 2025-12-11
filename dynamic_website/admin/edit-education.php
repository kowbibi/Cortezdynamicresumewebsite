<?php
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = "Manage Education";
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
                $institution = sanitizeInput($_POST['institution']);
                $degree = sanitizeInput($_POST['degree'] ?? '');
                $field = sanitizeInput($_POST['field'] ?? '');
                $start_year = (int)($_POST['start_year'] ?? 0);
                $end_year = (int)($_POST['end_year'] ?? 0);
                $description = $_POST['description'] ?? '';
                $is_certification = isset($_POST['is_certification']);
                $cert_valid_until = $_POST['cert_valid_until'] ?? null;
                $display_order = (int)($_POST['display_order'] ?? 0);
                if (addEducation($institution, $degree, $field, $start_year, $end_year, $description, $is_certification, $cert_valid_until, $display_order)) {
                    $message = 'Education item added successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to add education item.';
                    $messageType = 'error';
                }
                break;
            case 'update':
                $id = (int)$_POST['id'];
                $institution = sanitizeInput($_POST['institution']);
                $degree = sanitizeInput($_POST['degree'] ?? '');
                $field = sanitizeInput($_POST['field'] ?? '');
                $start_year = (int)($_POST['start_year'] ?? 0);
                $end_year = (int)($_POST['end_year'] ?? 0);
                $description = $_POST['description'] ?? '';
                $is_certification = isset($_POST['is_certification']);
                $cert_valid_until = $_POST['cert_valid_until'] ?? null;
                $display_order = (int)($_POST['display_order'] ?? 0);
                if (updateEducation($id, $institution, $degree, $field, $start_year, $end_year, $description, $is_certification, $cert_valid_until, $display_order)) {
                    $message = 'Education item updated successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to update education item.';
                    $messageType = 'error';
                }
                break;
            case 'delete':
                $id = (int)$_POST['id'];
                if (deleteEducation($id)) {
                    $message = 'Education item deleted successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to delete education item.';
                    $messageType = 'error';
                }
                break;
        }
    }
}

$items = getAllEducation();
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
if ($filter === 'cert') {
    $items = array_filter($items, function($it) { return (int)$it['is_certification'] === 1; });
}
?>

<div class="admin-container">
    <h1><i class="fas fa-graduation-cap"></i> Manage Education</h1>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="admin-tabs">
        <button class="tab-btn active" onclick="switchTab('view')">
            <i class="fas fa-list"></i> View Items
        </button>
        <button class="tab-btn" onclick="switchTab('add')">
            <i class="fas fa-plus"></i> Add / Edit Item
        </button>
    </div>

    <div id="view-tab" class="tab-content active">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Institution</th>
                        <th>Degree</th>
                        <th>Years</th>
                        <th>Order</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($it['institution']); ?></td>
                            <td><?php echo htmlspecialchars($it['degree']); ?></td>
                            <td><?php echo htmlspecialchars($it['start_year'] . ' - ' . $it['end_year']); ?></td>
                            <td><?php echo (int)$it['display_order']; ?></td>
                            <td>
                                <?php if ((int)$it['is_certification'] === 1): ?>
                                    <span class="badge" style="background:#f59e0b;">Certification</span>
                                    <?php if (!empty($it['cert_valid_until'])): ?>
                                        <small>Valid until: <?php echo htmlspecialchars($it['cert_valid_until']); ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge" style="background:#8b5cf6;">Education</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <button class="btn-edit" onclick="editItem(this)"
                                    data-id="<?php echo $it['id']; ?>"
                                    data-institution="<?php echo htmlspecialchars($it['institution']); ?>"
                                    data-degree="<?php echo htmlspecialchars($it['degree']); ?>"
                                    data-field="<?php echo htmlspecialchars($it['field']); ?>"
                                    data-start_year="<?php echo (int)$it['start_year']; ?>"
                                    data-end_year="<?php echo (int)$it['end_year']; ?>"
                                    data-description="<?php echo htmlspecialchars($it['description']); ?>"
                                    data-is_certification="<?php echo (int)$it['is_certification']; ?>"
                                    data-cert_valid_until="<?php echo htmlspecialchars($it['cert_valid_until']); ?>"
                                    data-display_order="<?php echo (int)$it['display_order']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" class="inline-form" onsubmit="return confirm('Delete this item?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $it['id']; ?>">
                                    <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="add-tab" class="tab-content">
        <form id="educationForm" method="POST" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="">

            <div class="form-group">
                <label for="institution">Institution *</label>
                <input type="text" id="institution" name="institution" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="degree">Degree</label>
                    <input type="text" id="degree" name="degree">
                </div>
                <div class="form-group">
                    <label for="field">Field</label>
                    <input type="text" id="field" name="field">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_year">Start Year</label>
                    <select id="start_year" name="start_year">
                        <option value="">Select Year</option>
                        <?php for ($y = date('Y'); $y >= 1990; $y--): ?>
                            <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="end_year">End Year</label>
                    <select id="end_year" name="end_year">
                        <option value="">Select Year</option>
                        <?php for ($y = date('Y'); $y >= 1990; $y--): ?>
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
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5"></textarea>
            </div>

            <div class="form-group">
                <label><input type="checkbox" id="is_certification" name="is_certification"> Is Certification</label>
            </div>

            <div class="form-group" id="cert_valid_group" style="display:none;">
                <label for="cert_valid_until">Certification valid until</label>
                <input type="date" id="cert_valid_until" name="cert_valid_until">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Item
                </button>
                <button type="button" class="btn-secondary" onclick="resetForm()">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(tabName + '-tab').classList.add('active');
    if (event && event.currentTarget) event.currentTarget.classList.add('active');
}

document.getElementById('is_certification').addEventListener('change', function() {
    document.getElementById('cert_valid_group').style.display = this.checked ? 'block' : 'none';
});

function editItem(btn) {
    document.querySelector('input[name="action"]').value = 'update';
    document.querySelector('input[name="id"]').value = btn.dataset.id;
    document.getElementById('institution').value = btn.dataset.institution;
    document.getElementById('degree').value = btn.dataset.degree;
    document.getElementById('field').value = btn.dataset.field;
    document.getElementById('start_year').value = btn.dataset.start_year;
    document.getElementById('end_year').value = btn.dataset.end_year;
    document.getElementById('display_order').value = btn.dataset.display_order;

    const description = btn.dataset.description;
    if (window.CKEDITOR && CKEDITOR.instances['description']) {
        CKEDITOR.instances['description'].setData(description);
    } else {
        document.getElementById('description').value = description;
    }

    const isCert = btn.dataset.is_certification === '1';
    document.getElementById('is_certification').checked = isCert;
    document.getElementById('cert_valid_group').style.display = isCert ? 'block' : 'none';
    document.getElementById('cert_valid_until').value = btn.dataset.cert_valid_until;

    switchTab('add');
}

function resetForm() {
    document.getElementById('educationForm').reset();
    document.querySelector('input[name="action"]').value = 'add';
    document.querySelector('input[name="id"]').value = '';
    document.getElementById('cert_valid_group').style.display = 'none';
    if (window.CKEDITOR && CKEDITOR.instances['description']) {
        CKEDITOR.instances['description'].setData('');
    }
}

// Initialize CKEditor
if (window.CKEDITOR) {
    CKEDITOR.replace('description');
}
</script>

<?php require_once '../includes/footer.php'; ?>