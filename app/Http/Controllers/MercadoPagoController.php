<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MercadoPagoController extends Controller
{
    /**
     * Crea una orden de pago y redirige al Checkout de Mercado Pago.
     *
     * @param ServiceRequest $serviceRequest Contratación realizada.
     * @return RedirectResponse Redirección al Checkout.
     */
    public function checkout(ServiceRequest $serviceRequest): RedirectResponse
    {
        abort_unless(
            (int) $serviceRequest->user_id === (int) Auth::id(),
            403
        );

        if ($serviceRequest->estado === 'cancelado') {
            return redirect()
                ->route('services.requests.index')
                ->with('error', 'Esta contratación fue cancelada y no puede pagarse.');
        }

        if ($serviceRequest->estado_pago === 'aprobado') {
            return redirect()
                ->route('home')
                ->with('status', 'Esta contratación ya fue pagada.');
        }

        if ($serviceRequest->mp_checkout_url) {
            return redirect()->away($serviceRequest->mp_checkout_url);
        }

        $serviceRequest->load('service');

        $payload = [
            'type' => 'online',
            'processing_mode' => 'manual',
            'capture_mode' => 'automatic_async',
            'total_amount' => (string) $serviceRequest->precio,
            'external_reference' => 'service_request_' . $serviceRequest->id,
            'payer' => [
                'email' => $serviceRequest->email,
            ],
            'items' => [
                [
                    'title' => $serviceRequest->service->nombre,
                    'quantity' => 1,
                    'unit_price' => (string) $serviceRequest->precio,
                ],
            ],
            'config' => [
                'online' => [
                    'success_url' => route('payments.success'),
                    'failure_url' => route('payments.failure'),
                    'pending_url' => route('payments.pending'),
                ],
            ],
        ];

        $response = Http::withToken(config('mercadopago.access_token'))
            ->withHeaders([
                'X-Idempotency-Key' => (string) Str::uuid(),
            ])
            ->timeout(30)
            ->post('https://api.mercadopago.com/v1/orders', $payload);

        if (!$response->successful() || !$response->json('checkout_url')) {
            Log::error('Error al crear orden de Mercado Pago.', [
                'status' => $response->status(),
                'response' => $response->json(),
                'service_request_id' => $serviceRequest->id,
            ]);

            return redirect()
                ->route('home')
                ->with('error', 'No pudimos iniciar el pago. Intentá nuevamente.');
        }

        $serviceRequest->update([
            'mp_order_id' => $response->json('id'),
            'mp_checkout_url' => $response->json('checkout_url'),
        ]);

        return redirect()->away($response->json('checkout_url'));
    }

    /**
     * Sincroniza el estado de una orden consultando directamente a Mercado Pago.
     *
     * @param string $orderId Identificador de la orden.
     * @return ServiceRequest|null Contratación actualizada o null si no se pudo verificar.
     */
    private function synchronizeOrder(string $orderId): ?ServiceRequest
    {
        $response = Http::withToken(config('mercadopago.access_token'))
            ->timeout(15)
            ->get('https://api.mercadopago.com/v1/orders/' . rawurlencode($orderId));

        if (!$response->successful()) {
            Log::error('No se pudo consultar la orden de Mercado Pago.', [
                'order_id' => $orderId,
                'status' => $response->status(),
            ]);

            return null;
        }

        $order = $response->json();

        if ((string) ($order['id'] ?? '') !== $orderId) {
            Log::warning('El identificador de la orden no coincide.', [
                'order_id' => $orderId,
            ]);

            return null;
        }

        $serviceRequest = ServiceRequest::where('mp_order_id', $orderId)->first();

        if (!$serviceRequest) {
            Log::warning('No se encontró la contratación de la orden.', [
                'order_id' => $orderId,
            ]);

            return null;
        }

        $expectedReference = 'service_request_' . $serviceRequest->id;

        $expectedAmount = number_format((float) $serviceRequest->precio, 2, '.', '');
        $orderAmount = number_format((float) ($order['total_amount'] ?? 0), 2, '.', '');
        $paidAmount = number_format((float) ($order['total_paid_amount'] ?? 0), 2, '.', '');

        if (
            ($order['external_reference'] ?? null) !== $expectedReference ||
            $orderAmount !== $expectedAmount
        ) {
            Log::warning('Los datos de la orden no coinciden con la contratación.', [
                'order_id' => $orderId,
                'service_request_id' => $serviceRequest->id,
            ]);

            return null;
        }

        $status = $order['status'] ?? null;
        $statusDetail = $order['status_detail'] ?? null;

        if (
            $status === 'processed' &&
            $statusDetail === 'accredited' &&
            $paidAmount === $expectedAmount
        ) {
            $serviceRequest->update([
                'estado_pago' => 'aprobado',
                'mp_payment_id' => data_get($order, 'transactions.payments.0.id'),
            ]);
        } elseif (
            in_array($status, ['cancelled', 'failed'], true) ||
            in_array($statusDetail, ['expired', 'rejected'], true)
        ) {
            // No modificar una contratación que ya fue pagada.
            if ($serviceRequest->estado_pago !== 'aprobado') {
                $serviceRequest->update([
                    'estado_pago' => 'rechazado',
                ]);
            }
        }

        return $serviceRequest->fresh();
    }

    /**
     * Retorno después de un pago aprobado.
     */
    public function success(Request $request): RedirectResponse
    {
        $orderId = $request->query('order_id');

        if ($orderId) {
            $serviceRequest = $this->synchronizeOrder($orderId);

            if ($serviceRequest && $serviceRequest->estado_pago === 'aprobado') {
                return redirect()
                    ->route('home')
                    ->with('status', '¡Tu pago fue aprobado correctamente!');
            }
        }

        return redirect()
            ->route('home')
            ->with('status', 'El pago fue enviado a verificación. Puede demorar unos momentos.');
    }

    /**
     * Retorno después de un pago rechazado o cancelado.
     */
    public function failure(Request $request): RedirectResponse
    {
        $orderId = $request->query('order_id');

        if ($orderId) {
            $this->synchronizeOrder($orderId);
        }

        return redirect()
            ->route('home')
            ->with('error', 'El pago no pudo completarse. Podés intentarlo nuevamente.');
    }

    /**
     * Retorno después de un pago pendiente.
     */
    public function pending(Request $request): RedirectResponse
    {
        $orderId = $request->query('order_id');

        if ($orderId) {
            $this->synchronizeOrder($orderId);
        }

        return redirect()
            ->route('home')
            ->with('status', 'Tu pago está pendiente de confirmación.');
    }

    /**
     * Recibe y verifica las notificaciones de Mercado Pago.
     */
    public function webhook(Request $request)
    {
        $orderId = $request->query('data_id')
            ?? $request->query('data.id')
            ?? data_get($request->all(), 'data.id');

        $signature = $request->header('x-signature');
        $requestId = $request->header('x-request-id');
        $secret = config('mercadopago.notification_secret');

        if (!$orderId || !$signature || !$requestId || !$secret) {
            return response()->json(['error' => 'Notificación incompleta.'], 401);
        }

        // Obtener los datos de la firma.
        $parts = [];

        foreach (explode(',', $signature) as $part) {
            $values = explode('=', trim($part), 2);

            if (count($values) === 2) {
                $parts[$values[0]] = $values[1];
            }
        }

        if (empty($parts['ts']) || empty($parts['v1'])) {
            return response()->json(['error' => 'Firma inválida.'], 401);
        }

        // Construir y verificar la firma.
        $manifest = 'id:' . strtolower($orderId)
            . ';request-id:' . $requestId
            . ';ts:' . $parts['ts']
            . ';';

        $expectedSignature = hash_hmac('sha256', $manifest, $secret);

        if (!hash_equals($expectedSignature, $parts['v1'])) {
            return response()->json(['error' => 'Firma no válida.'], 401);
        }

        // Consultar la orden directamente en Mercado Pago.
        $response = Http::withToken(config('mercadopago.access_token'))
            ->timeout(15)
            ->get('https://api.mercadopago.com/v1/orders/' . rawurlencode($orderId));

        if (!$response->successful()) {
            Log::error('No se pudo consultar la orden de Mercado Pago.', [
                'order_id' => $orderId,
                'status' => $response->status(),
            ]);

            return response()->json(['error' => 'No se pudo consultar la orden.'], 500);
        }

        $order = $response->json();

        if ((string) ($order['id'] ?? '') !== $orderId) {
            return response()->json(['error' => 'Orden no coincidente.'], 400);
        }

        // Buscar la contratación relacionada.
        $serviceRequest = ServiceRequest::where('mp_order_id', $orderId)->first();

        if (!$serviceRequest) {
            return response()->json(['message' => 'Contratación no encontrada.'], 200);
        }

        // Comprobar que la referencia y el importe coincidan.
        $expectedReference = 'service_request_' . $serviceRequest->id;

        $expectedAmount = number_format((float) $serviceRequest->precio, 2, '.', '');
        $orderAmount = number_format((float) ($order['total_amount'] ?? 0), 2, '.', '');
        $paidAmount = number_format((float) ($order['total_paid_amount'] ?? 0), 2, '.', '');

        if (
            ($order['external_reference'] ?? null) !== $expectedReference ||
            $orderAmount !== $expectedAmount
        ) {
            Log::warning('Los datos de la orden no coinciden con la contratación.', [
                'order_id' => $orderId,
            ]);

            return response()->json(['error' => 'Datos de orden no coincidentes.'], 400);
        }

        // Actualizar solamente cuando el pago esté acreditado.
        if (
            ($order['status'] ?? null) === 'processed' &&
            ($order['status_detail'] ?? null) === 'accredited' &&
            $paidAmount === $expectedAmount
        ) {
            $serviceRequest->update([
                'estado_pago' => 'aprobado',
                'mp_payment_id' => data_get($order, 'transactions.payments.0.id'),
            ]);
        } elseif (
            in_array($order['status'] ?? null, ['cancelled', 'failed'], true) ||
            in_array($order['status_detail'] ?? null, ['expired', 'rejected'], true)
        ) {
            if ($serviceRequest->estado_pago !== 'aprobado') {
                $serviceRequest->update([
                    'estado_pago' => 'rechazado',
                ]);
            }
        }

        return response()->json(['message' => 'Notificación recibida.'], 200);
    }
}
