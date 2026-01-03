<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['username', 'email', 'password', 'created_at'];
    
    // Timestamps otomatis
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Cek apakah email sudah terdaftar
     */
    public function isEmailExists($email)
    {
        return $this->where('email', $email)->first() !== null;
    }

    /**
     * Cek apakah username sudah terdaftar
     */
    public function isUsernameExists($username)
    {
        return $this->where('username', $username)->first() !== null;
    }

    /**
     * Ambil user berdasarkan email
     */
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Registrasi user baru
     */
    public function registerUser($data)
    {
        // Hash password sebelum disimpan
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $this->insert($data);
    }
}