<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AuthUserModel;
use App\Libraries\JWT;

class Auth extends ResourceController
{
    protected $modelName = 'App\Models\AuthUserModel';
    protected $format = 'json';

    public function register()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => 'required|valid_email|is_unique[auth_user.email]',
            'first_name' => 'required|string|max_length[100]',
            'last_name' => 'required|string|max_length[100]',
            'password' => 'required|min_length[6]|max_length[255]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->fail($validation->getErrors(), 422);
        }

        $userModel = new AuthUserModel();
        $data = [
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'password' => $userModel->hashPassword($this->request->getPost('password'))
        ];

        if ($userModel->insert($data)) {
            $userId = $userModel->insertID();
            return $this->respondCreated([
                'message' => 'User registered successfully',
                'user_id' => $userId
            ]);
        }

        return $this->fail('Registration failed', 500);
    }

    public function login()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->fail($validation->getErrors(), 422);
        }

        $userModel = new AuthUserModel();
        $user = $userModel->findByEmail($this->request->getPost('email'));

        if (!$user) {
            return $this->fail('Invalid email or password', 401);
        }

        if (!$userModel->verifyPassword($this->request->getPost('password'), $user->password)) {
            return $this->fail('Invalid email or password', 401);
        }

        $jwt = new JWT();
        $token = $jwt->encode([
            'user_id' => $user->id,
            'email' => $user->email,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name
        ]);

        return $this->respond([
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name
            ]
        ]);
    }

    public function profile()
    {
        $token = $this->getToken();

        if (!$token) {
            return $this->fail('No token provided', 401);
        }

        $jwt = new JWT();
        $decoded = $jwt->decode($token);

        if (!$decoded) {
            return $this->fail('Invalid token', 401);
        }

        return $this->respond([
            'message' => 'Profile retrieved successfully',
            'user' => $decoded
        ]);
    }

    private function getToken()
    {
        $authHeader = $this->request->getHeader('Authorization');

        if ($authHeader) {
            $parts = explode(' ', $authHeader->getValue());
            if (count($parts) === 2 && $parts[0] === 'Bearer') {
                return $parts[1];
            }
        }

        return null;
    }
}
