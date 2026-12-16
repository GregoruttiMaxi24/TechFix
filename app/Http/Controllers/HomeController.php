<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Muestra la página de inicio con los servicios y los últimos artículos.
     */
    public function index(): View
    {
        $services = Service::where('activo', true)->orderBy('precio')->get();

        $posts = Post::with('categories')
            ->where('publicado', true)
            ->where(function ($query) {
                $query->whereNull('fecha_publicacion')
                    ->orWhere('fecha_publicacion', '<=', now());
            })
            ->orderByDesc('fecha_publicacion')
            ->limit(3)
            ->get();


        return view('home', [
            'services' => $services,
            'posts' => $posts,
        ]);
    }
}
