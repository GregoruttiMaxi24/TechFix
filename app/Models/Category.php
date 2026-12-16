<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['nombre', 'slug'])]
class Category extends Model
{
   
    /**
     * Publicaciones asociadas a la categoría.
     *
     * @return BelongsToMany Relación con las publicaciones.
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
