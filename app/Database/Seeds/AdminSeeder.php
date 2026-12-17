<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $userModel = new UserModel();
        $existing  = $userModel->where('username', 'admin@cinemi.id')->first();

        if ($existing) {
            if (($existing['role'] ?? '') !== 'admin') {
                $userModel->update($existing['id'], ['role' => 'admin']);
            }
            return;
        }

        $userModel->insert([
            'username' => 'admin@cinemi.id',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'     => 'admin',
        ]);
    }
}
