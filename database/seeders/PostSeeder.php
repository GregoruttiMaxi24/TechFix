<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $autor = User::where('email', 'admin@techfix.test')->firstOrFail();

        $hardware = Category::where('nombre', 'Hardware')->firstOrFail();
        $mantenimiento = Category::where('nombre', 'Mantenimiento')->firstOrFail();
        $guias = Category::where('nombre', 'Guías')->firstOrFail();

        $post1 = Post::updateOrCreate(
            ['slug' => 'como-mejorar-rendimiento-computadora-lenta'],
            [
                'titulo' => 'Cómo mejorar el rendimiento de una computadora lenta',
                'extracto' => 'Conocé las causas más frecuentes de la lentitud de una PC y las medidas recomendadas para mejorar su rendimiento.',
                'contenido' => 'Una computadora puede funcionar lentamente por diferentes motivos, como la falta de espacio de almacenamiento, la ejecución de demasiadas aplicaciones en segundo plano o el uso de software desactualizado.',
                'publicado' => true,
                'fecha_publicacion' => now(),
                'user_id' => $autor->id,
            ]
        );

        $post2 = Post::updateOrCreate(
            ['slug' => 'que-hacer-cuando-computadora-no-inicia-windows'],
            [
                'titulo' => 'Qué hacer cuando una computadora no inicia Windows',
                'extracto' => 'Aprendé a identificar posibles causas de los problemas de arranque y qué comprobaciones realizar antes de solicitar una reparación.',
                'contenido' => 'Cuando una computadora no inicia Windows, el problema puede estar relacionado con el hardware, los archivos de arranque, los controladores o una actualización del sistema operativo.',
                'publicado' => true,
                'fecha_publicacion' => now(),
                'user_id' => $autor->id,
            ]
        );

        $post3 = Post::updateOrCreate(
            ['slug' => 'mantenimiento-preventivo-computadoras-guia-basica'],
            [
                'titulo' => 'Mantenimiento preventivo de computadoras: guía básica',
                'extracto' => 'Descubrí cómo cuidar una computadora mediante limpieza, actualizaciones, copias de seguridad y revisiones periódicas.',
                'contenido' => 'El mantenimiento preventivo consiste en realizar revisiones periódicas para reducir el riesgo de fallas y conservar una computadora en buenas condiciones de funcionamiento.',
                'publicado' => true,
                'fecha_publicacion' => now(),
                'user_id' => $autor->id,
            ]
        );

        $post1->categories()->sync([$hardware->id]);
        $post2->categories()->sync([$mantenimiento->id]);
        $post3->categories()->sync([$guias->id]);
    }
}
