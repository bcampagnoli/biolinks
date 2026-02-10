<?php

namespace App\Http\Controllers;

use App\Models\User;

class welcomeController
{
    public function __invoke(){

        // dd(User::factory()->count(100)->create()); // Vai criar 100 usuários com dados ficticios

        return view('welcome');
    }
}
