<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;

/**
 * 
 * @property-read string $name
 * @property-read string $email
 * @property-read string $password
 */
class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $register)
    {
        if($register->tryToRegister()) {
            return to_route('dashboard');
        }

        return back()->with(['messagem' => 'Não deu certo']);
    }
}
