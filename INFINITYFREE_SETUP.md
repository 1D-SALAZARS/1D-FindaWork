# FindaWork — InfinityFree deployment

## 1. Install the database
In InfinityFree, create the MySQL database if it does not already exist. Open phpMyAdmin, select that database, choose Import, and upload database/community_work_finder.sql. The SQL file does not create or drop the database.

Expected connection details:
- Host: sql313.infinityfree.com
- Database: if0_43540396_findawork
- Username: if0_43540396
- Password: your private InfinityFree database password

## 2. Enter the password
After extracting the project into htdocs, edit config/database.php and enter your password in the password value. Do not publish the password or commit it to GitHub.

## 3. Upload
Download the repository ZIP and extract it. Upload the CONTENTS of the project root into htdocs, not an extra nested FindaWork-main directory. Keep index.php, .htaccess, assets, api, config and database in their relative locations.

## 4. Verify
Visit your domain. Visit api/health.php to test PHP-to-MySQL connectivity. Create an employer account, post a job, create a worker account and apply.

## Security
Passwords use password_hash/password_verify. Database access uses PDO prepared statements. Use HTTPS on your live domain. The database password is not included in GitHub.