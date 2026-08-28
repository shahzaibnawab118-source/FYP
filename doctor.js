// Doctor Portal JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize doctor functionality
    initializeDoctorDashboard();
    initializeAppointmentManagement();
    initializeMedicalRecords();
    initializeReferralSystem();
    initializeProfileManagement();
});

// Doctor Dashboard Initialization
function initializeDoctorDashboard() {
    // Load dashboard statistics
    loadDashboardStats();
    
    // Initialize availability toggle
    const availabilityToggle = document.getElementById('availability-toggle');
    if (availabilityToggle) {
        availabilityToggle.addEventListener('change', handleAvailabilityToggle);
    }
    
    // Auto-refresh stats every 30 seconds
    setInterval(loadDashboardStats, 30000);
}

function loadDashboardStats() {
    fetch('../api/appointments.php?action=get_doctor_appointments')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const appointments = data.appointments;
                const today = new Date().toISOString().split('T')[0];
                const todayAppointments = appointments.filter(a => a.slot_date === today);
                const completedAppointments = appointments.filter(a => a.is_completed === 1);
                const totalEarnings = appointments
                    .filter(a => a.is_completed === 1 && a.cancelled === 0)
                    .reduce((sum, a) => sum + parseFloat(a.amount), 0);
                
                updateStatCard('appointments-count', appointments.length);
                updateStatCard('today-count', todayAppointments.length);
                updateStatCard('patients-count', [...new Set(appointments.map(a => a.user_id))].length);
                updateStatCard('earnings-count', 'PKR ' + totalEarnings.toFixed(2));
            }
        })
        .catch(error => console.error('Error loading stats:', error));
}

function updateStatCard(elementId, value) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = value;
    }
}

function handleAvailabilityToggle(e) {
    const available = e.target.checked ? 1 : 0;
    
    const formData = new FormData();
    formData.append('action', 'update_availability');
    formData.append('available', available);
    
    fetch('../api/doctors.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
        } else {
            showAlert(data.message, 'error');
            e.target.checked = !e.target.checked;
        }
    })
    .catch(error => {
        showAlert('Error updating availability. Please try again.', 'error');
        e.target.checked = !e.target.checked;
        console.error('Error:', error);
    });
}

// Appointment Management
function initializeAppointmentManagement() {
    // Complete appointment buttons
    document.querySelectorAll('.complete-appointment').forEach(button => {
        button.addEventListener('click', handleCompleteAppointment);
    });
    
    // Cancel appointment buttons
    document.querySelectorAll('.cancel-appointment').forEach(button => {
        button.addEventListener('click', handleCancelAppointment);
    });
    
    // View patient history buttons
    document.querySelectorAll('.view-patient-history').forEach(button => {
        button.addEventListener('click', handleViewPatientHistory);
    });
}

function handleCompleteAppointment(e) {
    const appointmentId = e.target.dataset.appointmentId;
    
    if (!confirmAction('Are you sure you want to mark this appointment as completed?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'complete');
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
        showAlert('Error updating appointment. Please try again.', 'error');
        console.error('Error:', error);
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

function handleViewPatientHistory(e) {
    const userId = e.target.dataset.userId;
    
    // Open modal or redirect to patient history view
    window.location.href = `medical_history.php?user_id=${userId}`;
}

// Medical Records
function initializeMedicalRecords() {
    // Add medical record form
    const medicalRecordForm = document.getElementById('medical-record-form');
    if (medicalRecordForm) {
        medicalRecordForm.addEventListener('submit', handleAddMedicalRecord);
    }
    
    // Upload document buttons
    document.querySelectorAll('.upload-document').forEach(button => {
        button.addEventListener('click', handleUploadDocument);
    });
}

function handleAddMedicalRecord(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    formData.append('action', 'add');
    
    const submitBtn = form.querySelector('button[type="submit"]');
    showLoading(submitBtn, 'Adding Record...');
    
    fetch('../api/medical_records.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading(submitBtn, 'Add Record');
        
        if (data.success) {
            showAlert(data.message, 'success');
            form.reset();
            setTimeout(() => {
                window.location.href = 'appointments.php';
            }, 1500);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading(submitBtn, 'Add Record');
        showAlert('Error adding medical record. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleUploadDocument(e) {
    const medicalHistoryId = e.target.dataset.medicalHistoryId;
    
    // Create file input
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'application/pdf,image/*';
    
    input.onchange = function() {
        if (this.files.length > 0) {
            const formData = new FormData();
            formData.append('action', 'upload_attachment');
            formData.append('medical_history_id', medicalHistoryId);
            formData.append('file', this.files[0]);
            
            showAlert('Uploading document...', 'info');
            
            fetch('../api/medical_records.php', {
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
                showAlert('Error uploading document. Please try again.', 'error');
                console.error('Error:', error);
            });
        }
    };
    
    input.click();
}

// Referral System
function initializeReferralSystem() {
    // Create referral form
    const referralForm = document.getElementById('referral-form');
    if (referralForm) {
        referralForm.addEventListener('submit', handleCreateReferral);
    }
    
    // Accept referral buttons
    document.querySelectorAll('.accept-referral').forEach(button => {
        button.addEventListener('click', handleAcceptReferral);
    });
    
    // Reject referral buttons
    document.querySelectorAll('.reject-referral').forEach(button => {
        button.addEventListener('click', handleRejectReferral);
    });
    
    // Complete referral buttons
    document.querySelectorAll('.complete-referral').forEach(button => {
        button.addEventListener('click', handleCompleteReferral);
    });
}

function handleCreateReferral(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    formData.append('action', 'create');
    
    const submitBtn = form.querySelector('button[type="submit"]');
    showLoading(submitBtn, 'Creating Referral...');
    
    fetch('../api/referrals.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading(submitBtn, 'Create Referral');
        
        if (data.success) {
            showAlert(data.message, 'success');
            form.reset();
            setTimeout(() => {
                window.location.href = 'referrals.php';
            }, 1500);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading(submitBtn, 'Create Referral');
        showAlert('Error creating referral. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleAcceptReferral(e) {
    const referralId = e.target.dataset.referralId;
    
    if (!confirmAction('Are you sure you want to accept this referral?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'accept');
    formData.append('referral_id', referralId);
    
    fetch('../api/referrals.php', {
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
        showAlert('Error accepting referral. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleRejectReferral(e) {
    const referralId = e.target.dataset.referralId;
    
    if (!confirmAction('Are you sure you want to reject this referral?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'reject');
    formData.append('referral_id', referralId);
    
    fetch('../api/referrals.php', {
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
        showAlert('Error rejecting referral. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleCompleteReferral(e) {
    const referralId = e.target.dataset.referralId;
    
    if (!confirmAction('Are you sure you want to mark this referral as completed?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'complete');
    formData.append('referral_id', referralId);
    
    fetch('../api/referrals.php', {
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
        showAlert('Error completing referral. Please try again.', 'error');
        console.error('Error:', error);
    });
}

// Profile Management
function initializeProfileManagement() {
    // Update profile form
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', handleUpdateProfile);
    }
    
    // Profile image upload
    const imageUpload = document.getElementById('profile-image-upload');
    if (imageUpload) {
        imageUpload.addEventListener('change', handleImageUpload);
    }
}

function handleUpdateProfile(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    formData.append('action', 'update_profile');
    
    const submitBtn = form.querySelector('button[type="submit"]');
    showLoading(submitBtn, 'Updating Profile...');
    
    fetch('../api/doctors.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading(submitBtn, 'Update Profile');
        
        if (data.success) {
            showAlert(data.message, 'success');
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading(submitBtn, 'Update Profile');
        showAlert('Error updating profile. Please try again.', 'error');
        console.error('Error:', error);
    });
}

function handleImageUpload(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    // Validate file type
    if (!file.type.match('image.*')) {
        showAlert('Please select an image file.', 'error');
        return;
    }
    
    // Validate file size (5MB max)
    if (file.size > 5242880) {
        showAlert('File size must be less than 5MB.', 'error');
        return;
    }
    
    // Preview image
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('image-preview');
        if (preview) {
            preview.src = e.target.result;
        }
    };
    reader.readAsDataURL(file);
}

// Utility Functions
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    const colors = {
        success: '#10B981',
        error: '#EF4444',
        warning: '#F59E0B',
        info: '#0EA5E9'
    };
    
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${colors[type] || colors.info};
        color: white;
        border-radius: 0.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
        font-weight: 500;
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
