// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize admin functionality
    initializeAdminDashboard();
    initializeDoctorManagement();
    initializeAppointmentManagement();
    initializeFormValidation();
});

// Admin Dashboard Initialization
function initializeAdminDashboard() {
    // Load dashboard statistics
    loadDashboardStats();
    
    // Auto-refresh stats every 30 seconds
    setInterval(loadDashboardStats, 30000);
}

function loadDashboardStats() {
    fetch('../api/doctors.php?action=get_all')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatCard('doctors-count', data.doctors.length);
            }
        })
        .catch(error => console.error('Error loading doctor stats:', error));
    
    fetch('../api/appointments.php?action=get_all_appointments')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatCard('appointments-count', data.appointments.length);
            }
        })
        .catch(error => console.error('Error loading appointment stats:', error));
}

function updateStatCard(elementId, value) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = value;
    }
}

// Doctor Management
function initializeDoctorManagement() {
    // Add doctor form
    const addDoctorForm = document.getElementById('add-doctor-form');
    if (addDoctorForm) {
        addDoctorForm.addEventListener('submit', handleAddDoctor);
    }
    
    // Toggle availability buttons
    document.querySelectorAll('.toggle-availability').forEach(button => {
        button.addEventListener('click', handleToggleAvailability);
    });
    
    // Delete doctor buttons
    document.querySelectorAll('.delete-doctor').forEach(button => {
        button.addEventListener('click', handleDeleteDoctor);
    });
}

function handleAddDoctor(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    formData.append('action', 'add');
    
    const submitBtn = form.querySelector('button[type="submit"]');
    showLoading(submitBtn, 'Adding Doctor...');
    
    fetch('../api/doctors.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading(submitBtn, 'Add Doctor');
        
        if (data.success) {
            showAlert(data.message, 'success');
            form.reset();
            setTimeout(() => {
                window.location.href = 'doctors_list.php';
            }, 1500);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading(submitBtn, 'Add Doctor');
        showAlert('Error adding doctor. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleToggleAvailability(e) {
    const doctorId = e.target.dataset.doctorId;
    
    if (!confirmAction('Are you sure you want to toggle this doctor\'s availability?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'toggle_availability');
    formData.append('doctor_id', doctorId);
    
    fetch('../api/doctors.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            location.reload();
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        showAlert('Error updating availability. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleDeleteDoctor(e) {
    const doctorId = e.target.dataset.doctorId;
    
    if (!confirmAction('Are you sure you want to delete this doctor? This action cannot be undone.')) {
        return;
    }
    
    // Note: Delete functionality would need to be added to the API
    showAlert('Delete functionality not implemented yet.', 'warning');
}

// Appointment Management
function initializeAppointmentManagement() {
    // Cancel appointment buttons
    document.querySelectorAll('.cancel-appointment').forEach(button => {
        button.addEventListener('click', handleCancelAppointment);
    });
}

function handleCancelAppointment(e) {
    const appointmentId = e.target.dataset.appointmentId;
    
    if (!confirmAction('Are you sure you want to cancel this appointment?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'cancel');
    formData.append('appointment_id', appointmentId);
    
    fetch('../api/appointments.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            location.reload();
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        showAlert('Error cancelling appointment. Please try again.', 'error');
        console.error('Error:', error);
    });
}

// Form Validation
function initializeFormValidation() {
    const forms = document.querySelectorAll('.admin-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.style.borderColor = '#EF4444';
            showFieldError(field, 'This field is required');
        } else {
            field.style.borderColor = '#D1D5DB';
            removeFieldError(field);
        }
        
        // Email validation
        if (field.type === 'email' && field.value.trim()) {
            if (!validateEmail(field.value)) {
                isValid = false;
                field.style.borderColor = '#EF4444';
                showFieldError(field, 'Please enter a valid email address');
            }
        }
        
        // Password validation
        if (field.type === 'password' && field.value.trim()) {
            if (field.value.length < 8) {
                isValid = false;
                field.style.borderColor = '#EF4444';
                showFieldError(field, 'Password must be at least 8 characters');
            }
        }
    });
    
    return isValid;
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showFieldError(field, message) {
    let errorElement = field.parentElement.querySelector('.field-error');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        errorElement.style.color = '#EF4444';
        errorElement.style.fontSize = '0.875rem';
        errorElement.style.marginTop = '0.25rem';
        field.parentElement.appendChild(errorElement);
    }
    errorElement.textContent = message;
}

function removeFieldError(field) {
    const errorElement = field.parentElement.querySelector('.field-error');
    if (errorElement) {
        errorElement.remove();
    }
}

// Utility Functions
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `admin-alert admin-alert-${type}`;
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#10B981' : type === 'error' ? '#EF4444' : type === 'warning' ? '#F59E0B' : '#3B82F6'};
        color: white;
        border-radius: 0.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
    `;
    alertDiv.textContent = message;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => alertDiv.remove(), 300);
    }, 3000);
}

function confirmAction(message) {
    return confirm(message);
}

function showLoading(element, text) {
    if (element) {
        element.disabled = true;
        element.dataset.originalText = element.textContent;
        element.innerHTML = `<span class="spinner"></span> ${text}`;
    }
}

function hideLoading(element, originalText) {
    if (element) {
        element.disabled = false;
        element.textContent = element.dataset.originalText || originalText;
    }
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
