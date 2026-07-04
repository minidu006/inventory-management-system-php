/**
 * ============================================
 * Inventory Management System — Main JavaScript
 * ============================================
 * Handles: Sidebar toggle, form validation,
 * delete confirmation, image preview, toast
 * notifications, live search, alert dismiss.
 * ============================================
 */

// ============================================
// SIDEBAR TOGGLE (Mobile Responsive)
// ============================================
/**
 * Toggles the sidebar visibility on mobile devices.
 * Also manages the overlay backdrop.
 */
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    if (sidebar) {
        sidebar.classList.toggle('active');
    }
    if (overlay) {
        overlay.classList.toggle('active');
    }
}

// Close sidebar when clicking the overlay
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.querySelector('.sidebar-overlay');
    if (overlay) {
        overlay.addEventListener('click', function () {
            toggleSidebar();
        });
    }
});

// ============================================
// TOAST NOTIFICATION SYSTEM
// ============================================
/**
 * Displays a toast notification message.
 * @param {string} message - The message to display.
 * @param {string} type    - Type: 'success', 'danger', 'warning', 'info'.
 * @param {number} duration - Auto-dismiss time in ms (default: 4000).
 */
function showToast(message, type = 'success', duration = 4000) {
    // Create container if it doesn't exist
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;

    // Icon based on type
    const icons = {
        success: '✓',
        danger: '✕',
        warning: '⚠',
        info: 'ℹ'
    };

    toast.innerHTML =
        '<span style="font-size:1.2rem;font-weight:bold;">' + (icons[type] || 'ℹ') + '</span>' +
        '<span>' + message + '</span>';

    container.appendChild(toast);

    // Auto-dismiss after duration
    setTimeout(function () {
        toast.style.animation = 'toastSlideOut 0.4s ease forwards';
        setTimeout(function () {
            toast.remove();
            // Remove container if empty
            if (container.children.length === 0) {
                container.remove();
            }
        }, 400);
    }, duration);
}

// ============================================
// ALERT AUTO-DISMISS
// ============================================
/**
 * Auto-dismisses alert messages after a delay.
 * Also handles manual close button clicks.
 */
document.addEventListener('DOMContentLoaded', function () {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.animation = 'alertSlideIn 0.3s ease reverse forwards';
            setTimeout(function () {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // Manual close button for alerts
    const closeButtons = document.querySelectorAll('.alert-close');
    closeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const alert = btn.closest('.alert');
            if (alert) {
                alert.style.animation = 'alertSlideIn 0.3s ease reverse forwards';
                setTimeout(function () {
                    alert.remove();
                }, 300);
            }
        });
    });
});

// ============================================
// DELETE CONFIRMATION MODAL
// ============================================
/**
 * Shows a confirmation modal before deleting an item.
 * @param {string} url     - The delete URL to navigate to on confirmation.
 * @param {string} itemName - Name of the item being deleted (for display).
 */
function confirmDelete(url, itemName) {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.className = 'overlay show';
    overlay.id = 'deleteModal';

    // Create modal content
    overlay.innerHTML =
        '<div class="modal">' +
            '<div class="modal-icon">⚠️</div>' +
            '<h3>Confirm Deletion</h3>' +
            '<p>Are you sure you want to delete <strong>' + escapeHtml(itemName) + '</strong>? This action cannot be undone.</p>' +
            '<div class="modal-actions">' +
                '<button class="btn btn-outline" onclick="closeModal()">Cancel</button>' +
                '<a href="' + url + '" class="btn btn-danger">Delete</a>' +
            '</div>' +
        '</div>';

    document.body.appendChild(overlay);

    // Close on backdrop click
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) {
            closeModal();
        }
    });
}

/**
 * Closes the delete confirmation modal.
 */
function closeModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.remove();
    }
}

// ============================================
// FORM VALIDATION
// ============================================
/**
 * Validates a form before submission.
 * Checks required fields, email format, and numeric values.
 * @param {HTMLFormElement} form - The form element to validate.
 * @returns {boolean} - True if valid, false otherwise.
 */
function validateForm(form) {
    let isValid = true;

    // Clear previous error styles
    const controls = form.querySelectorAll('.form-control');
    controls.forEach(function (control) {
        control.classList.remove('is-invalid');
        // Remove existing error messages
        const existingError = control.parentNode.querySelector('.form-error');
        if (existingError) {
            existingError.remove();
        }
    });

    // Check required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(function (field) {
        if (!field.value.trim()) {
            showFieldError(field, 'This field is required.');
            isValid = false;
        }
    });

    // Check email fields
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(function (field) {
        if (field.value.trim() && !isValidEmail(field.value)) {
            showFieldError(field, 'Please enter a valid email address.');
            isValid = false;
        }
    });

    // Check numeric fields (price, quantity)
    const numberFields = form.querySelectorAll('input[type="number"]');
    numberFields.forEach(function (field) {
        if (field.value.trim()) {
            const val = parseFloat(field.value);
            const min = field.getAttribute('min');
            if (min !== null && val < parseFloat(min)) {
                showFieldError(field, 'Value must be at least ' + min + '.');
                isValid = false;
            }
        }
    });

    // Check password confirmation if exists
    const password = form.querySelector('#new_password');
    const confirmPassword = form.querySelector('#confirm_password');
    if (password && confirmPassword) {
        if (password.value !== confirmPassword.value) {
            showFieldError(confirmPassword, 'Passwords do not match.');
            isValid = false;
        }
        if (password.value.length > 0 && password.value.length < 6) {
            showFieldError(password, 'Password must be at least 6 characters.');
            isValid = false;
        }
    }

    if (!isValid) {
        // Scroll to first error
        const firstError = form.querySelector('.is-invalid');
        if (firstError) {
            firstError.focus();
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    return isValid;
}

/**
 * Shows an error message below a form field.
 * @param {HTMLElement} field   - The input element.
 * @param {string}      message - The error message.
 */
function showFieldError(field, message) {
    field.classList.add('is-invalid');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'form-error';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

/**
 * Validates email format using regex.
 * @param {string} email - The email string to validate.
 * @returns {boolean}
 */
function isValidEmail(email) {
    var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// ============================================
// IMAGE PREVIEW
// ============================================
/**
 * Previews a selected image file before upload.
 * @param {HTMLInputElement} input - The file input element.
 * @param {string} previewId      - The ID of the preview container.
 */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;

    if (input.files && input.files[0]) {
        const file = input.files[0];

        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            showToast('Please select a valid image file (JPG, PNG, GIF, WEBP).', 'danger');
            input.value = '';
            return;
        }

        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            showToast('Image size must be less than 2MB.', 'danger');
            input.value = '';
            return;
        }

        // Read and display the image
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '<span class="placeholder-text">No image selected</span>';
    }
}

// ============================================
// LIVE SEARCH / TABLE FILTER
// ============================================
/**
 * Filters table rows based on search input.
 * @param {string} inputId  - The ID of the search input.
 * @param {string} tableId  - The ID of the table to filter.
 */
function liveSearch(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    input.addEventListener('input', function () {
        const filter = input.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            if (text.indexOf(filter) > -1) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        // Show "no results" message if all rows are hidden
        const visibleRows = table.querySelectorAll('tbody tr:not([style*="display: none"])');
        let noResults = table.querySelector('.no-results-row');

        if (visibleRows.length === 0) {
            if (!noResults) {
                const colCount = table.querySelectorAll('thead th').length;
                noResults = document.createElement('tr');
                noResults.className = 'no-results-row';
                noResults.innerHTML = '<td colspan="' + colCount + '" class="text-center text-muted" style="padding:2rem;">No results found.</td>';
                table.querySelector('tbody').appendChild(noResults);
            }
        } else {
            if (noResults) {
                noResults.remove();
            }
        }
    });
}

// ============================================
// UTILITY: Escape HTML
// ============================================
/**
 * Escapes HTML special characters to prevent XSS.
 * @param {string} str - The string to escape.
 * @returns {string}
 */
function escapeHtml(str) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

// ============================================
// INITIALIZATION
// ============================================
/**
 * Initializes all JavaScript functionality
 * when the DOM is fully loaded.
 */
document.addEventListener('DOMContentLoaded', function () {
    // Initialize live search if elements exist
    if (document.getElementById('searchInput') && document.getElementById('dataTable')) {
        liveSearch('searchInput', 'dataTable');
    }

    // Add form validation to all forms with data-validate attribute
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!validateForm(form)) {
                e.preventDefault();
            }
        });
    });

    // Active nav link highlighting based on current URL
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    navLinks.forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && currentPath.indexOf(href.replace('../', '').replace('./', '')) > -1) {
            // Remove active from all
            navLinks.forEach(function (l) { l.classList.remove('active'); });
            link.classList.add('active');
        }
    });
});
