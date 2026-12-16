<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PostRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        if (($slug === null || $slug === '') && is_string($this->input('titulo'))) {
            $slug = $this->input('titulo');
        }

        $this->merge([
            'slug' => is_string($slug) ? Str::slug($slug) : $slug,
        ]);
    }

    public function rules(): array
    {
        $post = $this->route('post');
        $dateRules = ['nullable', 'date'];
        $slugRule = Rule::unique('posts', 'slug');
        $existingDate = $post instanceof Post
            ? $post->fecha_publicacion?->toDateString()
            : null;

        $preservingExistingDate = $post instanceof Post
            && $this->input('fecha_publicacion') === $existingDate;

        if (! $preservingExistingDate) {
            $dateRules[] = 'after_or_equal:today';
        }

        if ($post instanceof Post) {
            $slugRule->ignore($post->id);
        }

        return [
            'titulo' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                $slugRule,
            ],
            'extracto' => ['required', 'string', 'max:500'],
            'contenido' => ['required', 'string'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'publicado' => ['nullable', 'boolean'],
            'fecha_publicacion' => $dateRules,
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', Rule::exists('categories', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser texto.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',
            'slug.unique' => 'Ya existe una publicación con ese slug.',
            'slug.required' => 'El slug es obligatorio.',
            'slug.string' => 'El slug debe ser texto.',
            'slug.max' => 'El slug no puede superar los 255 caracteres.',
            'extracto.required' => 'El extracto es obligatorio.',
            'extracto.string' => 'El extracto debe ser texto.',
            'extracto.max' => 'El extracto no puede superar los 500 caracteres.',
            'contenido.required' => 'El contenido es obligatorio.',
            'contenido.string' => 'El contenido debe ser texto.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe tener formato JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no puede superar los 2 MB.',
            'imagen.uploaded' => 'No se pudo subir la imagen.',
            'publicado.boolean' => 'El estado de publicación no es válido.',
            'fecha_publicacion.date' => 'La fecha de publicación no es válida.',
            'fecha_publicacion.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'categories.array' => 'Las categorías seleccionadas no son válidas.',
            'categories.*.integer' => 'Una categoría seleccionada no es válida.',
            'categories.*.exists' => 'Una categoría seleccionada no existe.',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
