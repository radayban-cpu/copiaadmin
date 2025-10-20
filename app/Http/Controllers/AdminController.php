<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Es una buena práctica importar el modelo User que usaremos en el futuro

class AdminController extends Controller
{
    /**
     * Muestra el dashboard principal del administrador.
     */
    public function dashboard()
    {
        // En el futuro, aquí puedes pasar datos a la vista, como:
        // $totalUsers = User::count();
        // $totalAnimes = Anime::count();
        // return view('admin.dashboard', compact('totalUsers', 'totalAnimes'));
        
        return view('admin.dashboard');
    }

    /**
     * Muestra la página para gestionar usuarios.
     */
    public function users()
    {
        // Aquí obtendremos todos los usuarios para mostrarlos en una tabla.
        $users = User::all(); // Obtiene todos los usuarios de la base de datos
        
        return view('admin.users', compact('users')); // Pasa la variable 'users' a la vista
    }
}