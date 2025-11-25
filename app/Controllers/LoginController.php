<?php

namespace App\Controllers;

use App\Models\Member;
use App\Models\Login;

class LoginController extends RestfulController
{
    public function login()
    {
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $memberModel = new Member();
        $member = $memberModel->where('email', $email)->first();

        if (!$member || !password_verify($password, $member['password'])) {
            return $this->responseHasil(401, false, 'Email atau password salah');
        }

        // Generate auth key
        $authKey = bin2hex(random_bytes(16));

        // Save token
        $loginModel = new Login();
        $loginModel->save([
            'member_id' => $member['id'],
            'auth_key'  => $authKey
        ]);

        return $this->responseHasil(200, true, [
            'auth_key' => $authKey,
            'member'   => [
                'id'    => $member['id'],
                'nama'  => $member['nama'],
                'email' => $member['email']
            ]
        ]);
    }
}