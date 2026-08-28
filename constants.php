<?php
// Constants

// User roles
define('ROLE_USER', 'user');
define('ROLE_DOCTOR', 'doctor');
define('ROLE_ADMIN', 'admin');

// Appointment status
define('STATUS_PENDING', 'pending');
define('STATUS_CONFIRMED', 'confirmed');
define('STATUS_CANCELLED', 'cancelled');
define('STATUS_COMPLETED', 'completed');

// Referral status
define('REFERRAL_PENDING', 'pending');
define('REFERRAL_ACCEPTED', 'accepted');
define('REFERRAL_REJECTED', 'rejected');
define('REFERRAL_COMPLETED', 'completed');

// File upload limits
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'image/gif']);
define('ALLOWED_DOC_TYPES', ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg']);

// Pagination
define('RECORDS_PER_PAGE', 10);

// Session timeout (in seconds)
define('SESSION_TIMEOUT', 3600); // 1 hour
?>
