<?php

namespace Tests\Feature;

use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdutoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nome' => 'Admin',
            'cpf' => '000.000.000-00',
            'email' => 'admin@email.com',
            'password' => 'admin',
            'is_admin' => true,
        ]);

        $this->cliente = User::create([
            'nome' => 'Cliente Teste',
            'cpf' => '123.456.789-09',
            'email' => 'cliente@email.com',
            'password' => '123456',
        ]);

        $this->actingAs($this->admin, 'sanctum');
    }

    public function test_listar_produtos_do_usuario(): void
    {
        Produto::create([
            'nome' => 'Produto Teste',
            'preco' => 99.90,
            'user_id' => $this->cliente->id,
        ]);

        $response = $this->getJson("/api/usuarios/{$this->cliente->id}/produtos");

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_criar_produto(): void
    {
        $response = $this->postJson("/api/usuarios/{$this->cliente->id}/produtos", [
            'nome' => 'Notebook Dell',
            'preco' => 3499.90,
            'descricao' => 'Notebook 15 polegadas',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['nome' => 'Notebook Dell']);
    }

    public function test_atualizar_produto(): void
    {
        $produto = Produto::create([
            'nome' => 'Produto Original',
            'preco' => 100.00,
            'user_id' => $this->cliente->id,
        ]);

        $response = $this->putJson(
            "/api/usuarios/{$this->cliente->id}/produtos/{$produto->id}",
            [
                'nome' => 'Produto Atualizado',
                'preco' => 150.00,
            ]
        );

        $response->assertStatus(200)
            ->assertJsonFragment(['nome' => 'Produto Atualizado']);
    }

    public function test_excluir_produto(): void
    {
        $produto = Produto::create([
            'nome' => 'Para Excluir',
            'preco' => 50.00,
            'user_id' => $this->cliente->id,
        ]);

        $response = $this->deleteJson(
            "/api/usuarios/{$this->cliente->id}/produtos/{$produto->id}"
        );

        $response->assertStatus(204);
        $this->assertDatabaseMissing('produtos', ['id' => $produto->id]);
    }

    public function test_validacao_criar_produto(): void
    {
        $response = $this->postJson("/api/usuarios/{$this->cliente->id}/produtos", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nome', 'preco']);
    }
}
