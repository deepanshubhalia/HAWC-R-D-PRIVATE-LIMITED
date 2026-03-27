<?php

namespace App\Models;

use CodeIgniter\Model;

class TeacherModel extends Model
{
    protected $table = 'teachers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['user_id', 'university_name', 'gender', 'year_joined', 'subject', 'phone', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTeacherWithUser($id)
    {
        return $this->select('teachers.*, auth_user.email, auth_user.first_name, auth_user.last_name')
                    ->join('auth_user', 'auth_user.id = teachers.user_id')
                    ->where('teachers.id', $id)
                    ->first();
    }

    public function getAllTeachersWithUsers()
    {
        return $this->select('teachers.*, auth_user.email, auth_user.first_name, auth_user.last_name')
                    ->join('auth_user', 'auth_user.id = teachers.user_id')
                    ->findAll();
    }
}
