// Admin-specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    initTooltips();
    
    // Initialize sortable tables
    initSortableTables();
    
    // Initialize image upload previews
    initImageUploads();
    
    // Session timeout warning
    initSessionTimeout();
    
    // Form validation
    initFormValidation();
});

function initTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.dataset.tooltip;
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
            tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
            
            this.tooltip = tooltip;
        });
        
        element.addEventListener('mouseleave', function() {
            if (this.tooltip) {
                this.tooltip.remove();
                this.tooltip = null;
            }
        });
    });
}

function initSortableTables() {
    const sortableHeaders = document.querySelectorAll('th.sortable');
    sortableHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            const table = this.closest('table');
            const columnIndex = Array.from(this.parentNode.children).indexOf(this);
            const sortOrder = this.classList.contains('asc') ? 'desc' : 'asc';
            
            // Clear previous sort classes
            sortableHeaders.forEach(h => h.classList.remove('asc', 'desc'));
            
            // Set current sort class
            this.classList.add(sortOrder);
            
            // Sort table
            sortTable(table, columnIndex, sortOrder);
        });
    });
}

function sortTable(table, columnIndex, order) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.children[columnIndex].textContent.trim();
        const bValue = b.children[columnIndex].textContent.trim();
        
        // Try to convert to numbers if possible
        const aNum = parseFloat(aValue);
        const bNum = parseFloat(bValue);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return order === 'asc' ? aNum - bNum : bNum - aNum;
        }
        
        // Otherwise sort as strings
        return order === 'asc' 
            ? aValue.localeCompare(bValue)
            : bValue.localeCompare(aValue);
    });
    
    // Reorder rows
    rows.forEach(row => tbody.appendChild(row));
}

function initImageUploads() {
    const fileInputs = document.querySelectorAll('input[type="file"][accept^="image"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const previewId = this.dataset.preview;
            if (previewId) {
                const preview = document.getElementById(previewId);
                if (preview) {
                    preview.innerHTML = '';
                    
                    Array.from(this.files).forEach(file => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.maxWidth = '200px';
                                img.style.maxHeight = '200px';
                                img.style.margin = '5px';
                                img.style.borderRadius = '4px';
                                preview.appendChild(img);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }
            }
        });
    });
}

function initSessionTimeout() {
    const timeout = 30 * 60 * 1000; // 30 minutes
    let timeoutWarning;
    
    function resetTimeout() {
        clearTimeout(timeoutWarning);
        timeoutWarning = setTimeout(showTimeoutWarning, timeout - 60000); // Warn 1 minute before
    }
    
    function showTimeoutWarning() {
        if (confirm('Your session will expire in 1 minute. Do you want to stay logged in?')) {
            // Extend session by making an AJAX request
            var basePath = (typeof BASE_PATH !== 'undefined') ? BASE_PATH : '';
            fetch(basePath + '/keep-alive.php')
                .then(response => {
                    if (response.ok) {
                        resetTimeout();
                    }
                });
        }
    }
    
    // Reset timeout on user activity
    ['click', 'mousemove', 'keypress'].forEach(event => {
        document.addEventListener(event, resetTimeout);
    });
    
    resetTimeout();
}

function initFormValidation() {
    const forms = document.querySelectorAll('form:not(.no-validate)');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                
                // Show validation messages
                const invalidFields = this.querySelectorAll(':invalid');
                invalidFields.forEach(field => {
                    field.classList.add('is-invalid');
                    
                    // Create error message if not exists
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('invalid-feedback')) {
                        const error = document.createElement('div');
                        error.className = 'invalid-feedback';
                        error.textContent = field.validationMessage;
                        field.parentNode.insertBefore(error, field.nextSibling);
                    }
                });
            }
        });
        
        // Remove invalid class when field is corrected
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                    const error = this.nextElementSibling;
                    if (error && error.classList.contains('invalid-feedback')) {
                        error.remove();
                    }
                }
            });
        });
    });
}

// AJAX helper functions
function ajaxRequest(url, method = 'GET', data = null) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        if (data && method !== 'GET') {
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        }
        
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    resolve(response);
                } catch (e) {
                    resolve(xhr.responseText);
                }
            } else {
                reject(new Error(xhr.statusText));
            }
        };
        
        xhr.onerror = function() {
            reject(new Error('Network error'));
        };
        
        xhr.send(data);
    });
}

// Toast notifications
function showToast(message, type = 'success') {
    Toastify({
        text: message,
        duration: 3000,
        gravity: "top",
        position: "right",
        backgroundColor: type === 'success' ? '#10b981' : 
                        type === 'error' ? '#ef4444' : 
                        type === 'warning' ? '#f59e0b' : '#3b82f6',
        stopOnFocus: true
    }).showToast();
}

// Confirm dialog
function confirmAction(message) {
    return new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.className = 'confirm-modal';
        modal.innerHTML = `
            <div class="confirm-content">
                <p>${message}</p>
                <div class="confirm-actions">
                    <button class="btn-secondary" id="confirm-cancel">Cancel</button>
                    <button class="btn-primary" id="confirm-ok">OK</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        document.getElementById('confirm-cancel').addEventListener('click', () => {
            modal.remove();
            resolve(false);
        });
        
        document.getElementById('confirm-ok').addEventListener('click', () => {
            modal.remove();
            resolve(true);
        });
    });
}

// Rich text editor helper
function getEditorContent(editorId) {
    return CKEDITOR.instances[editorId] ? CKEDITOR.instances[editorId].getData() : '';
}

function setEditorContent(editorId, content) {
    if (CKEDITOR.instances[editorId]) {
        CKEDITOR.instances[editorId].setData(content);
    }
}

// Drag and drop for reordering
function makeSortable(containerSelector, onUpdate) {
    const container = document.querySelector(containerSelector);
    if (!container) return;
    
    let dragItem = null;
    
    container.querySelectorAll('.sortable-item').forEach(item => {
        item.draggable = true;
        
        item.addEventListener('dragstart', function() {
            dragItem = this;
            setTimeout(() => this.style.display = 'none', 0);
        });
        
        item.addEventListener('dragend', function() {
            setTimeout(() => {
                dragItem.style.display = '';
                dragItem = null;
            }, 0);
        });
        
        item.addEventListener('dragover', function(e) {
            e.preventDefault();
        });
        
        item.addEventListener('dragenter', function(e) {
            e.preventDefault();
            if (this !== dragItem) {
                this.classList.add('drag-over');
            }
        });
        
        item.addEventListener('dragleave', function() {
            this.classList.remove('drag-over');
        });
        
        item.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            
            if (this !== dragItem && dragItem) {
                const allItems = Array.from(container.querySelectorAll('.sortable-item'));
                const thisIndex = allItems.indexOf(this);
                const dragIndex = allItems.indexOf(dragItem);
                
                if (dragIndex < thisIndex) {
                    this.parentNode.insertBefore(dragItem, this.nextSibling);
                } else {
                    this.parentNode.insertBefore(dragItem, this);
                }
                
                if (typeof onUpdate === 'function') {
                    onUpdate();
                }
            }
        });
    });
}