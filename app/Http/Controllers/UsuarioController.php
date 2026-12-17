<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // Mostrar todos los usuarios
    public function index()
    {
        $usuarios = User::with('roles')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('usuarios.index', compact('usuarios'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $roles = Role::where('activo', true)->get();

        return view('usuarios.create', compact('roles'));
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'documento' => ['nullable', 'string', 'max:20', 'unique:users,documento'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'rol_id' => ['required', 'exists:roles,id'],
        ]);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'documento' => $datos['documento'] ?? null,
            'telefono' => $datos['telefono'] ?? null,
            'direccion' => $datos['direccion'] ?? null,
            'password' => Hash::make($datos['password']),
            'activo' => true,
        ]);

        $usuario->roles()->sync([$datos['rol_id']]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(User $usuario)
    {
        $roles = Role::where('activo', true)->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    // Actualizar usuario
    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],
            'documento' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'documento')->ignore($usuario->id),
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'rol_id' => ['required', Rule::exists('roles', 'id')->where('activo', true)],
        ]);

        $usuario->update([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'documento' => $datos['documento'] ?? null,
            'telefono' => $datos['telefono'] ?? null,
            'direccion' => $datos['direccion'] ?? null,
        ]);

        if (!empty($datos['password'])) {
            $usuario->update([
                'password' => Hash::make($datos['password']),
            ]);
        }

        $usuario->roles()->sync([$datos['rol_id']]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    // Activar o desactivar usuario
    public function cambiarEstado(User $usuario, Request $request)
    {
        if ($usuario->id === $request->user()->id) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $usuario->update([
            'activo' => !$usuario->activo,
        ]);

        return back()->with(
            'success',
            'Estado del usuario actualizado correctamente.'
        );
    }
}
