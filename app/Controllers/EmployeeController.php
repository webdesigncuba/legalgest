<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class EmployeeController extends ResourceController
{
    public function index()
    {
        $employees = new \App\Models\EmployeeModel();
        $employees->findAll();
        if(empty($employees)){
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'No employees found']);
        }
        return $this->response->setJSON($employees);
    }

    public function show($id = null)
    {
        $employee = new \App\Models\EmployeeModel();
        $employee = $employee->find($id);
        if(!$employee){
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'Employee not found']);
        }
        $employee['user'] = (new \App\Models\UserModel())->find($employee['user_id']);
        return $this->response->setJSON($employee);
    }

    public function create()
    {
        $request = \Config\Services::request();
        $data = [
            'name' => $request->getVar('name'),
            'email' => $request->getVar('email'),
            'password' => password_hash($request->getVar('password'), PASSWORD_BCRYPT),
            'cpf' => $request->getVar('cpf'),
            'phone' => $request->getVar('phone'),
            'position' => $request->getVar('position'),
            'role' => $request->getVar('role') ?? 'employee',
        ];
        $rule = [
            'name'     => 'required|min_length[3]|max_length[255]',
            'email'    => 'required|valid_email|is_unique[employees.email]',
            'position' => 'required|min_length[3]|max_length[255]',
            'password' => 'required|min_length[8]',
            'cpf'      => 'required|exact_length[11]|is_unique[employees.cpf]',
            'phone'    => 'required|min_length[10]|max_length[15]',
            'role'     => 'in_list[admin,receptionist,lawyer]'
        ];

        if(!$this->validate($rule)) {
           return $this->failValidationErrors($this->validator->getErrors());
        }

        $employee = new \App\Models\EmployeeModel();
        $user = new \App\Models\UserModel();

        $user->insert([
            'email' => $data['email'],
            'password' => $data['password'],
            'username' => $data['name'],
            'role' => $data['role']
        ]);

        $employee->insert([
            'user_id' => $user->getInsertID(),
            'name' => $data['name'],
            'email' => $data['email'],
            'cpf' => $data['cpf'],
            'phone' => $data['phone'],
            'position' => $data['position'],
         
        ]);
        return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
            ->setJSON(['message' => 'Employee created successfully']);
    }
}
