// MediQuick JavaScript Functions

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips and other UI enhancements
    initializeUI();
    
    // Form validation
    initializeFormValidation();
    
    // Expiry date warnings
    initializeExpiryWarnings();
});

function initializeUI() {
    // Add loading states to buttons
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = 'Loading...';
                submitBtn.disabled = true;
            }
        });
    });
    
    // Auto-calculate days until expiry
    const expiryDateInputs = document.querySelectorAll('input[type="date"]');
    expiryDateInputs.forEach(input => {
        input.addEventListener('change', function() {
            checkExpiryDate(this);
        });
    });
}

function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    highlightField(field, 'error');
                } else {
                    highlightField(field, 'success');
                }
            });
            
            // Quantity validation
            const quantityFields = this.querySelectorAll('input[type="number"]');
            quantityFields.forEach(field => {
                if (field.value && field.value <= 0) {
                    isValid = false;
                    highlightField(field, 'error');
                    showFieldError(field, 'Quantity must be greater than 0');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields correctly.', 'error');
            }
        });
    });
}

function highlightField(field, status) {
    field.classList.remove('field-error', 'field-success');
    field.classList.add('field-' + status);
}

function showFieldError(field, message) {
    let errorElement = field.parentNode.querySelector('.field-error-message');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'field-error-message';
        field.parentNode.appendChild(errorElement);
    }
    errorElement.textContent = message;
    errorElement.style.display = 'block';
}

function checkExpiryDate(dateInput) {
    const selectedDate = new Date(dateInput.value);
    const today = new Date();
    const timeDiff = selectedDate.getTime() - today.getTime();
    const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
    
    if (daysDiff < 0) {
        showFieldError(dateInput, 'Expiry date cannot be in the past');
        dateInput.classList.add('field-error');
    } else if (daysDiff <= 30) {
        showFieldError(dateInput, 'Warning: This medicine will expire within 30 days');
        dateInput.classList.add('field-warning');
    } else {
        const errorElement = dateInput.parentNode.querySelector('.field-error-message');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
        dateInput.classList.remove('field-error', 'field-warning');
    }
}

function initializeExpiryWarnings() {
    // Add visual indicators for expiring medicines
    const statusElements = document.querySelectorAll('.status');
    
    statusElements.forEach(element => {
        if (element.classList.contains('danger')) {
            element.parentElement.style.backgroundColor = '#ffeaea';
        } else if (element.classList.contains('warning')) {
            element.parentElement.style.backgroundColor = '#fff9e6';
        }
    });
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">×</button>
    `;
    
    // Add styles if not already added
    if (!document.querySelector('#notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                z-index: 1000;
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-width: 300px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                animation: slideIn 0.3s ease;
            }
            .notification-info { background: #3498db; }
            .notification-success { background: #27ae60; }
            .notification-error { background: #e74c3c; }
            .notification-warning { background: #f39c12; }
            .notification button {
                background: none;
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                margin-left: 10px;
            }
            @keyframes slideIn {
                from { transform: translateX(100%); }
                to { transform: translateX(0); }
            }
        `;
        document.head.appendChild(styles);
    }
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Search and filter functionality
function filterMedicines(searchTerm) {
    const medicineCards = document.querySelectorAll('.medicine-card');
    const searchTermLower = searchTerm.toLowerCase();
    
    medicineCards.forEach(card => {
        const medicineName = card.querySelector('h4').textContent.toLowerCase();
        const medicineDescription = card.textContent.toLowerCase();
        
        if (medicineName.includes(searchTermLower) || medicineDescription.includes(searchTermLower)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Add CSS for form validation
const validationStyles = `
    .field-error {
        border-color: #e74c3c !important;
        background-color: #fdf2f2;
    }
    .field-success {
        border-color: #27ae60 !important;
    }
    .field-warning {
        border-color: #f39c12 !important;
        background-color: #fef9e7;
    }
    .field-error-message {
        color: #e74c3c;
        font-size: 0.85rem;
        margin-top: 5px;
        display: none;
    }
`;

const styleSheet = document.createElement('style');
styleSheet.textContent = validationStyles;
document.head.appendChild(styleSheet);