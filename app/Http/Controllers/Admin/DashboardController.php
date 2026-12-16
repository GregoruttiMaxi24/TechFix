<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal de administración.
     *
     * @return View Vista del panel.
     */
    public function index(): View
    {
        $totalUsuarios = User::count();
        $totalPublicaciones = Post::count();
        $totalContrataciones = ServiceRequest::count();

        $pagosAprobados = ServiceRequest::where('estado_pago', 'aprobado')->count();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalPublicaciones',
            'totalContrataciones',
            'pagosAprobados'
        ));
    }
}