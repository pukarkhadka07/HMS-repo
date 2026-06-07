# Hospital Management System (HMS) - Project Features

## Overview
A comprehensive Hospital Management System built with PHP and MySQL that provides role-based access for patients, doctors, and administrators. The system manages appointments, medical records, and hospital operations efficiently.

---

## Table of Contents
1. [Patient Module](#patient-module)
2. [Doctor Module](#doctor-module)
3. [Admin Module](#admin-module)
4. [General Features](#general-features)
5. [Database & Infrastructure](#database--infrastructure)
6. [Technology Stack](#technology-stack)

---

## Patient Module

### Authentication & Account Management
- **User Registration** - Create new patient account with email, password, address, city, and gender
- **User Login** - Login with email and encrypted password (with login attempt logging)
- **Forgot Password** - Request password reset link via email
- **Reset Password** - Set new password via token verification
- **Edit Profile** - Update personal information (name, address, city, contact details)
- **Change Password** - Update account password securely
- **Change Email** - Modify registered email address

### Dashboard & Navigation
- **Patient Dashboard** - Personalized dashboard with quick access to:
  - Update Profile link
  - View Appointment History link
  - Book New Appointment link
  - View Medical History link

### Appointment Management
- **Book Appointment** - Reserve appointment with features:
  - Select doctor specialization (dynamic dropdown)
  - Select specific doctor (auto-populated based on specialization)
  - Choose consultation date and time
  - View consultation fees (auto-populated)
- **Appointment History** - View all booked appointments with status tracking
- **Check Doctor Availability** - Real-time availability check via AJAX
- **Appointment Status Tracking** - Monitor appointment confirmation status

### Medical Records
- **View Medical History** - Access personal medical history records
- **Manage Medical History** - View and organize medical records with:
  - Blood Pressure (BP)
  - Blood Sugar (BS)
  - Weight
  - Temperature
  - Medical Prescription (Pres)

### Logging & Activity Tracking
- **Login Activity Logs** - Automatic logging of login attempts with:
  - IP address
  - Timestamp
  - Login status (success/failure)

---

## Doctor Module

### Authentication & Account Management
- **Doctor Login** - Login with email and encrypted password
- **Edit Profile** - Update personal information and credentials
- **Change Password** - Modify account password securely
- **Forgot Password** - Request password reset
- **Reset Password** - Set new password via verification
- **Doctor Specialization** - Display doctor's medical specialization

### Dashboard
- **Doctor Dashboard** - Quick access panel with:
  - Profile update link
  - Appointment history link
  - Patient management link
  - Quick statistics overview

### Patient Management
- **Manage Patients** - View list of all patients assigned to doctor
- **Add Patient** - Manually register new patient in the system
- **Edit Patient** - Modify patient profile information
- **View Patient** - Access detailed patient information with medical history
- **Patient Search** - Search and filter patients by various criteria
- **Patient Records** - Comprehensive patient data management

### Appointment Management
- **Appointment History** - View all appointments with:
  - Patient information
  - Appointment date and time
  - Appointment status tracking
- **Appointment Status Updates** - Update appointment status from doctor perspective
- **User Appointment Tracking** - Monitor patient appointment status

### Medical Records Management
- **Add Medical History** - Record medical information for patients:
  - Blood Pressure (BP) readings
  - Blood Sugar (BS) levels
  - Patient Weight
  - Body Temperature
  - Medical Prescription notes
- **View Medical History** - Access and track patient medical records over time
- **Medical Records Maintenance** - Comprehensive patient health records

### Logging & Activity
- **Login Activity Logs** - Automatic tracking with:
  - Doctor login/logout records
  - IP address logging
  - Timestamp recording
  - Activity status

---

## Admin Module

### Authentication & Account Management
- **Admin Login** - Secure login with username and password
- **Session & Authorization** - Role-based access control with session management
- **Admin Access Control** - Restricted area with comprehensive management capabilities

### Dashboard
- **Admin Dashboard** - Overview with key statistics:
  - Total registered users/patients count
  - Total doctors count
  - Total appointments count
  - Total patients count
  - Quick access links to all management modules

### User/Patient Management
- **Manage Users** - View, list, and manage all registered patients
- **User Search** - Search patients by name, email, contact, or other criteria
- **View User Details** - Access complete patient information
- **Edit User Information** - Modify patient profile data
- **User Activity Logs** - Monitor patient login activity with:
  - IP addresses
  - Login timestamps
  - Login status (success/failure)

### Doctor Management
- **Manage Doctors** - Complete doctor administration including:
  - List all registered doctors
  - View doctor details (name, specialization, contact, fees)
  - Edit doctor information and credentials
  - Delete doctor records from system
  - View doctor specialization assignments
- **Add Doctor** - Register new doctor with:
  - Name, email, contact details
  - Specialization assignment
  - Consultation fees setting
  - Login credentials creation
- **Edit Doctor** - Modify doctor profiles and information
- **Delete Doctor** - Remove doctors from the system
- **Doctor Activity Logs** - Track doctor login/logout activity with:
  - Login timestamps
  - IP address recording
  - Activity status

### Doctor Specialization Management
- **View Specializations** - Display all available medical specializations
- **Add Specialization** - Create new specialization types (e.g., Cardiology, Neurology, Surgery)
- **Edit Specialization** - Modify specialization details
- **Delete Specialization** - Remove specialization options from system

### Appointment Management
- **Appointment History** - View complete appointment records across:
  - All users/patients
  - All doctors
  - All time periods
- **Appointment Filtering** - Filter appointments by date, doctor, or patient
- **Appointment Status Tracking** - Monitor all appointment confirmations

### Reporting & Analytics
- **Between Dates Reports** - Generate appointment reports for:
  - Specified date range
  - Custom date filters (from/to)
- **Between Dates Details Reports** - Generate detailed appointment reports with:
  - Patient information
  - Doctor information
  - Appointment details
  - Date-based filtering
  - Comprehensive audit trail
- **Report Export** - View and export appointment data
- **Report Statistics** - Analyze appointment trends and statistics

### Query & Contact Management
- **Unread Queries** - View unread contact form submissions and inquiries
- **Read Queries** - Access already read queries and responses
- **Query Details** - View complete contact inquiry details
- **Contact Submissions Management** - Manage user inquiries and support requests
- **Response Tracking** - Track read/unread status of queries

### System Content Management
- **Manage About Us** - Create and update hospital about us page content
- **Manage Contact Information** - Update contact details and location information
- **Hospital Information** - Manage hospital-specific content

---

## General Features

### Authentication & Security
- **Multi-Role Login System** - Separate authentication for:
  - Patients (email-based authentication)
  - Doctors (email-based authentication)
  - Admins (username-based authentication)
- **Password Encryption** - MD5 password hashing for data security
- **Session Management** - Persistent user sessions with role identification
- **Login Attempt Logging** - Comprehensive logging of all login attempts with:
  - Username/Email
  - IP address
  - Timestamp
  - Status flag (success=1, failure=0)
- **Role-Based Access Control** - Authorization checks for protected pages
- **Secure Password Reset** - Token-based password reset mechanism

### User Interface & Navigation
- **Responsive Bootstrap Design** - Mobile-friendly interface compatible with all devices
- **Role-Specific Sidebars** - Navigation menus tailored to user role
- **Common Header Component** - Unified header with user info and logout
- **Common Footer Component** - Shared footer across all pages
- **Breadcrumb Navigation** - Hierarchical page navigation for user orientation
- **FontAwesome Icons** - Professional icon set throughout application
- **Animate.CSS** - Smooth animations for better UX

### Database & Configuration
- **Centralized Database Configuration** - Single connection point for all database operations
- **Modular Database Architecture** - Organized table structure for:
  - User management
  - Doctor management
  - Appointment tracking
  - Medical records
  - Activity logging
- **User Tables** - Separate tables for users, doctors, and admins
- **Activity Logging Tables** - `userlog`, `doctorslog` for audit trails
- **Appointment Table** - Centralized appointment storage with dual status tracking
- **Medical History Table** - Patient medical records storage
- **Settings Management** - System-wide configuration file

### Data Validation & Safety
- **Form Validation** - Client-side validation for:
  - Registration forms (password matching, required fields)
  - Appointment booking (date/time selection, doctor selection)
  - Login forms
  - Profile update forms
- **Email Validation** - Email format verification
- **Password Requirements** - Password confirmation matching and strength
- **Unique Constraints** - Prevent duplicate email registrations
- **Secure Output Display** - htmlentities() for XSS prevention

### User Experience Features
- **Dynamic AJAX Calls** - Real-time data loading for:
  - Get doctors by specialization
  - Get consultation fees by doctor selection
  - Check doctor availability
  - Dynamic form population
- **Error Messages & Alerts** - User-friendly error notifications
- **Success Confirmations** - Alert confirmations for successful actions
- **Data Formatting** - Professional data presentation
- **Responsive Alerts** - JavaScript alerts and redirects
- **Automatic Page Redirects** - Smooth navigation after form submissions

### Additional Utilities
- **Appointment Status Tracking** - Dual status system (user status and doctor status)
- **Consultation Fee Display** - Automatic fee calculation and display
- **Doctor Availability System** - Real-time availability checking
- **Medical Record Templates** - Standardized medical data recording
- **Dashboard Statistics** - Quick overview of system metrics

---

## Database & Infrastructure

### Database Tables
- **users** - Patient information and profiles
- **doctors** - Doctor profiles and credentials
- **admin** - Administrator accounts
- **appointment** - Appointment records with dual status tracking
- **tblpatient** - Alternative patient storage (used by doctor module)
- **tblmedicalhistory** - Medical records with vitals (BP, BS, weight, temperature, prescription)
- **doctorSpecilization** - Medical specialization types and categories
- **userlog** - User login activity logs with IP and timestamp
- **doctorslog** - Doctor login activity logs with IP and timestamp
- **tblcontactus** - Contact form submissions and inquiries

### Core Infrastructure
- **Modular File Structure** - Organized code architecture:
  - Separate folders for patient, doctor, and admin modules
  - Shared include files for common functionality
  - Asset management (CSS, JS, images)
- **Vendor Libraries** - External libraries and plugins:
  - Bootstrap framework
  - jQuery library
  - Bootstrap components
  - CKEditor for rich text editing
  - DataTables for advanced table features
- **Configuration Management** - Centralized settings and configuration
- **Include Files** - Reusable components:
  - Common header
  - Common footer
  - Sidebar navigation
  - Configuration loader

---

## Technology Stack

### Backend
- **Language**: PHP 5+ (Procedural)
- **Database**: MySQL with MySQLi extension
- **Server**: Apache (XAMPP)

### Frontend
- **Framework**: Bootstrap 3
- **JavaScript Library**: jQuery 3.2.1
- **Styling**: CSS3 with Bootstrap components
- **Icons**: FontAwesome icons library

### Plugins & Libraries
- **DataTables** - Advanced table features and sorting
- **Bootstrap Datepicker** - Date selection component
- **Bootstrap Datetimepicker** - Date and time selection
- **Bootstrap Timepicker** - Time selection component
- **Bootstrap Fileinput** - File upload component
- **Bootstrap Rating** - Rating component
- **Bootstrap Touchspin** - Numeric input spinner
- **CKEditor** - Rich text editor for descriptions
- **Chart.js** - Data visualization and charting
- **Bootstrap Progressbar** - Progress display
- **GMaps** - Google Maps integration
- **Fullcalendar** - Calendar visualization
- **Animate.CSS** - CSS animations

### Security
- **Password Encryption**: MD5 hashing
- **Session Management**: PHP sessions
- **Input Sanitization**: htmlentities() for output encoding
- **SQL Prepared Statements**: (Note: Current implementation uses string concatenation - consider upgrading to prepared statements)

### Browser Compatibility
- **Responsive Design**: Mobile, Tablet, Desktop
- **Modern Browsers**: Chrome, Firefox, Safari, Edge
- **Mobile-First Approach**: Bootstrap responsive grid

---

## Key Features Summary

| Feature | Patient | Doctor | Admin |
|---------|---------|--------|-------|
| User Authentication | ✓ | ✓ | ✓ |
| Profile Management | ✓ | ✓ | - |
| Appointment Booking | ✓ | - | - |
| Appointment History | ✓ | ✓ | ✓ |
| Medical History | ✓ | ✓ | - |
| Patient Management | - | ✓ | ✓ |
| Doctor Management | - | - | ✓ |
| Specialization Management | - | - | ✓ |
| Reporting | - | - | ✓ |
| Query Management | - | - | ✓ |
| Activity Logs | ✓ | ✓ | ✓ |
| Dashboard | ✓ | ✓ | ✓ |

---

## System Requirements
- **Web Server**: Apache with PHP support
- **PHP Version**: 5.0 or higher
- **Database**: MySQL 5.0 or higher
- **Browser**: Modern web browser with JavaScript enabled

---

## Installation & Configuration
1. Place project files in `htdocs/hospital` directory
2. Create MySQL database named `hms`
3. Import database schema (database configuration in `hms/include/config.php`)
4. Access via `http://localhost/hospital/`

---

## Security Notes
- Current implementation uses MD5 password hashing (consider upgrading to bcrypt or password_hash)
- SQL queries use string concatenation (consider upgrading to prepared statements)
- Ensure HTTPS is enabled in production environment
- Regular security audits recommended

---

**Last Updated**: June 2026
**System Type**: Hospital Management System
**Version**: 1.0
