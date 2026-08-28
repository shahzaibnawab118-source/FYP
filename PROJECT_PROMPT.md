# Prescripto PHP/MySQL Recreation Project

## Project Overview
Recreate the Prescripto healthcare management system from scratch using HTML, CSS, JavaScript, PHP, and MySQL on XAMPP server. This is a complete healthcare appointment and medical records management system with role-based interfaces for patients, doctors, and administrators.

## Tech Stack
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP (vanilla or procedural)
- **Database**: MySQL (via XAMPP/phpMyAdmin)
- **Server**: Apache (via XAMPP)
- **File Storage**: Local file system (or Cloudinary PHP SDK)
- **Payment**: Razorpay PHP SDK (optional)

## Project Structure
```
prescripto_php/
├── config/
│   ├── database.php          # Database connection
│   ├── config.php            # Global configuration
│   └── constants.php         # Constants and settings
├── includes/
│   ├── header.php            # Common header
│   ├── footer.php            # Common footer
│   ├── functions.php         # Helper functions
│   └── auth.php              # Authentication functions
├── assets/
│   ├── css/
│   │   ├── style.css         # Main stylesheet
│   │   ├── admin.css         # Admin styles
│   │   └── doctor.css        # Doctor styles
│   ├── js/
│   │   ├── main.js           # Main JavaScript
│   │   ├── admin.js          # Admin JavaScript
│   │   └── doctor.js         # Doctor JavaScript
│   └── images/               # Static images
├── uploads/                  # User uploaded files
│   ├── doctors/              # Doctor profile images
│   ├── patients/             # Patient profile images
│   └── documents/            # Medical documents
├── api/                      # API endpoints (AJAX handlers)
│   ├── auth.php              # Authentication API
│   ├── appointments.php      # Appointment operations
│   ├── doctors.php           # Doctor operations
│   ├── medical_records.php   # Medical records API
│   └── referrals.php         # Referral system API
├── patient/                  # Patient-facing pages
│   ├── index.php             # Home page
│   ├── login.php             # Patient login
│   ├── register.php          # Patient registration
│   ├── doctors.php           # Browse doctors
│   ├── appointment.php       # Book appointment
│   ├── my_appointments.php   # View appointments
│   ├── my_profile.php        # Patient profile
│   └── medical_history.php   # View medical history
├── admin/                    # Admin dashboard
│   ├── index.php             # Admin login
│   ├── dashboard.php         # Admin dashboard
│   ├── add_doctor.php         # Add new doctor
│   ├── doctors_list.php      # Manage doctors
│   └── appointments.php      # View all appointments
├── doctor/                   # Doctor portal
│   ├── index.php             # Doctor login
│   ├── dashboard.php         # Doctor dashboard
│   ├── appointments.php      # Manage appointments
│   ├── profile.php           # Doctor profile
│   ├── medical_records.php   # Add/view medical records
│   └── referrals.php         # Manage referrals
└── database/
    └── schema.sql             # Database schema
```

## Database Schema

### 1. users table (Patients)
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    image VARCHAR(255) DEFAULT 'default_patient.png',
    address_line1 VARCHAR(255) DEFAULT '',
    address_line2 VARCHAR(255) DEFAULT '',
    gender ENUM('male', 'female', 'other') DEFAULT 'other',
    dob DATE DEFAULT NULL,
    phone VARCHAR(20) DEFAULT '0000000000',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 2. doctors table
```sql
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    speciality VARCHAR(100) NOT NULL,
    degree VARCHAR(100) NOT NULL,
    experience VARCHAR(50) NOT NULL,
    about TEXT NOT NULL,
    fees DECIMAL(10,2) NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255) NOT NULL,
    available TINYINT(1) DEFAULT 1,
    slots_booked TEXT DEFAULT '{}',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 3. admins table
```sql
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. appointments table
```sql
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    slot_date DATE NOT NULL,
    slot_time VARCHAR(20) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    cancelled TINYINT(1) DEFAULT 0,
    payment TINYINT(1) DEFAULT 0,
    payment_id VARCHAR(100) DEFAULT '',
    is_completed TINYINT(1) DEFAULT 0,
    is_referred TINYINT(1) DEFAULT 0,
    referral_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);
```

### 5. medical_history table
```sql
CREATE TABLE medical_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT NOT NULL,
    diagnosis TEXT NOT NULL,
    symptoms TEXT NOT NULL,
    prescription TEXT NOT NULL,
    notes TEXT DEFAULT '',
    follow_up_date DATE DEFAULT NULL,
    is_referred TINYINT(1) DEFAULT 0,
    referred_to INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);
```

### 6. referrals table
```sql
CREATE TABLE referrals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_doctor_id INT NOT NULL,
    to_doctor_id INT NOT NULL,
    user_id INT NOT NULL,
    appointment_id INT NOT NULL,
    medical_history_id INT NOT NULL,
    reason TEXT NOT NULL,
    notes TEXT DEFAULT '',
    status ENUM('pending', 'accepted', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (from_doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (to_doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (medical_history_id) REFERENCES medical_history(id) ON DELETE CASCADE
);
```

### 7. medical_attachments table (Optional)
```sql
CREATE TABLE medical_attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medical_history_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medical_history_id) REFERENCES medical_history(id) ON DELETE CASCADE
);
```

## Core Features

### Patient Features
1. **Registration/Login**: Email/password authentication with session management
2. **Browse Doctors**: Filter by specialty, view doctor profiles
3. **Book Appointments**: Select date/time slots, view fees
4. **View Appointments**: See upcoming and past appointments
5. **Cancel Appointments**: Cancel upcoming appointments
6. **Manage Profile**: Update personal information, upload photo
7. **View Medical History**: Access all medical records and prescriptions

### Doctor Features
1. **Login**: Secure authentication for doctors
2. **Dashboard**: View statistics (earnings, appointments, patients)
3. **Manage Appointments**: View, complete, cancel appointments
4. **Add Medical Records**: Add diagnosis, symptoms, prescriptions
5. **View Patient History**: Access patient's complete medical history
6. **Refer Patients**: Refer patients to other specialists
7. **Manage Referrals**: Accept/reject incoming referrals
8. **Update Profile**: Manage availability, fees, personal info
9. **Change Availability**: Toggle availability for appointments

### Admin Features
1. **Login**: Secure admin authentication
2. **Dashboard**: View overall statistics
3. **Add Doctors**: Register new doctors with all details
4. **Manage Doctors**: View all doctors, update availability
5. **View Appointments**: See all system appointments
6. **Cancel Appointments**: Admin can cancel any appointment

## Implementation Steps

### Phase 1: Setup & Database
1. Install XAMPP and start Apache/MySQL services
2. Create database `prescripto` in phpMyAdmin
3. Execute schema.sql to create all tables
4. Create database connection file (config/database.php)
5. Create configuration files (config/config.php, config/constants.php)

### Phase 2: Authentication System
1. Create helper functions (includes/functions.php)
2. Create authentication functions (includes/auth.php)
3. Build registration pages for users
4. Build login pages for all roles
5. Implement session management
6. Add password hashing (bcrypt)
7. Create logout functionality

### Phase 3: Patient Frontend
1. Create patient home page (patient/index.php)
2. Build doctor listing page (patient/doctors.php)
3. Create appointment booking page (patient/appointment.php)
4. Build my appointments page (patient/my_appointments.php)
5. Create profile management (patient/my_profile.php)
6. Build medical history viewer (patient/medical_history.php)
7. Add CSS styling (assets/css/style.css)
8. Add JavaScript functionality (assets/js/main.js)

### Phase 4: Admin Dashboard
1. Create admin login (admin/index.php)
2. Build admin dashboard (admin/dashboard.php)
3. Create add doctor form (admin/add_doctor.php)
4. Build doctors list (admin/doctors_list.php)
5. Create appointments view (admin/appointments.php)
6. Add admin-specific styling (assets/css/admin.css)
7. Add admin JavaScript (assets/js/admin.js)

### Phase 5: Doctor Portal
1. Create doctor login (doctor/index.php)
2. Build doctor dashboard (doctor/dashboard.php)
3. Create appointments management (doctor/appointments.php)
4. Build profile management (doctor/profile.php)
5. Create medical records system (doctor/medical_records.php)
6. Build referral system (doctor/referrals.php)
7. Add doctor-specific styling (assets/css/doctor.css)
8. Add doctor JavaScript (assets/js/doctor.js)

### Phase 6: API & AJAX
1. Create authentication API (api/auth.php)
2. Build appointment API (api/appointments.php)
3. Create doctor API (api/doctors.php)
4. Build medical records API (api/medical_records.php)
5. Create referral API (api/referrals.php)
6. Implement AJAX calls for dynamic content

### Phase 7: Advanced Features
1. Add file upload functionality
2. Implement image validation and resizing
3. Add payment integration (Razorpay)
4. Implement email notifications
5. Add data validation and sanitization
6. Implement error handling
7. Add security measures (CSRF, XSS protection)

## Key Technical Considerations

### Security
- Use prepared statements for all SQL queries
- Implement password hashing with bcrypt
- Use session-based authentication
- Sanitize all user inputs
- Implement CSRF protection
- Validate file uploads
- Use HTTPS in production

### Database
- Use proper indexing for frequently queried columns
- Implement foreign key constraints
- Use transactions for critical operations
- Regular database backups

### User Experience
- Responsive design for mobile devices
- Clear error messages
- Loading indicators for AJAX requests
- Form validation before submission
- Success notifications

### File Organization
- Separate concerns (MVC pattern where possible)
- Reusable components (header, footer)
- Consistent naming conventions
- Comment complex logic

## Default Data

### Default Admin
- Email: admin@prescripto.com
- Password: admin123 (hash this with bcrypt)

### Specialties
- General Physician
- Cardiologist
- Dermatologist
- Pediatrician
- Neurologist
- Gastroenterologist
- Orthopedic
- Gynecologist

## Testing Checklist
- [ ] User registration and login
- [ ] Doctor registration by admin
- [ ] Doctor login
- [ ] Admin login
- [ ] Appointment booking
- [ ] Appointment cancellation
- [ ] Medical record creation
- [ ] Medical history viewing
- [ ] Doctor referral system
- [ ] Profile updates
- [ ] File uploads
- [ ] Payment integration
- [ ] Mobile responsiveness
- [ ] Cross-browser compatibility

## Deployment Notes
- Change database credentials in production
- Set proper file permissions for uploads directory
- Configure PHP error reporting (off in production)
- Enable HTTPS
- Regular security updates
- Monitor server logs
