# Quick Start Guide

## Prerequisites
- PHP 8.0+
- MySQL 8.0+ (or PostgreSQL)
- Node.js 16+ and npm
- Git
- Composer

## Backend Setup (5 minutes)

### Step 1: Install PHP Dependencies
```bash
cd backend
composer install
```

### Step 2: Configure Database
```bash
# Copy environment file
cp .env.example .env

# Edit .env with your database credentials
# Database name: teacher_app
# Username: root (or your username)
# Password: your_password
```

### Step 3: Create Database
```bash
# MySQL
mysql -u root -p -e "CREATE DATABASE teacher_app;"
mysql -u root -p teacher_app < ../database/schema.sql

# Or PostgreSQL
createdb teacher_app
psql teacher_app < ../database/schema.sql
```

### Step 4: Generate JWT Secret
```bash
# Edit .env and set a strong JWT_SECRET
JWT_SECRET = $(openssl rand -base64 32)
```

### Step 5: Start Backend Server
```bash
php spark serve --port 8000
```

✅ Backend running at: http://localhost:8000

## Frontend Setup (3 minutes)

### Step 1: Install Dependencies
```bash
cd ../frontend
npm install
```

### Step 2: Start Development Server
```bash
npm start
```

✅ Frontend running at: http://localhost:3000

## Test the Application

### 1. Register a New Account
- Go to http://localhost:3000/register
- Fill in details: email, first name, last name, password
- Click "Register"

### 2. Login
- Click "Login"
- Use registered email and password
- You'll get a JWT token automatically

### 3. Add Teachers
- Click "Add New Teacher"
- Fill in complete teacher details
- Teacher is added to database

### 4. View Teachers
- See all teachers in the data table
- Each teacher shows: name, email, university, subject, gender, year joined, phone

## API Testing with cURL

### Register User
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "password": "password123"
  }'
```

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

### Get All Teachers
```bash
curl -X GET http://localhost:8000/api/teachers \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### Create Teacher
```bash
curl -X POST http://localhost:8000/api/teachers \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "email": "teacher@example.com",
    "first_name": "Jane",
    "last_name": "Smith",
    "password": "password123",
    "university_name": "MIT",
    "gender": "Female",
    "year_joined": 2020,
    "subject": "Computer Science",
    "phone": "1234567890"
  }'
```

## Troubleshooting

### Backend won't start
```bash
# Check PHP version
php -v

# Check if port 8000 is available
lsof -i :8000

# Try different port
php spark serve --port 8001
```

### Database connection failed
```bash
# Check MySQL is running
# macOS: brew services list
# Linux: sudo systemctl status mysql

# Verify credentials in .env file
# Test connection: mysql -u root -p
```

### Frontend API errors
```bash
# Check backend is running
curl http://localhost:8000

# Check browser console for CORS errors
# Verify CORS configuration in backend
```

### No token in localStorage
```bash
# Check if login was successful
# Look at Network tab in browser DevTools
# Check if response contains "token" field
```

## Database Backup

### Export Database
```bash
mysqldump -u root -p teacher_app > backup.sql
```

### Import Database
```bash
mysql -u root -p teacher_app < backup.sql
```

## Production Deployment

### Security Checklist
- [ ] Change JWT_SECRET to a strong random value
- [ ] Set CI_ENVIRONMENT = production
- [ ] Enable HTTPS
- [ ] Configure CORS for your domain only
- [ ] Use environment-specific .env files
- [ ] Set strong database passwords
- [ ] Regular database backups

## Support & Documentation

- Full README: See README.md
- CodeIgniter Docs: https://codeigniter.com/user_guide/
- React Docs: https://react.dev
- JWT: https://jwt.io

---

**Ready? Start with: `php spark serve --port 8000` then `npm start` in frontend**
