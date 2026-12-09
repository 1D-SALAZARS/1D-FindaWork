# Deploy FindaWork on InfinityFree

## 1. Database details already entered
The repository's `config/database.php` is prefilled with the database details supplied:
- MySQL host: `sql313.infinityfree.com`
- Database: `if0_43540396_findawork`
- Username: `if0_43540396`
- Password: intentionally not stored in GitHub

The password for InfinityFree MySQL is the **hosting account password** (not the separate client-area login password). If you changed the hosting password, use the current one.

## 2. Set the password privately
After uploading the repository to InfinityFree:
1. Open **File Manager** and go to `htdocs/config/database.php`.
2. Edit the `password` value and replace `SET_YOUR_INFINITYFREE_HOSTING_PASSWORD_HERE` with your hosting account password.
3. Save the file. Do not commit this real password to a public GitHub repository or share it in chat.

## 3. Import the database tables
1. Open the InfinityFree Control Panel and select **MySQL Databases**.
2. Open phpMyAdmin for `if0_43540396_findawork`.
3. Select the database, choose **Import**, upload `database/community_work_finder.sql`, and start the import.
4. Confirm the tables were created (including `users`, `jobs`, and `categories`).

## 4. Upload the website
1. Download the repository ZIP from GitHub.
2. Open InfinityFree File Manager or connect with FTP.
3. Upload the website files into the account's `htdocs` directory.
4. Ensure the website's entry page is directly inside `htdocs`, not one folder deeper.
5. Keep `config`, `api`, and the other project folders alongside the entry page. The config directory's `.htaccess` denies direct web access.

## 5. Test the database connection
After setting the password and importing the SQL, open:
- `https://YOUR-DOMAIN/api/health.php`

A successful result looks like JSON with `"ok":true`, `"database":"connected"`, and a table count. It never displays your credentials. If it reports a connection failure, check that the host, database, username, and hosting password match the control panel.

You can then test:
- `https://YOUR-DOMAIN/api/index.php?action=categories`
- `https://YOUR-DOMAIN/api/index.php?action=jobs`

## Current implementation status
The PHP API starter includes registration, login/logout sessions, current-user lookup, categories, job listing/search, job posting, applying, and saving jobs. The existing HTML pages still need their forms and page scripts connected to these API endpoints before the whole site uses the database end-to-end.

InfinityFree databases must be accessed by PHP running on the same hosting account; external desktop apps cannot connect directly to the free-hosting MySQL server.
