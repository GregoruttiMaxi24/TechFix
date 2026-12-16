<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    /**
     * Muestra el formulario para solicitar un servicio.
     *
     * @param Service $service Servicio solicitado.
     * @return View Formulario de contratación.
     */
    public function create(Service $service): View
    {
        abort_unless($service->activo, 404);

        return view('services.request', compact('service'));
    }

    /**
     * Valida y registra una contratación.
     *
     * @param Request $request Datos enviados por el usuario.
     * @param Service $service Servicio seleccionado.
     * @return RedirectResponse Redirección al pago.
     */
    public function store(Request $request, Service $service): RedirectResponse
    {
        abort_unless($service->activo, 404);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:255'],
            'mensaje' => ['required', 'string', 'max:2000'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresá un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',
            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.max' => 'El teléfono no puede superar los 255 caracteres.',
            'mensaje.required' => 'El mensaje es obligatorio.',
            'mensaje.string' => 'El mensaje debe ser texto.',
            'mensaje.max' => 'El mensaje no puede superar los 2000 caracteres.',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['service_id'] = $service->id;
        $validated['estado'] = 'pendiente';
        $validated['precio'] = $service->precio;
        $validated['estado_pago'] = 'pendiente';

        $serviceRequest = ServiceRequest::create($validated);

        return redirect()->route('payments.checkout', $serviceRequest);
    }

    /**
     * Muestra las contrataciones del usuario autenticado.
     *
     * @param Request $request Usuario que inició sesión.
     * @return View Listado de sus contrataciones.
     */
    public function index(Request $request): View
    {
        $serviceRequests = $request->user()
            ->serviceRequests()
            ->with('service')
            ->latest()
            ->paginate(10);

        return view('services.my-requests', compact('serviceRequests'));
    }

    /**
     * Cancela una contratación que todavía está pendiente.
     *
     * @param Request $request Usuario que inició sesión.
     * @param ServiceRequest $serviceRequest Contratación seleccionada.
     * @return RedirectResponse Resultado de la operación.
     */
    public function cancel(
        Request $request,
        ServiceRequest $serviceRequest
    ): RedirectResponse {
        abort_unless(
            $serviceRequest->user_id === $request->user()->id,
            403
        );

        if (
            $serviceRequest->estado !== 'pendiente' ||
            $serviceRequest->estado_pago !== 'pendiente' ||
            !empty($serviceRequest->mp_order_id) ||
            !empty($serviceRequest->mp_payment_id)
        ) {
            return back()->with(
                'error',
                'Esta contratación no se puede cancelar.'
            );
        }

        $serviceRequest->update([
            'estado' => 'cancelado',
        ]);

        return redirect()
            ->route('services.requests.index')
            ->with('success', 'La contratación fue cancelada correctamente.');
    }
}
