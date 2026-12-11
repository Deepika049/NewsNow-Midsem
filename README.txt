NEWSNOW WEBSITE - SETUP GUIDE

This project uses:
- HTML
- PHP
- MySQL
- No CSS and no Bootstrap

FILES
db.php          Database connection
index.php       Home page (shows articles from database)
category.php    Shows categories and their articles
article.php     Shows one complete article
search.php      Searches articles
register.php    Creates a new user account
login.php       Logs in a user
logout.php      Logs out a user
admin.php       Admin article list, edit and delete
add-edit.php    Adds or edits an article
test.php        Checks database connection
newsnow.sql     Database and sample data

HOW TO RUN

1. Copy the NewsNow folder into:
   C:\xampp\htdocs\

2. Open XAMPP Control Panel.

3. Start Apache and MySQL.

4. Open this address:
   http://localhost/phpmyadmin/

5. Click Import.

6. Choose the file newsnow.sql from the NewsNow folder.

7. Click Import at the bottom.

8. Open the website:
   http://localhost/NewsNow/

9. To test the database, open:
   http://localhost/NewsNow/test.php

HOW TO MAKE YOUR ACCOUNT AN ADMIN

1. Register a normal account on the website.
2. Open phpMyAdmin.
3. Select the newsnow database.
4. Open the users table.
5. Find your account and click Edit.
6. Change the role value from user to admin.
7. Click Go/Save.
8. Log out and log in again.
9. The Admin link will appear.

NOTE
The database connection in db.php uses the usual XAMPP settings:
username = root
password = blank

If you have set a MySQL password, update the password value in db.php.
