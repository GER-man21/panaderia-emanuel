<?php

namespace Tests\Feature;

use App\Models\Caja;
use App\Models\CajaControl;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\InventarioProducto;
use App\Models\Pedido;
use App\Models\Permission;
use App\Models\Producto;
use App\Models\Role;
use App\Models\TipoCliente;
use App\Models\User;
use App\Models\Venta;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VentaCajaTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_vendedor_role_can_open_cash(): void
    {
        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $role = Role::where('nombre', 'Vendedor')->firstOrFail();

        $this->assertTrue($role->permissions()->where('nombre', 'ver_caja')->exists());
        $this->assertTrue($role->permissions()->where('nombre', 'gestionar_caja')->exists());
    }

    public function test_order_does_not_reduce_stock_until_confirmed_as_a_sale(): void
    {
        $user = $this->userWithSalesPermissions();
        [$cliente, $producto, $inventario] = $this->createSaleData();

        $this->actingAs($user)->get(route('pedidos.index'))->assertOk();
        $this->actingAs($user)->get(route('pedidos.create'))->assertOk();

        $response = $this->actingAs($user)->post(route('pedidos.store'), [
            'cliente_id' => $cliente->id,
            'fecha_pedido' => '2026-12-15',
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => '2.00'],
            ],
        ]);

        $pedido = Pedido::firstOrFail();
        $response->assertRedirect(route('pedidos.show', $pedido));
        $this->assertSame('10.000', number_format((float) $inventario->fresh()->stock_actual, 3));

        $this->actingAs($user)
            ->post(route('pedidos.venta', $pedido))
            ->assertRedirect(route('ventas.show', 1));

        $this->assertSame('8.00', $inventario->fresh()->stock_actual);
        $this->assertSame('10.50', Venta::firstOrFail()->total);
        $this->assertSame('Vendido', $pedido->fresh()->estado);
        $this->assertDatabaseHas('movimientos_productos', [
            'venta_id' => 1,
            'tipo' => 'salida',
            'cantidad' => '2.00',
        ]);

        $this->actingAs($user)
            ->get(route('pedidos.show', $pedido))
            ->assertOk()
            ->assertSee('Ver venta');
        $this->actingAs($user)->get(route('ventas.index'))->assertOk();
        $this->actingAs($user)->get(route('ventas.show', 1))->assertOk();
    }

    public function test_sale_conversion_rolls_back_when_stock_is_insufficient(): void
    {
        $user = $this->userWithSalesPermissions();
        [$cliente, $producto, $inventario] = $this->createSaleData(1);

        $this->actingAs($user)->post(route('pedidos.store'), [
            'cliente_id' => $cliente->id,
            'fecha_pedido' => '2026-12-15',
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => '2.00'],
            ],
        ]);
        $pedido = Pedido::firstOrFail();

        $response = $this->actingAs($user)
            ->from(route('pedidos.show', $pedido))
            ->post(route('pedidos.venta', $pedido));

        $response->assertRedirect(route('pedidos.show', $pedido));
        $response->assertSessionHasErrors('stock');
        $this->assertDatabaseCount('ventas', 0);
        $this->assertDatabaseCount('movimientos_productos', 0);
        $this->assertSame('1.00', $inventario->fresh()->stock_actual);
        $this->assertSame('Pendiente', $pedido->fresh()->estado);
    }

    public function test_partial_cash_and_yape_payments_are_recorded_and_cash_is_reconciled(): void
    {
        $user = $this->userWithSalesPermissions();
        [$cliente, $producto] = $this->createSaleData();
        $this->createSale($user, $cliente, $producto);
        $venta = Venta::firstOrFail();

        $this->actingAs($user)->post(route('caja.abrir'), [
            'monto_apertura' => '20.00',
        ])->assertRedirect(route('caja.index'));
        $this->actingAs($user)->get(route('caja.index'))->assertOk();

        $this->actingAs($user)->post(route('ventas.pagos.store', $venta), [
            'metodo' => 'efectivo',
            'monto' => '4.00',
        ])->assertRedirect(route('ventas.show', $venta));

        $this->actingAs($user)->post(route('ventas.pagos.store', $venta), [
            'metodo' => 'yape_plin',
            'monto' => '6.50',
            'referencia' => 'YP-001',
        ])->assertRedirect(route('ventas.show', $venta));

        $this->assertSame('Pagada', $venta->fresh()->estado_pago);
        $this->assertDatabaseCount('pagos', 2);
        $this->assertDatabaseCount('movimientos_caja', 2);
        $this->actingAs($user)->get(route('pagos.index'))->assertOk();
        $this->actingAs($user)->get(route('ventas.show', $venta))->assertOk();

        $caja = Caja::firstOrFail();
        $this->actingAs($user)->patch(route('caja.cerrar', $caja), [
            'monto_real' => '23.50',
        ])->assertRedirect(route('caja.index'));

        $this->assertSame('24.00', $caja->fresh()->monto_esperado);
        $this->assertSame('-0.50', $caja->fresh()->diferencia);
        $this->assertSame('Cerrada', $caja->fresh()->estado);
        $this->assertNull(CajaControl::firstOrFail()->caja_id);
    }

    public function test_payment_cannot_be_recorded_without_an_open_cash_register(): void
    {
        $user = $this->userWithSalesPermissions();
        [$cliente, $producto] = $this->createSaleData();
        $this->createSale($user, $cliente, $producto);
        $venta = Venta::firstOrFail();

        $response = $this->actingAs($user)
            ->from(route('ventas.show', $venta))
            ->post(route('ventas.pagos.store', $venta), [
                'metodo' => 'efectivo',
                'monto' => '1.00',
            ]);

        $response->assertRedirect(route('ventas.show', $venta));
        $response->assertSessionHasErrors('caja');
        $this->assertDatabaseCount('pagos', 0);
        $this->assertSame('Pendiente', $venta->fresh()->estado_pago);
    }

    private function userWithSalesPermissions(): User
    {
        $role = Role::create(['nombre' => 'Vendedor de prueba', 'activo' => true]);
        $permissions = [];

        foreach ([
            'ver_pedidos',
            'gestionar_pedidos',
            'ver_ventas',
            'gestionar_ventas',
            'ver_pagos',
            'gestionar_pagos',
            'ver_caja',
            'gestionar_caja',
        ] as $name) {
            $permissions[] = Permission::create([
                'nombre' => $name,
                'modulo' => 'Pruebas',
            ]);
        }

        $role->permissions()->attach($permissions);

        $user = User::create([
            'name' => 'Vendedor de prueba',
            'email' => 'ventas@example.com',
            'password' => 'password-seguro',
            'activo' => true,
        ]);
        $user->roles()->attach($role);

        return $user;
    }

    private function createSaleData(float $stock = 10): array
    {
        $tipo = TipoCliente::create(['nombre' => 'Minorista']);
        $cliente = Cliente::create([
            'tipo_cliente_id' => $tipo->id,
            'nombre' => 'Cliente de prueba',
            'telefono' => '999111222',
            'activo' => true,
        ]);
        $categoria = Categoria::create([
            'nombre' => 'Panes de prueba',
            'activo' => true,
        ]);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Pan de prueba',
            'unidad_medida' => 'unidad',
            'precio_base' => 5.25,
            'activo' => true,
        ]);
        $inventario = InventarioProducto::create([
            'producto_id' => $producto->id,
            'stock_actual' => $stock,
            'stock_minimo' => 0,
        ]);

        return [$cliente, $producto, $inventario];
    }

    private function createSale(User $user, Cliente $cliente, Producto $producto): void
    {
        $this->actingAs($user)->post(route('pedidos.store'), [
            'cliente_id' => $cliente->id,
            'fecha_pedido' => '2026-12-15',
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => '2.00'],
            ],
        ]);

        $this->actingAs($user)->post(route('pedidos.venta', Pedido::firstOrFail()));
    }
}
