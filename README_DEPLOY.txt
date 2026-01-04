DEPLOYMENT GUIDE FOR MY MASALA MEALS
====================================

You need a web hosting service (like Hostinger, GoDaddy, Bluehost, or free ones like InfinityFree) that supports **PHP** and **MySQL**.

STEP 1: PREPARE FILES
---------------------
1. Select both folders in your project: 
   - `My-Masala-Meals`
   - `recipe_suggestion`
2. Right-click and compress them into a single ZIP file (e.g., `project_files.zip`).

STEP 2: UPLOAD TO HOSTING
-------------------------
1. Log in to your hosting Control Panel (cPanel).
2. Go to "File Manager".
3. Open the `public_html` folder.
4. Upload your `project_files.zip`.
5. Extract the ZIP file there.
   
   Structure should look like:
   public_html/My-Masala-Meals/index.php
   public_html/recipe_suggestion/index.php

STEP 3: CREATE DATABASE
-----------------------
1. In cPanel, go to "MySQL Databases" or "Database Wizard".
2. Create a generic database name (e.g., `user_foodrecipes`).
3. Create a user (e.g., `user_admin`) and a password.
4. Add the user to the database and give ALL PRIVILEGES.
5. Note down these details:
   - Database Name
   - Database User
   - Database Password

STEP 4: IMPORT DATABASE
-----------------------
1. Go to "phpMyAdmin" in cPanel.
2. Select your new database on the left.
3. Click "Import".
4. Choose the `setup_database.sql` file from your computer.
5. Click "Go".

STEP 5: UPDATE CONFIGURATION
----------------------------
You need to edit 3 files in File Manager to connect to your new online database.
Replace "localhost", "root", "", "food_recipe_db" with your HOSTING details.

FILE 1: `public_html/My-Masala-Meals/conn/conn.php`
----------------------------------------------------
$servername = 'localhost';  <-- Usually stays localhost
$username = 'YOUR_DB_USER';
$password = 'YOUR_DB_PASSWORD';
$db = 'YOUR_DB_NAME';

FILE 2: `public_html/My-Masala-Meals/Login-registration-System/db_conn.php`
---------------------------------------------------------------------------
$sname= "localhost";
$unmae= "YOUR_DB_USER";
$password = "YOUR_DB_PASSWORD";
$db_name = "YOUR_DB_NAME";

FILE 3: `public_html/recipe_suggestion/db_config.php`
-----------------------------------------------------
$servername = "localhost";
$username = "YOUR_DB_USER";
$password = "YOUR_DB_PASSWORD";
$dbname = "YOUR_DB_NAME";

STEP 6: ACCESS SITE
-------------------
Your site will be live at:
www.yourdomain.com/My-Masala-Meals/index.php
