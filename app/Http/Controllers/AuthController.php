<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {

    public function login(Request $request) {
        $credentials = $request->only(['email', 'password']);

        $token = Auth::attempt($credentials);

        if (!$token) {
            return $this->error([], "Invalid Credentials", 401);
        }

        return $this->success([
                    'token' => $token,
                    'type'  => 'Bearer'
        ]);
    }
}
