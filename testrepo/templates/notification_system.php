<!-- Notification System -->
<div id="notificationContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 400px;"></div>

<!-- Toast Notification Template -->
<template id="toastTemplate">
    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</template>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="confirmationMessage">
                <!-- Message will be inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmAction">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<script>
// Notification System
class NotificationSystem {
    static show(message, type = 'info', duration = 5000) {
        const container = document.getElementById('notificationContainer');
        const template = document.getElementById('toastTemplate');
        const toastElement = template.content.cloneNode(true);
        
        // Set toast content and styling
        const toast = toastElement.querySelector('.toast');
        const toastBody = toastElement.querySelector('.toast-body');
        
        toastBody.textContent = message;
        
        // Set toast type styling
        switch(type) {
            case 'success':
                toast.classList.add('bg-success', 'text-white');
                break;
            case 'error':
                toast.classList.add('bg-danger', 'text-white');
                break;
            case 'warning':
                toast.classList.add('bg-warning', 'text-dark');
                break;
            case 'info':
            default:
                toast.classList.add('bg-info', 'text-white');
                break;
        }
        
        // Add to container
        container.appendChild(toastElement);
        
        // Initialize and show toast
        const toastInstance = new bootstrap.Toast(toast);
        toastInstance.show();
        
        // Auto-remove after duration
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, duration);
        
        return toastInstance;
    }
    
    static success(message, duration = 5000) {
        return this.show(message, 'success', duration);
    }
    
    static error(message, duration = 5000) {
        return this.show(message, 'error', duration);
    }
    
    static warning(message, duration = 5000) {
        return this.show(message, 'warning', duration);
    }
    
    static info(message, duration = 5000) {
        return this.show(message, 'info', duration);
    }
}

// Confirmation System
class ConfirmationSystem {
    static show(message, onConfirm) {
        const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
        const messageElement = document.getElementById('confirmationMessage');
        const confirmButton = document.getElementById('confirmAction');
        
        messageElement.textContent = message;
        
        // Remove previous event listeners
        const newConfirmButton = confirmButton.cloneNode(true);
        confirmButton.parentNode.replaceChild(newConfirmButton, confirmButton);
        
        // Add new event listener
        newConfirmButton.addEventListener('click', () => {
            modal.hide();
            if (onConfirm) onConfirm();
        });
        
        modal.show();
    }
}

// Replace all alerts with notifications
window.alert = function(message) {
    NotificationSystem.info(message);
};

// Global functions for easy access
function showNotification(message, type = 'info') {
    NotificationSystem.show(message, type);
}

function showSuccess(message) {
    NotificationSystem.success(message);
}

function showError(message) {
    NotificationSystem.error(message);
}

function showWarning(message) {
    NotificationSystem.warning(message);
}

function showConfirmation(message, onConfirm) {
    ConfirmationSystem.show(message, onConfirm);
}
</script>
