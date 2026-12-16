<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Contracts\View\View;

class ServiceRequestController extends Controller
{
    /**
     * Muestra las contrataciones registradas.
     *
     * @return View Listado de contrataciones.
     */
    public function index(): View
    {
        $serviceRequests = ServiceRequest::with(['service', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.service-requests.index', compact('serviceRequests'));
    }
}