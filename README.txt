EMPLOYEE MANAGEMENT SYSTEM (PHP + MySQL)

REQUIREMENTS
- XAMPP (Apache and MySQL)
- Web browser
- VS Code (recommended)

INSTALLATION
1. Extract employee_management_system into C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Visit http://localhost/phpmyadmin
4. Select Import, choose database.sql from this project, then click Import.
5. Visit http://localhost/employee_management_system/register.php
6. Register a user and then log in.
7. Add, view, edit and delete employee records.

DATABASE
The SQL file creates employee_management_db with:
- users: accounts used to register and log in.
- employees: full name, email, phone, department, job title, salary and date hired.

DEFAULT DATABASE CONNECTION
config/db.php assumes localhost, MySQL username root, and an empty password.
Change those values if your XAMPP MySQL configuration is different.

PROJECT FILES
- register.php, login.php, logout.php: authentication
- index.php: list/read employees
- create.php: create employee record
- edit.php: update employee record
- delete.php: delete employee record
- config/db.php: database connection
- includes/auth.php: login protection
- assets/style.css: styling
- database.sql: database and table creation

SECURITY BASICS
- Passwords are stored using password_hash() and checked with password_verify().
- Database queries use prepared statements.
- Output is escaped with htmlspecialchars().
- Session ID is regenerated after successful login.
- Delete requests use POST.
- Access to employee pages requires login.

For public deployment, add CSRF protection, role-based access controls,
audit logging, pagination and stricter authorization. Salary information
is sensitive and should only be visible to authorized users.
