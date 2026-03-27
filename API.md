# API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer <JWT_TOKEN>
```

---

## Public Endpoints

### 1. Register User
Create a new user account.

**Endpoint**: `POST /auth/register`

**Headers**:
```
Content-Type: application/json
```

**Request Body**:
```json
{
  "email": "user@example.com",
  "first_name": "John",
  "last_name": "Doe",
  "password": "password123"
}
```

**Success Response** (201 Created):
```json
{
  "message": "User registered successfully",
  "user_id": 1
}
```

**Error Responses**:
- 422 Unprocessable Entity: Validation failed
- 500 Internal Server Error: Registration failed

---

### 2. Login User
Authenticate and get JWT token.

**Endpoint**: `POST /auth/login`

**Headers**:
```
Content-Type: application/json
```

**Request Body**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Success Response** (200 OK):
```json
{
  "message": "Login successful",
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

**Error Responses**:
- 401 Unauthorized: Invalid email or password
- 422 Unprocessable Entity: Validation failed

---

## Protected Endpoints

### 3. Get User Profile
Get authenticated user information.

**Endpoint**: `GET /auth/profile`

**Headers**:
```
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
```

**Success Response** (200 OK):
```json
{
  "message": "Profile retrieved successfully",
  "user": {
    "user_id": 1,
    "email": "user@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "iat": 1234567890,
    "exp": 1234571490
  }
}
```

**Error Responses**:
- 401 Unauthorized: No token or invalid token

---

### 4. Create Teacher
Create a new teacher with user data (creates both auth_user and teachers records).

**Endpoint**: `POST /teachers`

**Headers**:
```
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
```

**Request Body**:
```json
{
  "email": "teacher@example.com",
  "first_name": "Jane",
  "last_name": "Smith",
  "password": "password123",
  "university_name": "Stanford University",
  "gender": "Female",
  "year_joined": 2020,
  "subject": "Physics",
  "phone": "9876543210"
}
```

**Success Response** (201 Created):
```json
{
  "message": "Teacher created successfully",
  "teacher_id": 5,
  "user_id": 2
}
```

**Error Responses**:
- 401 Unauthorized: Invalid token
- 422 Unprocessable Entity: Validation failed (duplicate email, etc.)
- 500 Internal Server Error: Database error

---

### 5. Get All Teachers
Retrieve list of all teachers with user information.

**Endpoint**: `GET /teachers`

**Headers**:
```
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
```

**Query Parameters**: None

**Success Response** (200 OK):
```json
{
  "message": "Teachers retrieved successfully",
  "count": 2,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "university_name": "MIT",
      "gender": "Male",
      "year_joined": 2020,
      "subject": "Mathematics",
      "phone": "1234567890",
      "created_at": "2024-01-15 10:30:00",
      "updated_at": "2024-01-15 10:30:00",
      "email": "john.doe@example.com",
      "first_name": "John",
      "last_name": "Doe"
    },
    {
      "id": 2,
      "user_id": 2,
      "university_name": "Stanford",
      "gender": "Female",
      "year_joined": 2019,
      "subject": "Physics",
      "phone": "0987654321",
      "created_at": "2024-01-14 09:15:00",
      "updated_at": "2024-01-14 09:15:00",
      "email": "jane.smith@example.com",
      "first_name": "Jane",
      "last_name": "Smith"
    }
  ]
}
```

**Error Responses**:
- 401 Unauthorized: Invalid token

---

### 6. Get Teacher by ID
Retrieve specific teacher information.

**Endpoint**: `GET /teachers/{id}`

**Headers**:
```
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
```

**URL Parameters**:
- `id` (integer, required): Teacher ID

**Success Response** (200 OK):
```json
{
  "message": "Teacher retrieved successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "university_name": "MIT",
    "gender": "Male",
    "year_joined": 2020,
    "subject": "Mathematics",
    "phone": "1234567890",
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00",
    "email": "john.doe@example.com",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

**Error Responses**:
- 401 Unauthorized: Invalid token
- 404 Not Found: Teacher not found

---

### 7. Update Teacher
Update teacher information.

**Endpoint**: `PUT /teachers/{id}`

**Headers**:
```
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
```

**URL Parameters**:
- `id` (integer, required): Teacher ID

**Request Body** (all fields optional):
```json
{
  "university_name": "Harvard University",
  "gender": "Male",
  "year_joined": 2021,
  "subject": "Computer Science",
  "phone": "5555555555"
}
```

**Success Response** (200 OK):
```json
{
  "message": "Teacher updated successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "university_name": "Harvard University",
    "gender": "Male",
    "year_joined": 2021,
    "subject": "Computer Science",
    "phone": "5555555555",
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 11:45:00",
    "email": "john.doe@example.com",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

**Error Responses**:
- 401 Unauthorized: Invalid token
- 404 Not Found: Teacher not found
- 500 Internal Server Error: Update failed

---

### 8. Delete Teacher
Delete a teacher and associated user.

**Endpoint**: `DELETE /teachers/{id}`

**Headers**:
```
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
```

**URL Parameters**:
- `id` (integer, required): Teacher ID

**Success Response** (200 OK):
```json
{
  "message": "Teacher deleted successfully"
}
```

**Error Responses**:
- 401 Unauthorized: Invalid token
- 404 Not Found: Teacher not found
- 500 Internal Server Error: Deletion failed

---

## Error Response Format

All error responses follow this format:

```json
{
  "message": "Error description",
  "errors": {
    "field_name": "Error message for this field"
  }
}
```

**HTTP Status Codes**:
- `200 OK`: Successful GET, PUT request
- `201 Created`: Successful POST request
- `400 Bad Request`: Invalid request format
- `401 Unauthorized`: Missing or invalid authentication token
- `404 Not Found`: Resource not found
- `422 Unprocessable Entity`: Validation error
- `500 Internal Server Error`: Server error

---

## Testing with cURL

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
    "email": "newteacher@example.com",
    "first_name": "Jane",
    "last_name": "Smith",
    "password": "password123",
    "university_name": "Stanford",
    "gender": "Female",
    "year_joined": 2020,
    "subject": "Physics",
    "phone": "9876543210"
  }'
```

### Update Teacher
```bash
curl -X PUT http://localhost:8000/api/teachers/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "subject": "Advanced Physics",
    "university_name": "MIT"
  }'
```

### Delete Teacher
```bash
curl -X DELETE http://localhost:8000/api/teachers/1 \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

---

## Rate Limiting
Currently not implemented. Consider adding rate limiting for production.

## Pagination
Currently not implemented. All teachers returned in single list.

## Versioning
API is v1 (base structure ready for /api/v2 in future).
