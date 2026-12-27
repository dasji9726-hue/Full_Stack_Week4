WEEK 4 WORKSHOP - YOUR CONFIRMED DATABASE
==========================================
Database: np02cs4a250161
Table: Courses

Confirmed columns:
CourseID INT PRIMARY KEY AUTO_INCREMENT
CourseName VARCHAR(100)
Description TEXT
Category VARCHAR(50)
ImageURL VARCHAR(255)

No new table or column is required.
Do not add CourseImage. Existing course records are preserved.
The project stores uploaded image filenames in ImageURL and files in uploads/.

Before running, open config.php and enter the database username and password
provided by your college. Database name is already set to np02cs4a250161.

Features:
index.php - list, search, category filter, pagination
add.php - add course and secure image upload
edit.php - edit course and optional image replacement
delete.php - confirmation and delete
connect.php - PDO connection
functions.php - safe output and secure image upload
style.css - design

DEPLOYMENT AND DATABASE CHECK
-----------------------------
The application expects the existing Courses table with CourseID (INT primary
key, auto increment), CourseName (VARCHAR(100)), Description (TEXT),
Category (VARCHAR(50)), and ImageURL (VARCHAR(255)).
Do not drop or recreate an existing table. Back it up before any schema changes.

On the college server, use its database host and credentials in a private
config.php, or set COURSE_DB_HOST, COURSE_DB_PORT, COURSE_DB_NAME,
COURSE_DB_USER and COURSE_DB_PASSWORD in the PHP server environment.
If using environment variables without config.php, connect.php loads
config.example.php. Do not commit passwords. config.php is git-ignored and
must be configured separately on the server.

Local PHP's built-in server defaults to 127.0.0.1:3307 for the SSH tunnel.
That tunnel must be running for local database access. Override the host and
port with environment variables if your local setup differs.

Run php db_check.php from the project directory to check the connection and
required columns without changing data. On the web server, give PHP write
access to uploads/ and make sure uploaded files are served from that folder.
Enable PHP pdo_mysql and fileinfo. Check upload_max_filesize and post_max_size
if uploads are rejected. Test adding a small JPG/PNG/WEBP after deployment.