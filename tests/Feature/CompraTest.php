<?php

namespace Tests\Feature;

use App\Models\Compra;
use App\Models\Insumo;
use App\Models\Permission;
use App\Models\Proveedor;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompraTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_an_almacenero_with_purchase_permissions(): void
    {
        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $role = Role::where('nombre', 'Almacenero')->firstOrFail();

        $this->assertTrue($role->permissions()->where('nombre', 'ver_compras')->exists());
        $this->assertTrue($role->permissions()->where('nombre', 'gestionar_compras')->exists());
        $this->assertTrue($role->permissions()->where('nombre', 'gestionar_inventario')->exists());
    }

    public function test_registering_purchase_adds_stock_and_a_linked_inventory_movement(): void
    {
        $role = Role::create(['nombre' => 'Almacenero', 'activo' => true]);
        $permission = Permission::create([
            'nombre' => 'ver_compras',
            'modulo' => 'Compras',
        ]);
        $managePermission = Permission::create([
            'nombre' => 'gestionar_compras',
            'modulo' => 'Compras',
        ]);
        $role->permissions()->attach([$permission->id, $managePermission->id]);

        $user = User::create([
            'name' => 'Almacenero',
            'email' => 'almacen@example.com',
            'password' => 'password-seguro',
            'activo' => true,
        ]);
        $user->roles()->attach($role);

        $supplier = Proveedor::create([
            'razon_social' => 'Proveedor de prueba',
            'activo' => true,
        ]);
        $ingredient = Insumo::create([
            'nombre' => 'Harina de prueba',
            'unidad_medida' => 'kilogramo',
            'stock_actual' => 2,
            'stock_minimo' => 1,
            'precio_compra' => 4.50,
            'activo' => true,
        ]);

        $this->actingAs($user)
            ->get(route('proveedores.index'))
            ->assertOk()
            ->assertSee('Proveedor de prueba');
        $this->actingAs($user)
            ->get(route('proveedores.create'))
            ->assertOk()
            ->assertSee('Información del proveedor');
        $this->actingAs($user)
            ->get(route('proveedores.edit', $supplier))
            ->assertOk()
            ->assertSee('Editar proveedor');
        $this->actingAs($user)
            ->get(route('compras.create'))
            ->assertOk()
            ->assertSee('Insumos comprados');

        $response = $this->actingAs($user)->post(route('compras.store'), [
            'proveedor_id' => $supplier->id,
            'fecha_compra' => '2026-12-15',
            'numero_comprobante' => 'F001-123',
            'insumos' => [
                [
                    'insumo_id' => $ingredient->id,
                    'cantidad' => '4.500',
                    'precio_unitario' => '3.25',
                ],
            ],
        ]);

        $response->assertRedirect(route('compras.show', 1));
        $this->assertDatabaseCount('compras', 1);
        $this->assertDatabaseCount('detalle_compras', 1);
        $this->assertDatabaseCount('movimientos_inventario', 1);

        $this->assertSame('6.500', $ingredient->fresh()->stock_actual);
        $this->assertSame('14.63', Compra::firstOrFail()->total);

        $this->assertDatabaseHas('movimientos_inventario', [
            'insumo_id' => $ingredient->id,
            'usuario_id' => $user->id,
            'tipo' => 'entrada',
            'motivo' => 'Compra COMP-000001',
        ]);

        $this->actingAs($user)
            ->get(route('compras.show', 1))
            ->assertOk()
            ->assertSee('Proveedor de prueba')
            ->assertSee('Harina de prueba');
    }

    public function test_purchase_creation_rejects_an_inactive_supplier(): void
    {
        $user = User::create([
            'name' => 'Usuario de prueba',
            'email' => 'usuario@example.com',
            'password' => 'password-seguro',
            'activo' => true,
        ]);
        $role = Role::create(['nombre' => 'Rol de compras', 'activo' => true]);
        $role->permissions()->attach(
            Permission::create(['nombre' => 'ver_compras', 'modulo' => 'Compras'])
        );
        $role->permissions()->attach(
            Permission::create(['nombre' => 'gestionar_compras', 'modulo' => 'Compras'])
        );
        $user->roles()->attach($role);

        $supplier = Proveedor::create([
            'razon_social' => 'Proveedor inactivo',
            'activo' => false,
        ]);
        $ingredient = Insumo::create([
            'nombre' => 'Insumo de prueba',
            'unidad_medida' => 'kilogramo',
            'stock_actual' => 0,
            'stock_minimo' => 0,
            'precio_compra' => 1,
            'activo' => true,
        ]);

        $response = $this->actingAs($user)->from(route('compras.create'))->post(route('compras.store'), [
            'proveedor_id' => $supplier->id,
            'fecha_compra' => '2026-12-15',
            'insumos' => [
                ['insumo_id' => $ingredient->id, 'cantidad' => '1.000', 'precio_unitario' => '1.00'],
            ],
        ]);

        $response->assertRedirect(route('compras.create'));
        $response->assertSessionHasErrors('proveedor_id');
        $this->assertDatabaseCount('compras', 0);
    }
}
