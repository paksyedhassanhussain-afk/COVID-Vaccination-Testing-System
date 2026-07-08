# COVID-19 Vaccination & Testing System
## Complete Web Application - HTML, CSS, PHP

### INSTALLATION INSTRUCTIONS:

#### Step 1: Database Setup
1. Open XAMPP Control Panel
2. Start MySQL and Apache services
3. Navigate to: `http://localhost/vaccination/setup.php`
4. Click "Create Database Tables" button
5. Fill in admin credentials and create admin account
6. Database and all tables will be created automatically

#### Step 2: Login to the System
- **Admin Login**: http://localhost/vaccination/login.php?role=admin
- **Hospital Login**: http://localhost/vaccination/login.php?role=hospital
- **Patient Login**: http://localhost/vaccination/login.php?role=patient

---

## MODULES OVERVIEW:

### ADMIN MODULE
**Features:**
- View all patient details and profiles
- COVID-19 test reports (date/week/month wise)
- Manage vaccine inventory (add/remove vaccines)
- Approve/Reject hospital registrations
- View all hospitals list
- Generate reports and export booking details
- View vaccination records

**Access URL:** http://localhost/vaccination/admin/dashboard.php

### HOSPITAL MODULE
**Features:**
- Register hospital account (requires admin approval)
- View patient details who requested services
- Approve/Reject patient COVID-19 test requests
- Update COVID-19 test results
- Update patient vaccination status
- View all appointments
- Track vaccination records

**Access URL:** http://localhost/vaccination/hospital/dashboard.php

### PATIENT MODULE
**Features:**
- Register patient account with health details
- Search available hospitals for testing/vaccination
- Request COVID-19 test or vaccination from hospitals
- Track request status (pending/approved/rejected)
- Book appointments at approved hospitals
- View personal test results
- View vaccination status and next dose dates
- Update personal profile information

**Access URL:** http://localhost/vaccination/patient/dashboard.php

---

## DATABASE STRUCTURE:

Tables created:
1. **admin** - Admin user accounts
2. **patient** - Patient profiles
3. **hospital** - Hospital registrations
4. **vaccine** - Available vaccines
5. **test_request** - COVID test requests
6. **test_result** - Test results
7. **vaccination_record** - Vaccination history
8. **appointment** - Appointment bookings

---

## TEST THE SYSTEM:

### Using Admin Panel:
1. Login as admin
2. Add vaccines in "Vaccines" section
3. Approve hospitals in "Hospitals" section
4. View patient reports in "Reports" section

### Using Hospital Panel:
1. Register hospital (waits for admin approval)
2. After approval, login with hospital credentials
3. View patient requests in "Patient Requests"
4. Approve requests and set appointment dates
5. Update test results and vaccination status

### Using Patient Panel:
1. Register as patient
2. Search hospitals in "Search Hospital"
3. Send requests for test/vaccination
4. Wait for hospital approval
5. Book appointment after approval
6. View results and vaccination status

---

## FILE STRUCTURE:

```
vaccination/
├── index.php                    # Home page
├── login.php                    # Login for all roles
├── register.php                 # Registration for patients/hospitals
├── logout.php                   # Logout functionality
├── setup.php                    # Initial setup page
├── setup_db.php                 # Database creation
├── admin_setup.php              # Admin account creation
│
├── admin/
│   ├── dashboard.php            # Admin dashboard
│   ├── patients.php             # View all patients
│   ├── hospitals.php            # Manage hospital approvals
│   ├── vaccines.php             # Manage vaccines
│   ├── reports.php              # Generate reports
│   └── test_reports.php         # COVID-19 test reports
│
├── hospital/
│   ├── dashboard.php            # Hospital dashboard
│   ├── requests.php             # Patient requests
│   ├── appointments.php         # View appointments
│   ├── update_results.php       # Enter test results
│   ├── update_vaccination.php   # Update vaccination
│   └── patients.php             # Approved patients list
│
├── patient/
│   ├── dashboard.php            # Patient dashboard
│   ├── search_hospital.php      # Search & request
│   ├── my_requests.php          # Track requests
│   ├── my_appointments.php      # Book appointments
│   ├── view_results.php         # View test results
│   └── profile.php              # Update profile
│
├── includes/
│   ├── config.php               # Database config
│   ├── db_setup.php             # Database schema
│   └── session.php              # Session management
│
└── assets/
    └── style.css                # Styling
```

---

## SYSTEM FEATURES:

✓ Multi-user system (Admin, Hospital, Patient)
✓ User authentication & session management
✓ Password hashing for security
✓ Complete CRUD operations
✓ Request approval workflow
✓ Appointment booking system
✓ Test result management
✓ Vaccination tracking
✓ Responsive design
✓ Error handling
✓ Data validation

---

## TROUBLESHOOTING:

**1. Database connection error:**
   - Make sure MySQL is running in XAMPP
   - Check DB_HOST, DB_USER, DB_PASSWORD in config.php

**2. Tables not created:**
   - Run setup_db.php from browser
   - Check XAMPP MySQL permissions

**3. Login not working:**
   - Verify admin account was created
   - Check password spelling

**4. Hospital can't login:**
   - Admin must approve hospital first in "Hospitals" section
   - Hospital status must be "approved"

---

## DEFAULT ADMIN TEST ACCOUNT:

After setup, use these credentials to login:
- **Username:** admin (or what you set)
- **Email:** admin@email.com (or what you set)
- **Password:** Your chosen password

---

## SECURITY NOTES:

- All passwords are hashed using PHP password_hash()
- Session-based authentication
- Input validation on forms
- SQL connection with error handling
- User role verification on protected pages

---

## FEATURES COMPLETED:

✓ Patient Registration & Login
✓ Hospital Registration & Approval
✓ Admin Management System
✓ COVID-19 Test Requests
✓ Vaccination Booking
✓ Test Result Management
✓ Vaccination Status Tracking
✓ Appointment System
✓ Report Generation
✓ Responsive UI Design

---

## SUPPORT:

For any issues or modifications needed, all code is well-documented and organized.
Database tables are properly structured with foreign keys and relationships.

**Happy Testing!** 🏥
