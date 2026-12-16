<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    /**
     * Muestra las publicaciones disponibles en el blog.
     */
    public function index(): View
    {
        $posts = Post::with('categories')
            ->where('publicado', true)
            ->where(function ($query) {
                $query->whereNull('fecha_publicacion')
                    ->orWhere('fecha_publicacion', '<=', now());
            })
            ->orderByDesc('fecha_publicacion')
            ->paginate(6);

        return view('blog.index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Muestra el detalle de una publicación.
     */
    public function show(Post $post): View
    {
        abort_unless(
            $post->publicado &&
            ($post->fecha_publicacion === null ||
                $post->fecha_publicacion->lte(now())),
            404
        );

        return view('blog.show', [
            'post' => $post,
        ]);
    }
}