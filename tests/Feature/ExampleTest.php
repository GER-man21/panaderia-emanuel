<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_home_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_from_home_to_dashboard(): void
    {
        $usuario = User::create([
            'name' => 'Usuario de prueba',
            'email' => 'prueba@example.com',
            'password' => 'password-seguro',
            'activo' => true,
        ]);

        $response = $this->actingAs($usuario)->get('/');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_permission_is_not_granted_by_an_inactive_role(): void
    {
        $role = Role::create([
            'nombre' => 'Rol temporal',
            'activo' => false,
        ]);
        $permission = Permission::create([
            'nombre' => 'ver_productos',
            'modulo' => 'Productos',
        ]);
        $role->permissions()->attach($permission);

        $usuario = User::create([
            'name' => 'Usuario de prueba',
            'email' => 'rol@example.com',
            'password' => 'password-seguro',
            'activo' => true,
        ]);
        $usuario->roles()->attach($role);

        $this->assertFalse($usuario->hasPermission('ver_productos'));
    }
}
