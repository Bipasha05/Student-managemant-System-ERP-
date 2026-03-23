# Student Management System

A comprehensive web-based student management system built with PHP and MySQL, featuring role-based access control, marks management, attendance tracking, and performance analytics.

## Features

### Admin Features
- **Dashboard**: Overview of system statistics
- **Student Management**: Add, edit, and manage student records
- **Marks Management**: Upload and manage exam results
- **Attendance Tracking**: Mark and track student attendance
- **Subject Management**: Manage subjects and courses
- **Reports**: Generate performance and attendance reports

### Student Features
- **Personal Dashboard**: View academic overview
- **Marks Viewing**: Check exam results and performance
- **Attendance Records**: Monitor attendance statistics
- **Performance Analytics**: Track academic progress

## Security Features

✅ **Password Hashing**: Bcrypt encryption for all passwords  
✅ **SQL Injection Prevention**: Prepared statements throughout  
✅ **CSRF Protection**: Token-based CSRF protection  
✅ **Session Management**: Secure session handling  
✅ **Input Sanitization**: All user inputs sanitized  
✅ **Role-Based Access**: Separate admin and student portals  

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Architecture**: MVC pattern with modular design

## Installation

### Prerequisites
- XAMPP / WAMP / LAMP server
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install XAMPP and start Apache and MySQL services

### Step 2: Setup Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `student_management`
3. Import the database schema:
   - Click on the `student_management` database
   - Go to "Import" tab
   - Select `database.sql` file
   - Click "Go"

### Step 3: Configure Application
1. Copy all files to XAMPP's htdocs directory:
   ```
   C:\xampp\htdocs\student-management\
   ```

2. Update database credentials in `db.php` (if needed):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'student_management');
   ```

### Step 4: Access Application
1. Open browser and navigate to: `http://localhost/student-management/`
2. You'll see the landing page with login options

## Default Login Credentials

### Admin Login
- **URL**: `http://localhost/student-management/admin/admin_login.php`
- **Username**: `admin`
- **Password**: `admin123`

### Student Login
- **URL**: `http://localhost/student-management/student/student_login.php`
- **Roll Number**: `STU001`
- **Password**: `student123`

## File Structure

```
student-management/
│
├── db.php                    # Database connection and security functions
├── index.php                 # Landing page
├── logout.php               # Logout handler
├── database.sql             # Database schema
│
├── admin/                   # Admin module
│   ├── admin_login.php
│   ├── admin_dashboard.php
│   ├── add_student.php
│   ├── upload_marks.php
│   └── upload_attendance.php
│
├── student/                 # Student module
│   ├── student_login.php
│   ├── student_dashboard.php
│   ├── view_marks.php
│   └── view_attendance.php
│
└── css/                     # Stylesheets
    └── style.css
```

## Database Schema

### Tables
1. **admins** - Admin user accounts
2. **students** - Student information
3. **subjects** - Course subjects
4. **marks** - Exam results and grades
5. **attendance** - Attendance records
6. **notifications** - System notifications

### Key Relationships
- Students → Marks (One-to-Many)
- Students → Attendance (One-to-Many)
- Subjects → Marks (One-to-Many)
- Subjects → Attendance (One-to-Many)

## Usage Guide

### Adding a New Student
1. Login as admin
2. Navigate to "Add Student"
3. Fill in student details
4. Click "Add Student"

### Uploading Marks
1. Login as admin
2. Go to "Upload Marks"
3. Select class to load students
4. Choose subject, exam type, and date
5. Enter marks for each student
6. Click "Upload Marks"

### Marking Attendance
1. Login as admin
2. Go to "Mark Attendance"
3. Select class to load students
4. Choose subject and date
5. Mark attendance status for each student
6. Click "Save Attendance"

### Viewing Results (Student)
1. Login as student
2. Dashboard shows overview
3. Click "My Marks" for detailed results
4. Use filters to view specific exams

## Customization

### Adding More Classes
Edit the class dropdown in `add_student.php`:
```php
<option value="13">13</option>
```

### Adding More Subjects
Insert into database:
```sql
INSERT INTO subjects (subject_code, subject_name, class, max_marks, pass_marks) 
VALUES ('PHY11', 'Physics', '11', 100, 40);
```

### Changing Theme Colors
Edit CSS variables in `style.css`:
```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #1e40af;
    /* ... */
}
```

## Security Best Practices

1. **Change Default Passwords**: Update admin and student passwords immediately
2. **Use HTTPS**: Enable SSL for production deployment
3. **Regular Backups**: Backup database regularly
4. **Update PHP**: Keep PHP version updated
5. **File Permissions**: Set proper file permissions (644 for files, 755 for directories)

## Troubleshooting

### Database Connection Error
- Check if MySQL service is running
- Verify database credentials in `db.php`
- Ensure database `student_management` exists

### Login Not Working
- Clear browser cookies and cache
- Check if sessions are enabled in PHP
- Verify credentials are correct

### Attendance/Marks Not Saving
- Check if subject exists for the selected class
- Ensure student is in "Active" status
- Check PHP error logs for details

## Future Enhancements

- [ ] Email notifications
- [ ] PDF report generation
- [ ] Parent portal
- [ ] Fee management
- [ ] Library management
- [ ] Exam schedule management
- [ ] SMS integration
- [ ] Mobile app

## License

This project is open-source and available for educational purposes.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Check database constraints

## Credits

Developed with focus on:
- Security best practices
- Clean code architecture
- User-friendly interface
- Responsive design

---

**Version**: 1.0  
**Last Updated**: February 2024  
**PHP Version**: 7.4+  
**Database**: MySQL 5.7+