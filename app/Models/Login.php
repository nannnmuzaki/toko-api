<?php

namespace App\Models;

use CodeIgniter\Model;

class Login extends Model
{
    protected $table = "member_token";

    protected $allowedFields = ['member_id', 'auth_key'];
}