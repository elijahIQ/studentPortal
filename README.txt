STUDENT PORTAL WEB APPLICATION
================================

REQUIREMENTS
- XAMPP with Apache and MySQL
- PHP 7.4+ (PHP 8+ recommended)
- A modern web browser

INSTALLATION ON XAMPP
1. Extract the student_portal folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Visit http://localhost/phpmyadmin
4. Select Import, choose database/student_portal.sql and click Import.
   The SQL file creates the student_portal database and students table.
5. Check config/database.php. Default XAMPP settings are:
   host: localhost, database: student_portal, user: root, password: (blank)
6. Ensure the uploads folder exists and is writable by PHP.
7. Open http://localhost/student_portal/

FEATURES
- Landing page with links to registration and dashboard.
- Student form with profile image, names, email, DOB, gender, phone,
  address, state of origin, local government, next of kin and JAMB score.
- Server-side validation and secure PDO prepared statements.
- Student dashboard with combined filters for name, admission status,
  gender and exact JAMB score.
- Individual student profile page showing all submitted information.
- Admission status can be changed to Admitted or Undecided and is saved
  to MySQL, so the dashboard shows the latest status.
- Responsive layout for desktop and mobile.

IMPORTANT
- Initial admission status is Undecided.
- JAMB score must be between 0 and 400.
- Profile image formats: JPG, PNG or WEBP; maximum 2 MB.
- Email addresses must be unique.
- There is no admin login, as selected for this version.
- For a live server, use a non-root database user, set a strong password,
  enable HTTPS, and configure PHP upload limits appropriately.

TEST CHECKLIST
1. Open the landing page and follow Register Student.
2. Submit the form with all fields and a profile image.
3. Confirm the success message appears at the top of the form.
4. Open Dashboard and confirm the new student appears.
5. Search by part or all of the student's name.
6. Filter by admission status, gender and JAMB score, individually
   and in combination.
7. Click View and verify all details and the uploaded photo.
8. Change status to Admitted and save.
9. Return to Dashboard and verify the status badge changed.
10. Try an invalid email, missing field, score above 400 and image above
    2 MB to verify validation.
