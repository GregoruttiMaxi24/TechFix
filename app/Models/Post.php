<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['titulo', 'slug', 'extracto', 'contenido', 'imagen', 'publicado', 'fecha_publicacion', 'user_id'])]
class Post extends Model
{
    /**
     * Conversión de tipos de las columnas.
     */
    protected function casts(): array
    {
        return [
            'publicado' => 'boolean',
            'fecha_publicacion' => 'date',
        ];
    }

    /**
     * Devuelve las categorías asociadas a la publicación.
     *
     * @return BelongsToMany Relación entre publicaciones y categorías.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Devuelve el usuario que creó la publicación.
     *
     * @return BelongsTo Relación con el autor de la publicación.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
