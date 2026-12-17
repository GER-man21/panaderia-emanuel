<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Permission;
use App\Models\Producto;
use App\Models\RegistroAuditoria;
use App\Models\Role;
use App\Models\TipoCliente;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardReportesAuditoriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_database_totals_and_seven_day_sales(): void
    {
        $user = $this->createUser();
        $type = TipoCliente::create(['nombre' => 'Minorista']);
        $cliente = Cliente::create([
            'tipo_cliente_id' => $type->id,
            'nombre' => 'Cliente del panel',
            'telefono' => '999111222',
            'activo' => true,
        ]);
        $category = Categoria::create(['nombre' => 'Panes', 'activo' => true]);
        Producto::create([
            'categoria_id' => $category->id,
            'nombre' => 'Pan del panel',
            'unidad_medida' => 'unidad',
            'precio_base' => 2.50,
            'activo' => true,
        ]);
        Pedido::create([
            'cliente_id' => $cliente->id,
            'usuario_id' => $user->id,
            'fecha_pedido' => now()->toDateString(),
            'estado' => 'Pendiente',
            'total' => 9,
        ]);
        $pedidoVendido = Pedido::create([
            'cliente_id' => $cliente->id,
            'usuario_id' => $user->id,
            'fecha_pedido' => now()->toDateString(),
            'estado' => 'Vendido',
            'total' => 15.50,
        ]);
        Venta::create([
            'pedido_id' => $pedidoVendido->id,
            'cliente_id' => $cliente->id,
            'usuario_id' => $user->id,
            'fecha_venta' => now()->toDateString(),
            'estado_pago' => 'Pendiente',
            'total' => 15.50,
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('S/ 15.50')
            ->assertSee('Pedidos pendientes')
            ->assertSee('Clientes registrados')
            ->assertSee('Productos registrados');
        $this->assertSame(3, substr_count($response->getContent(), '>1</h3>'));
    }

    public function test_reports_and_audit_are_protected_and_successful_changes_are_recorded(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('reportes.index'))
            ->assertForbidden();

        $this->actingAs($this->createUser())
            ->get(route('auditoria.index'))
            ->assertForbidden();

        $user = $this->createUser([
            'ver_reportes',
            'ver_auditoria',
            'ver_caja',
            'gestionar_caja',
        ]);
        $type = TipoCliente::create(['nombre' => 'Cliente para reportes']);
        $cliente = Cliente::create([
            'tipo_cliente_id' => $type->id,
            'nombre' => 'Cliente del reporte',
            'telefono' => '999111222',
            'activo' => true,
        ]);
        $this->createSale($user, $cliente, now()->toDateString(), 20);
        $this->createSale($user, $cliente, now()->subDay()->toDateString(), 30);
        $this->actingAs($user)
            ->get(route('reportes.index', [
                'desde' => now()->toDateString(),
                'hasta' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Ventas por día')
            ->assertSee('S/ 20.00')
            ->assertDontSee('S/ 50.00');

        $this->actingAs($user)->post(route('caja.abrir'), [
            'monto_apertura' => '25.00',
        ])->assertRedirect(route('caja.index'));

        $this->assertDatabaseHas('auditoria', [
            'usuario_id' => $user->id,
            'metodo' => 'POST',
            'ruta' => 'caja.abrir',
            'codigo_respuesta' => 302,
        ]);

        $this->actingAs($user)
            ->get(route('auditoria.index'))
            ->assertOk()
            ->assertSee('caja.abrir');

        $this->assertSame(1, RegistroAuditoria::count());
    }

    private function createUser(array $permissions = []): User
    {
        $user = User::create([
            'name' => 'Usuario de prueba',
            'email' => uniqid('panel').'@example.com',
            'password' => 'password-seguro',
            'activo' => true,
        ]);

        if ($permissions) {
            $role = Role::create(['nombre' => uniqid('Rol '), 'activo' => true]);
            $permissionModels = collect($permissions)->map(fn (string $name) => Permission::create([
                'nombre' => $name,
                'modulo' => 'Pruebas',
            ]));

            $role->permissions()->attach($permissionModels);
            $user->roles()->attach($role);
        }

        return $user;
    }

    private function createSale(User $user, Cliente $cliente, string $date, float $total): void
    {
        $pedido = Pedido::create([
            'cliente_id' => $cliente->id,
            'usuario_id' => $user->id,
            'fecha_pedido' => $date,
            'estado' => 'Vendido',
            'total' => $total,
        ]);

        Venta::create([
            'pedido_id' => $pedido->id,
            'cliente_id' => $cliente->id,
            'usuario_id' => $user->id,
            'fecha_venta' => $date,
            'estado_pago' => 'Pendiente',
            'total' => $total,
        ]);
    }
}
