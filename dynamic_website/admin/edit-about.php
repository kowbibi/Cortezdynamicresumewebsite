<?php
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = "Manage About Sections";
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
                $title = sanitizeInput($_POST['title']);
                $content = $_POST['content'] ?? '';
                $icon_class = sanitizeInput($_POST['icon_class'] ?? '');
                $display_order = (int)($_POST['display_order'] ?? 0);
                if (addAboutSection($title, $content, $icon_class, $display_order)) {
                    $message = 'Section added successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to add section.';
                    $messageType = 'error';
                }
                break;
            case 'update':
                $id = (int)$_POST['id'];
                $title = sanitizeInput($_POST['title']);
                $content = $_POST['content'] ?? '';
                $icon_class = sanitizeInput($_POST['icon_class'] ?? '');
                $display_order = (int)($_POST['display_order'] ?? 0);
                if (updateAboutSection($id, $title, $content, $icon_class, $display_order)) {
                    $message = 'Section updated successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to update section.';
                    $messageType = 'error';
                }
                break;
            case 'delete':
                $id = (int)$_POST['id'];
                if (deleteAboutSection($id)) {
                    $message = 'Section deleted successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to delete section.';
                    $messageType = 'error';
                }
                break;
        }
    }
}

$sections = getAllAboutSections();
?>

<div class="admin-container">
    <h1><i class="fas fa-user-edit"></i> Manage About Sections</h1>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="admin-tabs">
        <button class="tab-btn active" onclick="switchTab('view')">
            <i class="fas fa-list"></i> View Sections
        </button>
        <button class="tab-btn" onclick="switchTab('add')">
            <i class="fas fa-plus"></i> Add / Edit Section
        </button>
    </div>

    <div id="view-tab" class="tab-content active">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Icon</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sections as $sec): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sec['title']); ?></td>
                            <td><i class="fas fa-<?php echo htmlspecialchars($sec['icon_class'] ?: 'info-circle'); ?>"></i> <?php echo htmlspecialchars($sec['icon_class']); ?></td>
                            <td><?php echo (int)$sec['display_order']; ?></td>
                            <td class="actions">
                                <button class="btn-edit" onclick="editSection(this)"
                                    data-id="<?php echo $sec['id']; ?>"
                                    data-title="<?php echo htmlspecialchars($sec['title']); ?>"
                                    data-content="<?php echo htmlspecialchars($sec['content']); ?>"
                                    data-icon="<?php echo htmlspecialchars($sec['icon_class']); ?>"
                                    data-order="<?php echo (int)$sec['display_order']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" class="inline-form" onsubmit="return confirm('Delete this section?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $sec['id']; ?>">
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
        <form id="aboutForm" method="POST" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="">

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="icon_class">Icon (FontAwesome name)</label>
                <input type="text" id="icon_class" name="icon_class" placeholder="info-circle">
            </div>

            <div class="form-group">
                <label for="display_order">Display Order</label>
                <input type="number" id="display_order" name="display_order" value="0" min="0">
            </div>

            <div class="form-group">
                <label for="content">Content *</label>
                <textarea id="content" name="content" rows="6" required></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Section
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

function editSection(btn) {
    const id = btn.dataset.id;
    document.querySelector('input[name="action"]').value = 'update';
    document.querySelector('input[name="id"]').value = id;
    document.getElementById('title').value = btn.dataset.title;
    document.getElementById('icon_class').value = btn.dataset.icon;
    document.getElementById('display_order').value = btn.dataset.order;
    // Set rich text content
    const content = btn.dataset.content;
    if (window.CKEDITOR && CKEDITOR.instances['content']) {
        CKEDITOR.instances['content'].setData(content);
    } else {
        document.getElementById('content').value = content;
    }
    switchTab('add');
}

function resetForm() {
    document.getElementById('aboutForm').reset();
    document.querySelector('input[name="action"]').value = 'add';
    document.querySelector('input[name="id"]').value = '';
    if (window.CKEDITOR && CKEDITOR.instances['content']) {
        CKEDITOR.instances['content'].setData('');
    }
}

// Initialize CKEditor
if (window.CKEDITOR) {
    CKEDITOR.replace('content');
}
</script>

<?php require_once '../includes/footer.php'; ?>