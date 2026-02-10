<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\MakeLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(MakeLoginRequest $request)
    {

        if($request->attempt()){
            return to_route('dashboard');
        }

        // Essa opção retorna a página de erro 403
        // abort_unless($user, 403);
        
        // dd($user);

        return back()->with(['messagem' => 'não encontrado']);
    }
}
