HOW TO RUN "My Masala Meals" PROJECT
====================================

This project is a PHP web application that requires a server (like Apache) and a database (MySQL).
Since you are on Windows, the easiest way to run this is using XAMPP.

STEP 1: INSTALL XAMPP (If not already installed)
------------------------------------------------
1. Download XAMPP from https://www.apachefriends.org/index.html
2. Install it.
3. Open the "XAMPP Control Panel".
4. Start "Apache" and "MySQL" modules. They should turn green.

STEP 2: SETUP PROJECT FILES
---------------------------
1. Locate your XAMPP installation folder (usually `C:\xampp`).
2. Go to the `htdocs` folder inside it (`C:\xampp\htdocs`).
3. Copy the following folders from your project into `htdocs`:
   - `My-Masala-Meals`
   - `recipe_suggestion`
   
   Your folder structure should look like:
   C:\xampp\htdocs\My-Masala-Meals
   C:\xampp\htdocs\recipe_suggestion

STEP 3: SETUP DATABASE
----------------------
1. Open your browser and go to: http://localhost/phpmyadmin/
2. Click on "Import" tab at the top.
3. specific the file `setup_database.sql` which I created in your project root (`c:\Users\somes\Downloads\Shruti's-project\setup_database.sql`).
   (You can drag and drop this file or browse for it).
4. Click "Import" at the bottom of the page.
   
   This will:
   - Create a database called `food_recipe_db`.
   - Create all necessary tables (`tbl_recipe`, `tbl_category`, `users`, `recipes`).
   - Insert sample data.

STEP 4: RUN THE PROJECT
-----------------------
1. Open your browser.
2. Go to: http://localhost/My-Masala-Meals/index.php

LOGIN CREDENTIALS:
------------------
You can login with the pre-created users:
- Username: ela
  Password: 123
- Username: elias
  Password: 123

TROUBLESHOOTING:
----------------
- If you see "Connection failed" errors, make sure MySQL is running in XAMPP.
- The project assumes the database password is empty (""). If you set a password for root in MySQL, you need to update `db_conn.php` and `db_config.php` files in both folders with your password.
