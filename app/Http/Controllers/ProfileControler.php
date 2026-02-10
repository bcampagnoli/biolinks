<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class ProfileControler extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index()
    {
        return view('profile',[
            'user' => auth()->user(),
        ]);
    }

    public function update(ProfileRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var UploadedFile $file */
        $data = $request->validated();

        if ($file = $request->photo) {
            $data['photo'] = $file->store('photos','public'); // por padrão, ele salva a imagem num diretório privado. Temos que passar o public como parâmetro. Essa config pode ser feita dentro dos arquivos .env
        }
        

        $user->fill($data)->save();

        return back()
            ->with('messagem','Perfil atualizado com sucesso!');
    }
}
