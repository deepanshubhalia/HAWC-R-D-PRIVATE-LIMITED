<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return json_encode([
            'message' => 'Teacher Management System API',
            'version' => '1.0.0',
            'status' => 'running'
        ]);
    }
}
