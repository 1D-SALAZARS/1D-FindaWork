# Deploy FindaWork on InfinityFree

## 1. Create the MySQL database
1. Open the InfinityFree Control Panel for your hosting account.
2. Open **MySQL Databases** and create a database.
3. Copy the exact MySQL hostname, database name, username, and password shown there.
4. Open phpMyAdmin for that database and import `database/community_work_finder.sql`.

**Important:** On InfinityFree, the MySQL host is not `localhost`. Use the hostname displayed in the control panel. The database is only accessible from websites hosted within the same hosting account.

## 2. Configure PHP
Edit `config/database.php` and replace all four placeholder values:
- `host`: exact MySQL hostname from the panel
- `database`: full database name
- `username`: database username
- `password`: database password

Do not share the database password or commit real credentials to a public GitHub repository. If you have already committed a real password, change it in the hosting panel.

## 3. Upload the website
1. Download the repository ZIP from GitHub.
2. Open InfinityFree File Manager or connect with FTP.
3. Upload the website files into the account's `htdocs` directory.
4. Ensure the root `index.html` (or PHP landing page) is inside `htdocs`, not one folder deeper.
5. Keep the `config` folder alongside the website files. Its `.htaccess` denies direct web access.

## 4. Test the API
After configuration and upload, visit:
- `https://YOUR-DOMAIN/api/index.php?action=categories`
- `https://YOUR-DOMAIN/api/index.php?action=jobs`

The API returns JSON. A database configuration error means the placeholders in `config/database.php` have not been replaced or the credentials do not match the control panel.

## Current implementation status
The API starter includes registration, login/logout sessions, current-user lookup, categories, job listing/search, job posting, applying, and saving jobs. The static HTML pages still need their forms and page scripts wired to these endpoints before the entire website uses the database end-to-end.

InfinityFree free hosting supports PHP and MySQL but does not provide SSH/Git command-line access. Deploy through File Manager or FTP. For email-based password reset, use an external SMTP/email provider; do not rely on PHP `mail()` on the free plan.
