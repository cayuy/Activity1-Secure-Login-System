ACTIVITY 2 – WST2 SECURE APP
================================

FOLDER LOCATION
1. Extract this ZIP into C:\xampp\htdocs
2. The final folder must be:
   C:\xampp\htdocs\activity2_starter

DATABASE SETUP
1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin
3. Choose Import and import database/01_database.sql.
   This creates database wst2_auth, users table, and grades table.
   If you already have your Activity 1 database/users table, import
   database/02_grades_table.sql instead.

RUN
Open: http://localhost/activity2_starter/

CREATE TEST ACCOUNTS
Register at least four accounts using the Register page:
- one account for admin
- one account for instructor
- two accounts for students

Then in phpMyAdmin > wst2_auth > users, edit the role column:
- set one user's role to admin
- set one user's role to instructor
- leave both student accounts as student

ACTIVITY 2 CHECKS
- require_login() redirects users who are not logged in.
- require_role() blocks users with unauthorized roles (403).
- Manage Users: admin only.
- Encode Grades: admin and instructor.
- My Grades: student only.
- Student grade lookup uses the logged-in user's session ID, not a URL parameter.
- Navigation links are shown according to role.

IMPORTANT
This is a self-contained starter package based on the two ZIP files provided.
The original starter ZIP did not include Activity 1 support files (init.php,
login/register/logout/dashboard, config, footer, CSS, or users table setup).
Those missing support files are included here so the project can run standalone.
For a class submission that must preserve your exact Activity 1 work, compare
the included support files with your own Activity 1 project and retain any
instructor-required customizations.
