# FindaWork — InfinityFree deployment

## What is included
The project contains the PHP application, styling, session-based authentication, job search and detail pages, job posting, applications, employer applicant management, saved jobs, profile editing, conversations/messages, and reviews.

## 1. Install the database (your one-time setup task)
In InfinityFree, open MySQL Databases and create the database if it is not already present. Open phpMyAdmin, select that database, choose Import, and upload database/community_work_finder.sql. The SQL file does not create, drop, or switch databases.

Expected connection details:
- Host: sql313.infinityfree.com
- Database: if0_43540396_findawork
- Username: if0_43540396
- Password: your private InfinityFree database password

## 2. Upload the project ZIP
Download the repository ZIP from GitHub and upload that ZIP into htdocs using InfinityFree File Manager. Extract it there. GitHub's ZIP normally creates a folder named 1D-FindaWork-main. Open that folder and move its contents (including the hidden .htaccess file) directly into htdocs so index.php is at htdocs/index.php. Do not leave the project nested one directory deep.

## 3. Enter your database password
Open htdocs/config/database.php and enter your MySQL password in the password value. Keep the password private and do not commit it to GitHub. The repository intentionally contains a blank password placeholder.

## 4. Verify
Visit your domain. Then visit /api/health.php to test PHP-to-MySQL connectivity. Create an employer account, post a job, create a worker account, and apply to that job. Test applicant management and messaging from the two accounts.

## Notes and limitations
- Passwords are stored with password_hash() and checked with password_verify(); database access uses PDO prepared statements.
- The password recovery screen currently explains that administrator-assisted reset is required. Automated email/SMS recovery is not enabled because no email/SMS delivery provider credentials were supplied.
- This project has not been tested against your live InfinityFree database yet. The health endpoint and deployment checklist are included so the database import and connection can be verified after you install the schema and enter the password.
- Use HTTPS on your live domain. The database password is not included in GitHub.
