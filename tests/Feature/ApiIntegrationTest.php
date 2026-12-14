<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_health_endpoint_is_public_and_returns_a_timestamp(): void
    {
        $this->getJson('/api/v1/estado')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['ok', 'fecha']);

        $this->getJson('/api/estado')->assertOk();
    }

    public function test_api_login_issues_a_token_for_an_admin_and_protects_products(): void
    {
        $this->getJson('/api/v1/productos')->assertUnauthorized();

        $admin = User::factory()->create([
            'email' => 'vendedor@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);
        Categoria::create(['nombre' => 'Motor', 'estado' => true]);
        Producto::create([
            'categoria_id' => 1,
            'nombre' => 'Filtro',
            'referencia' => 'F-001',
            'precio' => 12000,
            'stock' => 5,
            'estado' => true,
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => $admin->email,
            'password' => 'secret-password',
        ])->assertOk()
            ->assertJsonPath('token_type', 'Bearer');

        $this->withToken($response->json('access_token'))
            ->getJson('/api/v1/productos?buscar=Filtro&precio_max=20000')
            ->assertOk()
            ->assertJsonPath('data.0.referencia', 'F-001')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_customer_tokens_cannot_access_the_business_api(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $categoria = Categoria::create(['nombre' => 'Frenos', 'estado' => true]);
        $headers = ['Authorization' => 'Bearer '.$customer->createToken('test')->plainTextToken];

        $this->postJson('/api/v1/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertUnauthorized();

        $this->getJson('/api/v1/productos', $headers)->assertForbidden();

        $this->postJson('/api/v1/productos', [
            'categoria_id' => $categoria->id,
            'nombre' => 'Pastillas',
            'referencia' => 'FR-001',
            'precio' => 45000,
            'stock' => 10,
        ], $headers)->assertForbidden();
    }

    public function test_clients_can_be_created_listed_and_validated_via_the_api(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $headers = ['Authorization' => 'Bearer '.$admin->createToken('test')->plainTextToken];
        $datos = [
            'nombre' => 'Cliente API',
            'nit_o_cedula' => '900123456',
            'telefono' => '3001234567',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá',
            'direccion' => 'Calle 1 # 2-3',
        ];

        $cliente = $this->postJson('/api/v1/clientes', $datos, $headers)
            ->assertCreated()
            ->assertJsonPath('data.nit_o_cedula', '900123456');
        $clienteId = $cliente->json('data.id');

        $this->getJson('/api/v1/clientes', $headers)
            ->assertOk()
            ->assertJsonPath('data.0.id', $clienteId);
        $this->getJson("/api/v1/clientes/{$clienteId}", $headers)
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Cliente API');
        $this->postJson('/api/v1/clientes', $datos, $headers)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nit_o_cedula');
    }

    public function test_api_logout_revokes_the_current_bearer_token(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $headers = ['Authorization' => 'Bearer '.$admin->createToken('test')->plainTextToken];

        $this->postJson('/api/v1/logout', [], $headers)
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        Auth::forgetGuards();

        $this->getJson('/api/v1/productos', $headers)
            ->assertUnauthorized();
    }

    public function test_product_api_crud_uses_a_bearer_token_and_returns_expected_status_codes(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);
        $categoria = Categoria::create(['nombre' => 'Frenos', 'estado' => true]);
        $token = $admin->createToken('test')->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        $created = $this->postJson('/api/v1/productos', [
            'categoria_id' => $categoria->id,
            'nombre' => 'Pastillas',
            'referencia' => 'FR-001',
            'precio' => 45000,
            'stock' => 10,
        ], $headers)->assertCreated()
            ->assertJsonPath('data.referencia', 'FR-001');

        $id = $created->json('data.id');

        $this->putJson("/api/v1/productos/{$id}", ['precio' => 50000], $headers)
            ->assertOk()
            ->assertJsonPath('data.precio', 50000);

        $this->postJson('/api/v1/productos', [
            'categoria_id' => $categoria->id,
            'nombre' => 'Inválido',
            'referencia' => 'FR-002',
            'precio' => -1,
            'stock' => 1,
        ], $headers)->assertUnprocessable();

        $this->deleteJson("/api/v1/productos/{$id}", [], $headers)
            ->assertNoContent();
    }

    public function test_orders_create_atomically_decrement_stock_and_restore_it_on_cancellation(): void
    {
        $seller = User::factory()->create(['is_admin' => true]);
        $categoria = Categoria::create(['nombre' => 'Motor', 'estado' => true]);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Bujía',
            'referencia' => 'BU-001',
            'precio' => 28000,
            'stock' => 5,
            'estado' => true,
        ]);
        $cliente = Cliente::create([
            'nombre' => 'Cliente',
            'nit_o_cedula' => '123456789',
            'telefono' => '3001234567',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá',
            'direccion' => 'Calle 1 # 2-3',
        ]);
        $headers = ['Authorization' => 'Bearer '.$seller->createToken('test')->plainTextToken];

        $pedido = $this->postJson('/api/v1/pedidos', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['producto_id' => $producto->id, 'cantidad' => 2],
            ],
        ], $headers)->assertCreated()
            ->assertJsonPath('data.estado', 'pendiente')
            ->assertJsonPath('data.total_cop', 56000);

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 3]);
        $pedidoId = $pedido->json('data.id');

        $this->deleteJson("/api/v1/productos/{$producto->id}", [], $headers)
            ->assertStatus(409);

        $this->getJson('/api/v1/pedidos', $headers)
            ->assertOk()
            ->assertJsonPath('data.0.id', $pedidoId);

        $this->patchJson("/api/v1/pedidos/{$pedidoId}/estado", [
            'estado' => 'cancelado',
        ], $headers)->assertOk()
            ->assertJsonPath('data.estado', 'cancelado');

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 5]);

        $this->patchJson("/api/v1/pedidos/{$pedidoId}/estado", [
            'estado' => 'confirmado',
        ], $headers)->assertUnprocessable();
    }

    public function test_order_stock_failure_rolls_back_the_whole_transaction(): void
    {
        $seller = User::factory()->create(['is_admin' => true]);
        $categoria = Categoria::create(['nombre' => 'Motor', 'estado' => true]);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Bujía',
            'referencia' => 'BU-002',
            'precio' => 28000,
            'stock' => 1,
            'estado' => true,
        ]);
        $cliente = Cliente::create([
            'nombre' => 'Cliente',
            'nit_o_cedula' => '987654321',
            'telefono' => '3007654321',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá',
            'direccion' => 'Carrera 1 # 2-3',
        ]);
        $headers = ['Authorization' => 'Bearer '.$seller->createToken('test')->plainTextToken];

        $this->postJson('/api/v1/pedidos', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['producto_id' => $producto->id, 'cantidad' => 2],
            ],
        ], $headers)->assertUnprocessable();

        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 1]);
    }
}
