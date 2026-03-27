Setup Script

This script checks if your system has all required tools and then installs everything needed for the project.

What it does
Checks if PHP, Composer, Node.js, and npm are installed
If anything is missing, it stops and shows an error
Installs backend dependencies using Composer
Installs frontend dependencies using npm
After running the script

You still need to do these steps manually:

Set your database details in backend/.env
Start backend:
cd backend
php spark serve
Start frontend:
cd frontend
npm start