# Prescripto - Healthcare Management System (PHP/MySQL Version)

A comprehensive healthcare appointment and medical records management system built with HTML, CSS, JavaScript, PHP, and MySQL on XAMPP server.

## Features

### Patient Portal
- User registration and login
- Browse doctors by specialty
- Book appointments with time slots
- View appointment history
- Manage personal profile
- View medical history
- Cancel appointments

### Admin Dashboard
- Admin authentication
- Add new doctors
- Manage doctor availability
- View all appointments
- Cancel appointments
- Dashboard statistics

### Doctor Portal
- Doctor authentication
- View dashboard with statistics
- Manage appointments (complete/cancel)
- Add medical records (diagnosis, symptoms, prescription)
- View patient medical history
- Refer patients to other doctors
- Manage referral requests
- Update profile

## Tech Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP (Procedural)
- **Database**: MySQL
- **Server**: Apache (via XAMPP)
- **File Storage**: Local file system

## Project Structure

```
prescripto_php/
├── config/                  # Configuration files
│   ├── database.php        # Database connection
│   ├── config.php          # Global configuration
│   └── constants.php       # Constants
├── includes/               # Reusable components
│   ├── header.php          # Common header
│   ├── footer.php          # Common footer
│   ├── functions.php       # Helper functions
│   └── auth.php            # Authentication functions
├── assets/                 # Static assets
│   ├── css/
│   │   └── style.css       # Main stylesheet
│   ├── js/
│   │   └── main.js         # Main JavaScript
│   └── images/             # Static images
├── uploads/                # User uploaded files
│   ├── doctors/            # Doctor profile images
│   ├── patients/           # Patient profile images
│   └── documents/          # Medical documents
├── patient/                # Patient-facing pages
│   ├── index.php           # Home page
│   ├── login.php           # Patient login
│   ├── register.php        # Patient registration
│   ├── doctors.php         # Browse doctors
│   ├── appointment.php     # Book appointment
│   ├── my_appointments.php # View appointments
│   ├── my_profile.php      # Patient profile
│   ├── medical_history.php # View medical history
│   ├── about.php           # About page
│   ├── contact.php         # Contact page
│   └── logout.php          # Logout
├── admin/                  # Admin dashboard
│   ├── index.php           # Admin login
│   ├── dashboard.php       # Admin dashboard
│   ├── add_doctor.php      # Add new doctor
│   ├── doctors_list.php    # Manage doctors
│   ├── appointments.php    # View all appointments
│   └── logout.php          # Logout
├── doctor/                 # Doctor portal
│   ├── index.php           # Doctor login
│   ├── dashboard.php       # Doctor dashboard
│   ├── appointments.php    # Manage appointments
│   ├── profile.php         # Doctor profile
│   ├── medical_history.php # Add/view medical records
│   ├── referrals.php       # Manage referrals
│   └── logout.php          # Logout
├── database/               # Database files
│   └── schema.sql          # Database schema
├── PROJECT_PROMPT.md       # Comprehensive project documentation
└── README.md               # This file
```

## Installation Instructions

### Prerequisites

1. **XAMPP Server**: Download and install XAMPP from https://www.apachefriends.org/
2. **Web Browser**: Chrome, Firefox, or any modern browser
3. **Text Editor**: VS Code, Sublime Text, or any code editor

### Step 1: Install XAMPP

1. Download XAMPP from the official website
2. Run the installer and follow the installation wizard
3. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Setup Project Files

1. Copy the entire `prescripto_php` folder to:
   ```
   C:\xampp\htdocs\prescripto_php
   ```

### Step 3: Create MySQL Database

1. Open your web browser and go to: http://localhost/phpmyadmin
2. Click on "New" in the left sidebar
3. Enter database name: `prescripto`
4. Click "Create"
5. Click on the `prescripto` database
6. Click on "Import" tab
7. Choose file: `database/schema.sql` from the project folder
8. Click "Go" to import the database schema

### Step 4: Configure Database Connection

The database connection is already configured in `config/database.php`:

```php
$host = 'localhost';
$dbname = 'prescripto';
$username = 'root';
$password = '';
```

If your MySQL password is different, update the `$password` variable.

### Step 5: Configure Base URL

Update the `BASE_URL` in `config/config.php` if needed:

```php
define('BASE_URL', 'http://localhost/prescripto_php');
```

### Step 6: Create Upload Directories

The upload directories are created automatically by the script, but ensure they exist:

```
uploads/
uploads/doctors/
uploads/patients/
uploads/documents/
```

### Step 7: Set File Permissions (Linux/Mac only)

If you're on Linux or Mac, set proper permissions:

```bash
chmod -R 755 uploads/
```

### Step 8: Access the Application

1. Open your web browser
2. Go to: http://localhost/prescripto_php/patient/index.php

## Default Credentials

### Admin Account
- **Email**: admin@prescripto.com
- **Password**: admin123

### Patient Account
- Register a new account from the patient portal

### Doctor Account
- Doctors must be added by the Admin first
- Admin will provide login credentials

## Usage Guide

### For Patients

1. **Register**: Go to the patient portal and click "Register"
2. **Login**: Use your email and password to login
3. **Browse Doctors**: View available doctors by specialty
4. **Book Appointment**: Select a doctor, date, and time slot
5. **View Appointments**: Check your appointment history
6. **View Medical History**: Access your medical records

### For Admins

1. **Login**: Use admin credentials to access the admin panel
2. **Add Doctor**: Register new doctors with their details
3. **Manage Doctors**: Enable/disable doctor availability
4. **View Appointments**: Monitor all system appointments
5. **Cancel Appointments**: Cancel any appointment if needed

### For Doctors

1. **Login**: Use credentials provided by admin
2. **View Dashboard**: Check statistics and today's appointments
3. **Manage Appointments**: Complete or cancel appointments
4. **Add Medical Records**: Add diagnosis, symptoms, and prescriptions
5. **Refer Patients**: Refer patients to other specialists
6. **Update Profile**: Manage availability and personal information

## Database Schema

The system uses the following tables:

- `users` - Patient information
- `doctors` - Doctor information
- `admins` - Admin accounts
- `appointments` - Appointment bookings
- `medical_history` - Medical records
- `referrals` - Doctor referrals
- `medical_attachments` - Medical document attachments

## Security Features

- Password hashing with bcrypt
- Session-based authentication
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- File upload validation
- Role-based access control

## Troubleshooting

### Database Connection Error

If you see "Connection failed":
1. Ensure MySQL service is running in XAMPP
2. Check database credentials in `config/database.php`
3. Verify database name is correct

### File Upload Issues

If file uploads fail:
1. Ensure upload directories exist
2. Check directory permissions
3. Verify file size limits in php.ini

### Session Issues

If sessions aren't working:
1. Ensure session.save_path is writable
2. Check PHP session configuration
3. Clear browser cookies

### Page Not Found (404)

If you get 404 errors:
1. Verify project is in correct directory (htdocs)
2. Check Apache is running
3. Ensure URL is correct

## Development Notes

### Adding New Features

1. Add database tables to `database/schema.sql`
2. Create PHP functions in `includes/functions.php`
3. Add authentication checks in `includes/auth.php`
4. Create new pages in appropriate directories
5. Update navigation in header files

### Customizing Styles

Edit `assets/css/style.css` to customize the appearance.

### Adding JavaScript

Add custom JavaScript to `assets/js/main.js`.

## Future Enhancements

- Email notifications for appointments
- SMS reminders
- Payment gateway integration (Razorpay)
- Video consultation feature
- Prescription printing
- Lab test integration
- Mobile app version

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review the PROJECT_PROMPT.md for detailed documentation
3. Ensure all prerequisites are met

## License

This project is for educational purposes.

## Credits

Built as a PHP/MySQL recreation of the original Prescripto healthcare management system.
