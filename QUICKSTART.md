Quick Start Guide
Requirements

Make sure you have:

PHP 8+
MySQL/PostgreSQL
Node.js (16+)
Composer, Git
Backend Setup

Go to backend folder and install:

cd backend
composer install

Create .env file and add your DB details (name: teacher_app).

Create database:

mysql -u root -p -e "CREATE DATABASE teacher_app;"
mysql -u root -p teacher_app < ../database/schema.sql

Set JWT secret in .env, then start server:

php spark serve --port 8000

Backend runs on: http://localhost:8000

Frontend Setup
cd ../frontend
npm install
npm start

Frontend runs on: http://localhost:3000

How to Use
Register a new account
Login with your details
Add teachers
View all teachers in the list
Common Issues
Backend not starting → check PHP version or change port
DB error → check .env and database connection
API not working → make sure backend is running
No token → check login response
Backup

Export:

mysqldump -u root -p teacher_app > backup.sql

Import:

mysql -u root -p teacher_app < backup.sql