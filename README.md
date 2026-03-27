# Teacher Management System

A full-stack web application for managing teacher information with secure authentication and role-based access control.

## Features

- **User Authentication**: Register and login with email and password
- **Token-Based Authentication**: JWT (JSON Web Tokens) for API security
- **Teacher Management**: Create, read, update, and delete teacher records
- **Database Relationships**: One-to-one relationship between auth_user and teachers tables
- **Responsive UI**: Modern React interface with data tables
- **RESTful API**: CodeIgniter backend with clean API endpoints

## Tech Stack

### Backend
- **Framework**: CodeIgniter 4
- **Language**: PHP 8.0+
- **Database**: MySQL 8.0+ or PostgreSQL
- **Authentication**: JWT (Custom Implementation)

### Frontend
- **Library**: React 18
- **Routing**: React Router v6
- **HTTP Client**: Axios
- **Styling**: CSS3

## Project Structure

```
uim/
├── backend/                 # CodeIgniter API
│   ├── app/
│   │   ├── Controllers/    # API endpoints
│   │   ├── Models/         # Database models
│   │   ├── Libraries/      # JWT library
│   │   ├── Database/       # Migrations
│   │   └── Config/         # Configuration
│   ├── public/             # Entry point
│   ├── .env                # Environment variables
│   └── composer.json       # PHP dependencies
├── frontend/               # React application
│   ├── src/
│   │   ├── components/     # React components
│   │   ├── pages/          # Page components
│   │   ├── services/       # API services
│   │   └── App.js          # Main app component
│   ├── public/             # Static files
│   └── package.json        # Node dependencies
└── database/               # Database schema
    └── schema.sql          # SQL schema file
```

## Database Schema

### auth_user table
```sql
- id (Primary Key)
- email (Unique)
- first_name
- last_name
- password (Hashed)
- created_at
- updated_at
```

### teachers table
```sql
- id (Primary Key)
- user_id (Foreign Key → auth_user.id)
- university_name
- gender
- year_joined
- subject
- phone
- created_at
- updated_at
```

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register a new user
- `POST /api/auth/login` - Login and get JWT token
- `GET /api/auth/profile` - Get authenticated user profile

### Teachers (Protected Routes)
- `POST /api/teachers` - Create new teacher with user data
- `GET /api/teachers` - List all teachers
- `GET /api/teachers/{id}` - Get teacher by ID
- `PUT /api/teachers/{id}` - Update teacher
- `DELETE /api/teachers/{id}` - Delete teacher

## Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- Node.js 16+ and npm
- MySQL 8.0+ or PostgreSQL
- Git

### Backend Setup

1. **Navigate to backend directory**
```bash
cd backend
```

2. **Install dependencies**
```bash
composer install
```

3. **Configure environment**
```bash
cp .env.example .env
```
Edit `.env` and update database credentials:
```env
database.default.hostname = localhost
database.default.database = teacher_app
database.default.username = root
database.default.password = your_password
database.default.DBDriver = MySQLi
```

4. **Create database**
```bash
mysql -u root -p -e "CREATE DATABASE teacher_app;"
```

5. **Import schema**
```bash
mysql -u root -p teacher_app < ../database/schema.sql
```

Or run migrations:
```bash
php spark migrate
```

6. **Start the backend server**
```bash
php spark serve --port 8000
```

The API will be running at `http://localhost:8000`

### Frontend Setup

1. **Navigate to frontend directory**
```bash
cd frontend
```

2. **Install dependencies**
```bash
npm install
```

3. **Start development server**
```bash
npm start
```

The app will open at `http://localhost:3000`

## Usage Guide

### Registration
1. Navigate to Register page
2. Enter email, first name, last name, and password
3. Click "Register"
4. Redirect to Login page

### Login
1. Enter registered email and password
2. Click "Login"
3. JWT token is stored in localStorage
4. Redirect to Dashboard

### Dashboard
1. View list of all teachers with complete information
2. Click "Add New Teacher" to create a new teacher record
3. Fill in user details (creates auth_user) and teacher details (creates teacher record)
4. View, update, or delete teacher records
5. Click "Logout" to exit

## API Request Examples

### Register
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "teacher@example.com",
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
    "email": "teacher@example.com",
    "password": "password123"
  }'
```

### Create Teacher (Protected)
```bash
curl -X POST http://localhost:8000/api/teachers \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "email": "newteacher@example.com",
    "first_name": "Jane",
    "last_name": "Smith",
    "password": "password123",
    "university_name": "Stanford University",
    "gender": "Female",
    "year_joined": 2020,
    "subject": "Physics",
    "phone": "1234567890"
  }'
```

## Environment Variables

### Backend (.env)
```env
CI_ENVIRONMENT = development
app.baseUrl = http://localhost:8000
database.default.hostname = localhost
database.default.database = teacher_app
database.default.username = root
database.default.password = password
database.default.DBDriver = MySQLi
JWT_SECRET = your-super-secret-jwt-key-change-this-in-production
JWT_TIME_LIMIT = 3600
```

### Frontend (.env)
Create `.env` file in frontend root:
```env
REACT_APP_API_URL = http://localhost:8000/api
```

## Security Considerations

1. **JWT Secret**: Change `JWT_SECRET` in production environment
2. **HTTPS**: Always use HTTPS in production
3. **Password Hashing**: Passwords are hashed using bcrypt
4. **CORS**: Configure CORS for production domain
5. **Rate Limiting**: Consider implementing rate limiting
6. **Input Validation**: All inputs are validated on both client and server

## Troubleshooting

### Backend Issues

**Port 8000 already in use**
```bash
php spark serve --port 8001
```

**Database connection error**
- Check database credentials in `.env`
- Ensure MySQL service is running
- Verify database exists

**CORS Error**
- Add frontend URL to CORS configuration in `app/Config/Cors.php`

### Frontend Issues

**API not responding**
- Ensure backend is running on port 8000
- Check if token is stored in localStorage
- Verify Authorization header is sent with requests

**Login not working**
- Check if user exists in database
- Verify password is correct
- Check browser console for errors

## Future Enhancements

- [ ] Refresh token implementation
- [ ] Email verification
- [ ] Password reset functionality
- [ ] Admin dashboard with analytics
- [ ] Multiple role support
- [ ] File upload for documents
- [ ] Email notifications
- [ ] Export to PDF/Excel

## License

This project is licensed under the MIT License.

## Support

For issues or questions, please create an issue in the repository.
