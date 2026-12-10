<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {

        $usuarios = User::where('age', '>=', 30);

        return view('users.index', compact('usuarios'));

    }

    public function create()
    {

        // creamos el usuario María utilizando el modelo

        $usuario = new User();
        $usuario->name = 'Andreu Salvador';
        $usuario->email = 'andreusalvadorgranell@gmail.com.com';
        $usuario->password = Hash::make('111222');
        $usuario->age = 30;
        $usuario->address = 'Calle La Barraca';
        $usuario->zipCode = 46530;
        $usuario->save();

        // redirigimos a la vista de listado de usuarios

        return redirect()->route('user.index');
    }

    public function filter()
    {
        $usuarios = User::where('age', '>=', 30)

            ->get();
        return view('users.index', compact('usuarios'));
    }

    public function usersWithResources()
    {
        $usuarios = User::with('recursos')
            ->has('recursos')
            ->get();

        return view('users.withResources', compact('usuarios'));
    }



}
