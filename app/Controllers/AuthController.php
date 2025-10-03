<?php

namespace App\Controllers;


use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;

class AuthController extends ResourceController
{
    public function login(): ResponseInterface
    {
        $request = \Config\Services::request();
        $email = $request->getVar('email');
        $password = $request->getVar('password');
        
        $rule = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]',
        ];
        if(!$this->validate($rule)) {
           return $this->failValidationErrors($this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->failUnauthorized('Invalid email or password');
        }

        $key = getenv('JWT_SECRET')?:'3f8a9c7e2d1b4e5f6a7d8c9b0a1e2f3d4c5b6a7e8f9d0c1b2a3d4e5f6a7b8c90';
        $payload = [
            'iss' => 'legalgest',
            'aud' => 'users',
            'iat' => time(),
            'exp' => time() + 3600, // 1 hora
            'data' => [
                'id'    => $user['id'],
                'email' => $user['email'],
                'role'  => $user['role']
            ]
        ];

        $token = JWT::encode($payload, $key, 'HS256');  

        return $this->respond([
            'access_token' => $token,
            'user' => [
                'id'    => $user['id'],
                'email' => $user['email'],
                'role'  => $user['role']
            ]
        ]);

    }
}
