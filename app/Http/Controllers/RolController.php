<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->orderBy('id')
            ->paginate(10);

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:50', 'unique:roles,nombre'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        Role::create([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'activo' => true,
        ]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol registrado correctamente.');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->nombre === 'Administrador') {
            $datos = $request->validate([
                'descripcion' => ['nullable', 'string', 'max:255'],
            ]);

            $role->update([
                'descripcion' => $datos['descripcion'] ?? null,
            ]);

            return redirect()
                ->route('roles.index')
                ->with('success', 'Descripción del Administrador actualizada correctamente. El nombre está protegido.');
        }

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'nombre')->ignore($role->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $role->update($datos);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    public function cambiarEstado(Role $role)
    {
        if ($role->nombre === 'Administrador') {
            return back()->with(
                'error',
                'El rol Administrador está protegido y no puede desactivarse.'
            );
        }

        $role->update([
            'activo' => !$role->activo,
        ]);

        return back()->with(
            'success',
            'Estado del rol actualizado correctamente.'
        );
    }

    // Mostrar permisos agrupados por módulo.
    public function permisos(Role $role)
    {
        $permisos = Permission::orderBy('modulo')
            ->orderBy('nombre')
            ->get()
            ->groupBy('modulo');

        $permisosAsignados = $role->permissions()
            ->pluck('permissions.id')
            ->toArray();

        return view('roles.permisos', compact(
            'role',
            'permisos',
            'permisosAsignados'
        ));
    }

    // Actualizar permisos del rol.
    public function actualizarPermisos(Request $request, Role $role)
    {
        $datos = $request->validate([
            'permisos' => ['nullable', 'array'],
            'permisos.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->permissions()->sync($datos['permisos'] ?? []);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Permisos del rol actualizados correctamente.');
    }
}
