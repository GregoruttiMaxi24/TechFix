<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de registro.
     *
     * @return View Vista de registro.
     */
    public function createRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Valida y crea una cuenta común, e inicia su sesión.
     *
     * @param Request $request Datos enviados desde el formulario.
     * @return RedirectResponse Redirige a la página de inicio.
     */
    public function storeRegister(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre debe ser texto.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresá un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',
            'email.unique' => 'Ya existe una cuenta con ese correo electrónico.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('status', 'Tu cuenta se creó correctamente.');
    }

    /**
     * Muestra el formulario de inicio de sesión.
     *
     * @return View Vista de inicio de sesión.
     */
    public function createLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Valida las credenciales e inicia la sesión del usuario.
     *
     * @param Request $request Credenciales enviadas desde el formulario.
     * @return RedirectResponse Redirige según el rol del usuario.
     */
    public function storeLogin(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'El correo electrónico o la contraseña son incorrectos.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->is_admin) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    /**
     * Cierra la sesión actual.
     *
     * @param Request $request Solicitud actual.
     * @return RedirectResponse Redirige a la página de inicio.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('status', 'Cerraste sesión correctamente.');
    }
}
