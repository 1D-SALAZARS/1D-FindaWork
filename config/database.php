<?php
declare(strict_types=1);

/*
 * InfinityFree setup:
 * 1. Create a MySQL database in the InfinityFree Control Panel.
 * 2. Replace the values below with the exact credentials shown under MySQL Databases.
 * 3. The host is NOT localhost. Copy the full MySQL hostname shown in the panel.
 * 4. Never commit real database passwords to a public GitHub repository.
 */
return [
    'host' => 'YOUR_INFINITYFREE_MYSQL_HOST',
    'database' => 'YOUR_DATABASE_NAME',
    'username' => 'YOUR_DATABASE_USERNAME',
    'password' => 'CHANGE_THIS_TO_YOUR_DATABASE_PASSWORD',
    'charset' => 'utf8mb4',
];
