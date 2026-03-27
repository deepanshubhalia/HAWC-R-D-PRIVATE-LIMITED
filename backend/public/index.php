<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Load database configuration
$db_host = 'localhost';
$db_name = 'teacher_app';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Database connection failed']);
    exit;
}

// JWT Secret
$jwt_secret = 'your-super-secret-jwt-key-change-this-in-production-12345678';

// Helper functions
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($data) {
    $padding = 4 - (strlen($data) % 4);
    $data .= str_repeat('=', $padding);
    return base64_decode(strtr($data, '-_', '+/'));
}

function createJWT($payload, $secret) {
    $header = base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
    $payload['iat'] = time();
    $payload['exp'] = time() + 3600;
    $payload_encoded = base64UrlEncode(json_encode($payload));
    $signature = base64UrlEncode(hash_hmac('sha256', "$header.$payload_encoded", $secret, true));
    return "$header.$payload_encoded.$signature";
}

function verifyJWT($token, $secret) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }
    
    list($header, $payload, $signature) = $parts;
    $expected_signature = base64UrlEncode(hash_hmac('sha256', "$header.$payload", $secret, true));
    
    if ($signature !== $expected_signature) {
        return null;
    }
    
    $decoded = json_decode(base64UrlDecode($payload), true);
    
    if ($decoded['exp'] < time()) {
        return null;
    }
    
    return $decoded;
}

function getToken() {
    $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/Bearer\s+(.*)/', $auth_header, $matches)) {
        return $matches[1];
    }
    return null;
}

function getJsonInput() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

// Routing
$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_uri = str_replace('/uim/backend/public', '', $request_uri);

// Remove trailing slash
$request_uri = rtrim($request_uri, '/') ?: '/';

// Route matching
if ($request_uri === '/' || $request_uri === '') {
    echo json_encode([
        'message' => 'Teacher Management System API',
        'version' => '1.0.0',
        'status' => 'running'
    ]);
    exit;
}

// POST: Register
if ($request_uri === '/api/auth/register' && $request_method === 'POST') {
    $input = getJsonInput();
    
    $email = $input['email'] ?? null;
    $first_name = $input['first_name'] ?? null;
    $last_name = $input['last_name'] ?? null;
    $password = $input['password'] ?? null;
    
    if (!$email || !$first_name || !$last_name || !$password) {
        http_response_code(422);
        echo json_encode(['message' => 'Missing required fields']);
        exit;
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare('SELECT id FROM auth_user WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        http_response_code(422);
        echo json_encode(['message' => 'Email already exists']);
        exit;
    }
    
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    try {
        $stmt = $pdo->prepare('INSERT INTO auth_user (email, first_name, last_name, password, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$email, $first_name, $last_name, $hashed_password]);
        $user_id = $pdo->lastInsertId();
        
        http_response_code(201);
        echo json_encode([
            'message' => 'User registered successfully',
            'user_id' => $user_id
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Registration failed']);
    }
    exit;
}

// POST: Login
if ($request_uri === '/api/auth/login' && $request_method === 'POST') {
    $input = getJsonInput();
    
    $email = $input['email'] ?? null;
    $password = $input['password'] ?? null;
    
    if (!$email || !$password) {
        http_response_code(422);
        echo json_encode(['message' => 'Missing email or password']);
        exit;
    }
    
    $stmt = $pdo->prepare('SELECT id, email, first_name, last_name, password FROM auth_user WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid email or password']);
        exit;
    }
    
    $token = createJWT([
        'user_id' => $user['id'],
        'email' => $user['email'],
        'first_name' => $user['first_name'],
        'last_name' => $user['last_name']
    ], $jwt_secret);
    
    echo json_encode([
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name']
        ]
    ]);
    exit;
}

// GET: Profile
if ($request_uri === '/api/auth/profile' && $request_method === 'GET') {
    $token = getToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['message' => 'No token provided']);
        exit;
    }
    
    $decoded = verifyJWT($token, $jwt_secret);
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid token']);
        exit;
    }
    
    echo json_encode([
        'message' => 'Profile retrieved successfully',
        'user' => $decoded
    ]);
    exit;
}

// POST: Create Teacher
if ($request_uri === '/api/teachers' && $request_method === 'POST') {
    $token = getToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['message' => 'No token provided']);
        exit;
    }
    
    $decoded = verifyJWT($token, $jwt_secret);
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid token']);
        exit;
    }
    
    $input = getJsonInput();
    
    $email = $input['email'] ?? null;
    $first_name = $input['first_name'] ?? null;
    $last_name = $input['last_name'] ?? null;
    $password = $input['password'] ?? null;
    $university_name = $input['university_name'] ?? null;
    $gender = $input['gender'] ?? null;
    $year_joined = $input['year_joined'] ?? null;
    $subject = $input['subject'] ?? null;
    $phone = $input['phone'] ?? null;
    
    if (!$email || !$first_name || !$last_name || !$password || !$university_name || !$gender || !$year_joined || !$subject || !$phone) {
        http_response_code(422);
        echo json_encode(['message' => 'Missing required fields']);
        exit;
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare('SELECT id FROM auth_user WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        http_response_code(422);
        echo json_encode(['message' => 'Email already exists']);
        exit;
    }
    
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    try {
        $pdo->beginTransaction();
        
        // Insert user
        $stmt = $pdo->prepare('INSERT INTO auth_user (email, first_name, last_name, password, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$email, $first_name, $last_name, $hashed_password]);
        $user_id = $pdo->lastInsertId();
        
        // Insert teacher
        $stmt = $pdo->prepare('INSERT INTO teachers (user_id, university_name, gender, year_joined, subject, phone, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$user_id, $university_name, $gender, $year_joined, $subject, $phone]);
        $teacher_id = $pdo->lastInsertId();
        
        $pdo->commit();
        
        http_response_code(201);
        echo json_encode([
            'message' => 'Teacher created successfully',
            'teacher_id' => $teacher_id,
            'user_id' => $user_id
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['message' => 'Failed to create teacher']);
    }
    exit;
}

// GET: Get all teachers
if ($request_uri === '/api/teachers' && $request_method === 'GET') {
    $token = getToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['message' => 'No token provided']);
        exit;
    }
    
    $decoded = verifyJWT($token, $jwt_secret);
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid token']);
        exit;
    }
    
    $stmt = $pdo->query('SELECT t.*, u.email, u.first_name, u.last_name FROM teachers t JOIN auth_user u ON t.user_id = u.id');
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'message' => 'Teachers retrieved successfully',
        'count' => count($teachers),
        'data' => $teachers
    ]);
    exit;
}

// GET: Get teacher by ID
if (preg_match('#^/api/teachers/(\d+)$#', $request_uri, $matches) && $request_method === 'GET') {
    $token = getToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['message' => 'No token provided']);
        exit;
    }
    
    $decoded = verifyJWT($token, $jwt_secret);
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid token']);
        exit;
    }
    
    $teacher_id = $matches[1];
    $stmt = $pdo->prepare('SELECT t.*, u.email, u.first_name, u.last_name FROM teachers t JOIN auth_user u ON t.user_id = u.id WHERE t.id = ?');
    $stmt->execute([$teacher_id]);
    $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$teacher) {
        http_response_code(404);
        echo json_encode(['message' => 'Teacher not found']);
        exit;
    }
    
    echo json_encode([
        'message' => 'Teacher retrieved successfully',
        'data' => $teacher
    ]);
    exit;
}

// PUT: Update teacher
if (preg_match('#^/api/teachers/(\d+)$#', $request_uri, $matches) && $request_method === 'PUT') {
    $token = getToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['message' => 'No token provided']);
        exit;
    }
    
    $decoded = verifyJWT($token, $jwt_secret);
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid token']);
        exit;
    }
    
    $teacher_id = $matches[1];
    $input = getJsonInput();
    
    $update_fields = [];
    $update_values = [];
    
    if (isset($input['university_name'])) {
        $update_fields[] = 'university_name = ?';
        $update_values[] = $input['university_name'];
    }
    if (isset($input['gender'])) {
        $update_fields[] = 'gender = ?';
        $update_values[] = $input['gender'];
    }
    if (isset($input['year_joined'])) {
        $update_fields[] = 'year_joined = ?';
        $update_values[] = $input['year_joined'];
    }
    if (isset($input['subject'])) {
        $update_fields[] = 'subject = ?';
        $update_values[] = $input['subject'];
    }
    if (isset($input['phone'])) {
        $update_fields[] = 'phone = ?';
        $update_values[] = $input['phone'];
    }
    
    if (empty($update_fields)) {
        http_response_code(400);
        echo json_encode(['message' => 'No fields to update']);
        exit;
    }
    
    $update_values[] = $teacher_id;
    $sql = 'UPDATE teachers SET ' . implode(', ', $update_fields) . ' WHERE id = ?';
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($update_values);
        
        $stmt = $pdo->prepare('SELECT t.*, u.email, u.first_name, u.last_name FROM teachers t JOIN auth_user u ON t.user_id = u.id WHERE t.id = ?');
        $stmt->execute([$teacher_id]);
        $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'message' => 'Teacher updated successfully',
            'data' => $teacher
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Update failed']);
    }
    exit;
}

// DELETE: Delete teacher
if (preg_match('#^/api/teachers/(\d+)$#', $request_uri, $matches) && $request_method === 'DELETE') {
    $token = getToken();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['message' => 'No token provided']);
        exit;
    }
    
    $decoded = verifyJWT($token, $jwt_secret);
    if (!$decoded) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid token']);
        exit;
    }
    
    $teacher_id = $matches[1];
    
    try {
        $pdo->beginTransaction();
        
        // Get user_id
        $stmt = $pdo->prepare('SELECT user_id FROM teachers WHERE id = ?');
        $stmt->execute([$teacher_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            $pdo->rollBack();
            http_response_code(404);
            echo json_encode(['message' => 'Teacher not found']);
            exit;
        }
        
        $user_id = $result['user_id'];
        
        // Delete teacher
        $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = ?');
        $stmt->execute([$teacher_id]);
        
        // Delete user
        $stmt = $pdo->prepare('DELETE FROM auth_user WHERE id = ?');
        $stmt->execute([$user_id]);
        
        $pdo->commit();
        
        echo json_encode(['message' => 'Teacher deleted successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['message' => 'Deletion failed']);
    }
    exit;
}

// 404
http_response_code(404);
echo json_encode(['message' => 'Endpoint not found']);
