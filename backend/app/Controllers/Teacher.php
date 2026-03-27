<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AuthUserModel;
use App\Models\TeacherModel;
use App\Libraries\JWT;

class Teacher extends ResourceController
{
    protected $format = 'json';

    public function create()
    {
        if (!$this->isAuthenticated()) {
            return $this->fail('Unauthorized', 401);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => 'required|valid_email|is_unique[auth_user.email]',
            'first_name' => 'required|string|max_length[100]',
            'last_name' => 'required|string|max_length[100]',
            'password' => 'required|min_length[6]',
            'university_name' => 'required|string|max_length[255]',
            'gender' => 'required|in_list[Male,Female,Other]',
            'year_joined' => 'required|numeric',
            'subject' => 'required|string|max_length[100]',
            'phone' => 'required|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->fail($validation->getErrors(), 422);
        }

        $userModel = new AuthUserModel();
        $teacherModel = new TeacherModel();

        // Create user
        $userData = [
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'password' => $userModel->hashPassword($this->request->getPost('password'))
        ];

        if (!$userModel->insert($userData)) {
            return $this->fail('Failed to create user', 500);
        }

        $userId = $userModel->insertID();

        // Create teacher
        $teacherData = [
            'user_id' => $userId,
            'university_name' => $this->request->getPost('university_name'),
            'gender' => $this->request->getPost('gender'),
            'year_joined' => $this->request->getPost('year_joined'),
            'subject' => $this->request->getPost('subject'),
            'phone' => $this->request->getPost('phone')
        ];

        if (!$teacherModel->insert($teacherData)) {
            $userModel->delete($userId);
            return $this->fail('Failed to create teacher', 500);
        }

        return $this->respondCreated([
            'message' => 'Teacher created successfully',
            'teacher_id' => $teacherModel->insertID(),
            'user_id' => $userId
        ]);
    }

    public function index()
    {
        if (!$this->isAuthenticated()) {
            return $this->fail('Unauthorized', 401);
        }

        $teacherModel = new TeacherModel();
        $teachers = $teacherModel->getAllTeachersWithUsers();

        return $this->respond([
            'message' => 'Teachers retrieved successfully',
            'count' => count($teachers),
            'data' => $teachers
        ]);
    }

    public function show($id = null)
    {
        if (!$this->isAuthenticated()) {
            return $this->fail('Unauthorized', 401);
        }

        $teacherModel = new TeacherModel();
        $teacher = $teacherModel->getTeacherWithUser($id);

        if (!$teacher) {
            return $this->fail('Teacher not found', 404);
        }

        return $this->respond([
            'message' => 'Teacher retrieved successfully',
            'data' => $teacher
        ]);
    }

    public function update($id = null)
    {
        if (!$this->isAuthenticated()) {
            return $this->fail('Unauthorized', 401);
        }

        $teacherModel = new TeacherModel();
        $teacher = $teacherModel->find($id);

        if (!$teacher) {
            return $this->fail('Teacher not found', 404);
        }

        $data = [];
        if ($this->request->getPost('university_name')) {
            $data['university_name'] = $this->request->getPost('university_name');
        }
        if ($this->request->getPost('gender')) {
            $data['gender'] = $this->request->getPost('gender');
        }
        if ($this->request->getPost('year_joined')) {
            $data['year_joined'] = $this->request->getPost('year_joined');
        }
        if ($this->request->getPost('subject')) {
            $data['subject'] = $this->request->getPost('subject');
        }
        if ($this->request->getPost('phone')) {
            $data['phone'] = $this->request->getPost('phone');
        }

        if ($teacherModel->update($id, $data)) {
            return $this->respond([
                'message' => 'Teacher updated successfully',
                'data' => $teacherModel->getTeacherWithUser($id)
            ]);
        }

        return $this->fail('Update failed', 500);
    }

    public function delete($id = null)
    {
        if (!$this->isAuthenticated()) {
            return $this->fail('Unauthorized', 401);
        }

        $teacherModel = new TeacherModel();
        $userModel = new AuthUserModel();
        $teacher = $teacherModel->find($id);

        if (!$teacher) {
            return $this->fail('Teacher not found', 404);
        }

        $teacherModel->delete($id);
        $userModel->delete($teacher->user_id);

        return $this->respond([
            'message' => 'Teacher deleted successfully'
        ]);
    }

    private function isAuthenticated()
    {
        $authHeader = $this->request->getHeader('Authorization');

        if (!$authHeader) {
            return false;
        }

        $parts = explode(' ', $authHeader->getValue());
        if (count($parts) !== 2 || $parts[0] !== 'Bearer') {
            return false;
        }

        $jwt = new JWT();
        $decoded = $jwt->decode($parts[1]);

        return $decoded !== null;
    }
}
