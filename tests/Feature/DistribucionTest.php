<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Departamento;
use App\Models\DireccionCliente;
use App\Models\Distrito;
use App\Models\Entrega;
use App\Models\InventarioProducto;
use App\Models\Pedido;
use App\Models\Permission;
use App\Models\Producto;
use App\Models\Provincia;
use App\Models\Role;
use App\Models\TipoCliente;
use App\Models\User;
use App\Models\Venta;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistribucionTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatcher_assigns_sale_and_assigned_courier_completes_delivery(): void
    {
        $dispatcher = $this->userWithPermissions('Despachador', [
            'ver_rutas',
            'gestionar_rutas',
            'ver_pedidos',
            'gestionar_pedidos',
            'ver_ventas',
        ], 'despachador@example.com');
        $courier = $this->userWithPermissions('Repartidor', [
            'ver_rutas',
            'actualizar_estado_entrega',
        ], 'repartidor@example.com');
        $otherCourier = $this->userWithPermissions('Repartidor', [
            'ver_rutas',
            'actualizar_estado_entrega',
        ], 'otro-repartidor@example.com');

        [$cliente, $direccion] = $this->createCustomerWithAddress();
        $producto = $this->createFinishedProduct();
        $venta = $this->createSale($dispatcher, $cliente, $producto);

        $this->actingAs($dispatcher)->get(route('distribucion.index'))->assertOk();
        $this->actingAs($dispatcher)
            ->get(route('distribucion.create'))
            ->assertOk()
            ->assertSee($cliente->nombre)
            ->assertSee($direccion->direccion);

        $anotherCustomer = $this->createCustomerWithAddress()[0];
        $otherAddress = $anotherCustomer->direcciones()->firstOrFail();

        $invalid = $this->actingAs($dispatcher)
            ->from(route('distribucion.create'))
            ->post(route('distribucion.store'), [
                'venta_id' => $venta->id,
                'direccion_cliente_id' => $otherAddress->id,
                'repartidor_id' => $courier->id,
            ]);

        $invalid->assertRedirect(route('distribucion.create'));
        $invalid->assertSessionHasErrors('direccion_cliente_id');
        $this->assertDatabaseCount('entregas', 0);

        $response = $this->actingAs($dispatcher)->post(route('distribucion.store'), [
            'venta_id' => $venta->id,
            'direccion_cliente_id' => $direccion->id,
            'repartidor_id' => $courier->id,
            'fecha_programada' => '2026-12-18',
            'observaciones' => 'Tocar el timbre',
        ]);
        $entrega = Entrega::firstOrFail();
        $response->assertRedirect(route('distribucion.show', $entrega));
        $this->assertSame('Pendiente', $entrega->estado);

        $this->actingAs($courier)->get(route('distribucion.index'))
            ->assertOk()
            ->assertSee('ENT-'.str_pad((string) $entrega->id, 6, '0', STR_PAD_LEFT));
        $this->actingAs($otherCourier)->get(route('distribucion.index'))
            ->assertOk()
            ->assertDontSee('ENT-'.str_pad((string) $entrega->id, 6, '0', STR_PAD_LEFT));
        $this->actingAs($otherCourier)->get(route('distribucion.show', $entrega))->assertForbidden();

        $this->actingAs($courier)->get(route('distribucion.show', $entrega))->assertOk();
        $this->actingAs($courier)->patch(route('distribucion.estado', $entrega), [
            'estado' => 'En camino',
        ])->assertRedirect(route('distribucion.show', $entrega));
        $this->assertNotNull($entrega->fresh()->salida_en);

        $this->actingAs($courier)->patch(route('distribucion.estado', $entrega), [
            'estado' => 'Incidencia',
        ])->assertSessionHasErrors('observaciones');

        $this->actingAs($courier)->patch(route('distribucion.estado', $entrega), [
            'estado' => 'Entregada',
        ])->assertRedirect(route('distribucion.show', $entrega));
        $this->assertSame('Entregada', $entrega->fresh()->estado);
        $this->assertNotNull($entrega->fresh()->entregada_en);
    }

    public function test_seeders_give_couriers_status_access_but_not_dispatch_assignment(): void
    {
        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $role = Role::where('nombre', 'Repartidor')->firstOrFail();

        $this->assertTrue($role->permissions()->where('nombre', 'ver_rutas')->exists());
        $this->assertTrue($role->permissions()->where('nombre', 'actualizar_estado_entrega')->exists());
        $this->assertFalse($role->permissions()->where('nombre', 'gestionar_rutas')->exists());
    }

    private function userWithPermissions(string $roleName, array $permissionNames, string $email): User
    {
        $role = Role::firstOrCreate(
            ['nombre' => $roleName],
            ['activo' => true]
        );
        $permissions = [];

        foreach ($permissionNames as $name) {
            $permissions[] = Permission::firstOrCreate(
                ['nombre' => $name],
                ['modulo' => 'Distribución']
            );
        }

        $role->permissions()->syncWithoutDetaching($permissions);

        $user = User::create([
            'name' => $roleName,
            'email' => $email,
            'password' => 'password-seguro',
            'activo' => true,
        ]);
        $user->roles()->attach($role);

        return $user;
    }

    private function createCustomerWithAddress(): array
    {
        $type = TipoCliente::firstOrCreate(['nombre' => 'Cliente distribución']);
        $customer = Cliente::create([
            'tipo_cliente_id' => $type->id,
            'nombre' => 'Cliente de entrega '.uniqid(),
            'telefono' => '999111222',
            'activo' => true,
        ]);
        $department = Departamento::firstOrCreate(
            ['nombre' => 'Cusco'],
            ['codigo' => 'CUS', 'activo' => true]
        );
        $province = Provincia::firstOrCreate(
            ['departamento_id' => $department->id, 'nombre' => 'Cusco'],
            ['codigo' => 'CUS', 'activo' => true]
        );
        $district = Distrito::firstOrCreate(
            ['provincia_id' => $province->id, 'nombre' => 'Wanchaq'],
            ['codigo' => 'WAN', 'activo' => true]
        );
        $address = DireccionCliente::create([
            'cliente_id' => $customer->id,
            'distrito_id' => $district->id,
            'direccion' => 'Av. de prueba 123',
            'referencia' => 'Puerta azul',
            'es_principal' => true,
            'activo' => true,
        ]);

        return [$customer, $address];
    }

    private function createFinishedProduct(): Producto
    {
        $category = Categoria::create([
            'nombre' => 'Categoría distribución',
            'activo' => true,
        ]);
        $product = Producto::create([
            'categoria_id' => $category->id,
            'nombre' => 'Pan para entrega',
            'unidad_medida' => 'unidad',
            'precio_base' => 3.50,
            'activo' => true,
        ]);
        InventarioProducto::create([
            'producto_id' => $product->id,
            'stock_actual' => 20,
            'stock_minimo' => 0,
        ]);

        return $product;
    }

    private function createSale(User $user, Cliente $customer, Producto $product): Venta
    {
        $this->actingAs($user)->post(route('pedidos.store'), [
            'cliente_id' => $customer->id,
            'fecha_pedido' => '2026-12-17',
            'productos' => [
                ['producto_id' => $product->id, 'cantidad' => '2.00'],
            ],
        ]);

        $order = Pedido::latest('id')->firstOrFail();
        $this->actingAs($user)->post(route('pedidos.venta', $order));

        return Venta::where('pedido_id', $order->id)->firstOrFail();
    }
}
