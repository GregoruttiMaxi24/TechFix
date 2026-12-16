<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    /**
     * Muestra el listado de usuarios.
     *
     * @return View Vista con los usuarios registrados.
     */
    public function index(): View
    {
        $users = User::orderBy('name')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Muestra los datos de un usuario y sus servicios asociados.
     *
     * @param User $user Usuario seleccionado.
     * @return View Vista con el detalle del usuario.
     */
    public function show(User $user): View
    {
        $user->load('serviceRequests.service');

        return view('admin.users.show', compact('user'));
    }
}
