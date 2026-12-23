SumiPavi - Employee Attendance System (PHP Kit for Laragon)
===========================================================

Today's Internship Requirements Covered:
1. All pages converted to .php inside C:\laragon\www\sumipavi-employee-attendance\
2. Shared includes created:
   - includes/header.php
   - includes/navbar.php
   - includes/footer.php
   Included in every page with PHP include statements.
3. Forms submitted using HTTP POST (add-employee.php, attendance.php, admins.php, login.php).
4. PHP server-side validation:
   - Unique Employee ID check (rejects duplicate IDs like SP-101 or SP111 vs SP-111)
   - No empty required values
   - Valid email via filter_var(..., FILTER_VALIDATE_EMAIL)
   - Valid 10-digit mobile number starting with 6, 7, 8, or 9 (optional +91 prefix)
   - Valid calendar date check via checkdate()
5. All submitted data displayed safely using htmlspecialchars(..., ENT_QUOTES, 'UTF-8') via e().
6. Auto-scroll and focus cursor directly on the first invalid field when POST validation fails.
7. NO database used today (static PHP arrays + temporary PHP session).

Local Laragon Setup:
1. Extract this ZIP into C:\laragon\www\sumipavi-employee-attendance\
2. Open Laragon and click "Start All" (Apache/PHP — MySQL not needed today).
3. Open http://localhost/sumipavi-employee-attendance/index.php
   (or http://sumipavi-employee-attendance.test if Auto Virtual Hosts is enabled in Laragon).
4. Demo Sign In (login.php):
   Email    : admin@sumipavi.com
   Password : admin123

Optional InfinityFree Upload:
1. Open InfinityFree -> File Manager -> htdocs/
2. Upload the contents of sumipavi-employee-attendance/ into htdocs/
3. Open your live InfinityFree domain.

GitHub Push Commands:
  git init
  git add .
  git commit -m "SumiPavi PHP includes, POST validation, htmlspecialchars"
  git branch -M main
  git remote add origin https://github.com/<your-username>/sumipavi-attendance-php.git
  git push -u origin main

Screenshots to Send Before 1:30 PM:
- Dashboard (index.php) showing header/navbar/footer includes
- Add Employee form validation errors (duplicate Employee ID + invalid phone/date with focus cursor)
- Add Employee submitted data output with htmlspecialchars() escaping HTML tags
- Attendance table & Employees table
- Folder structure inside C:\laragon\www\sumipavi-employee-attendance\
- GitHub repository page showing pushed .php files
