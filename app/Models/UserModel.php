<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id_user';
    protected $allowedFields = ['nama', 'email', 'password', 'no_telp', 'role'];
    protected $useTimestamps  = true;

    protected $validationRules = [
        'nama'     => 'required|min_length[2]|max_length[100]',
        'email'    => 'required|valid_email|max_length[100]|is_unique[users.email]',
        'password' => 'required|min_length[6]',
        'no_telp'  => 'permit_empty|max_length[20]',
    ];

    protected $validationMessages = [
        'email' => ['is_unique' => 'This email is already registered, please use a different one.'],
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}
