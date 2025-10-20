<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Muestra la página de inicio (index.blade.php)
    public function index()
    {
        return view('index');
    }

    // Muestra los detalles de un anime
    public function animeDetails()
    {
        return view('anime-details');
    }

    // Muestra la página de visualización de un anime
    public function animeWatching()
    {
        return view('anime-watching');
    }

    // Muestra la página de categorías
    public function categories()
    {
        return view('categories');
    }

    // Muestra el blog
    public function blog()
    {
        return view('blog');
    }

    // Muestra los detalles de una entrada del blog
    public function blogDetails()
    {
        return view('blog-details');
    }

    // Muestra la página de inicio de sesión
    public function login()
    {
        return view('login');
    }

    // Muestra la página de registro
    public function signup()
    {
        return view('signup');
    }
    
    // Muestra el dashboard
    public function dashboard()
    {
        return view('dashboard');
    }
}