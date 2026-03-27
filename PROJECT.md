Project Overview

This is a full-stack Teacher Management System where you can manage teachers easily. It includes a secure backend, a modern frontend, and a connected database.

What’s inside
Backend built with CodeIgniter (handles login, authentication, APIs)
Frontend built with React (UI for users)
Database with proper relations between users and teachers
JWT-based authentication for security
Main features
User registration and login
Secure API with tokens
Add, view, update, and delete teachers
Clean and structured database
Proper validation and error handling
How to run

Manual setup:

cd backend
composer install
php spark serve

cd frontend
npm install
npm start

Or you can run everything using Docker:

docker-compose up
Project structure (simple idea)
backend/ → APIs and database logic
frontend/ → UI (React app)
database/ → schema file
Docs → README, API, features, setup guide
Tech used
Backend: PHP, CodeIgniter
Frontend: React
Database: MySQL
Auth: JWT
API (basic idea)
Register and login
Get user profile
Add / view / update / delete teachers
Important points
Default ports → backend: 8000, frontend: 3000
Set proper .env values before running
Use strong JWT secret in production
Enable HTTPS for real deployment
What to do next
Setup the project
Test APIs or frontend
Start building new features on top of it