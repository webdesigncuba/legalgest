<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreateUserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new \App\Models\UserModel();
        $userModel->insert([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
            'role'     => 'admin'
        ]);

        $userModel->insert([
            'name'     => 'Lawyer User',
            'email'    => 'lawyer@example.com',
            'password' => password_hash('lawyer123', PASSWORD_BCRYPT),
            'role'     => 'lawyer'
        ]);

        $userModel->insert([
            'name'     => 'Client User',
            'email'    => 'client@example.com',
            'password' => password_hash('client123', PASSWORD_BCRYPT),
            'role'     => 'client'
        ]);
    }
}
