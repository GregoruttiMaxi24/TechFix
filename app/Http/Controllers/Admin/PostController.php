<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Mostrar todas las publicaciones.
     */
    public function index(): View
    {
        $posts = Post::with('categories')->orderByDesc('created_at')->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Mostrar el formulario de creación.
     */
    public function create(): View
    {
        return view('admin.posts.create', [
            'categories' => Category::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Validar y guardar una publicación nueva.
     */
    public function store(PostRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $categoryIds = $validated['categories'] ?? [];
        unset($validated['categories']);

        if ($request->hasFile('imagen')) {
            $validated['imagen'] = $request->file('imagen')->store('posts', 'public');
        }

        $validated['publicado'] = $request->boolean('publicado');
        $validated['fecha_publicacion'] = $validated['fecha_publicacion'] ?? today();
        $validated['user_id'] = auth()->id();

        $post = Post::create($validated);
        $post->categories()->sync($categoryIds);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'La publicación se creó correctamente.');
    }


    /**
     * Mostrar el formulario de edición.
     */
    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post->load('categories'),
            'categories' => Category::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Validar y actualizar una publicación existente.
     */
    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $validated = $request->validated();
        $categoryIds = $validated['categories'] ?? [];
        unset($validated['categories']);

        if ($request->hasFile('imagen')) {
            if ($post->imagen) {
                Storage::disk('public')->delete($post->imagen);
            }

            $validated['imagen'] = $request->file('imagen')->store('posts', 'public');
        }

        $validated['publicado'] = $request->boolean('publicado');

        $post->update($validated);
        $post->categories()->sync($categoryIds);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'La publicación se actualizó correctamente.');
    }

    /**
     * Eliminar una publicación.
     */
    public function destroy(Post $post): RedirectResponse
    {
        if ($post->imagen) {
            Storage::disk('public')->delete($post->imagen);
        }

        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'La publicación se eliminó correctamente.');
    }
}
