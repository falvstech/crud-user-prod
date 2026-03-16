<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    private function criarAdmin(): User
    {
        $admin = User::create([
            'nome' => 'Admin',
            'cpf' => '000.000.000-00',
            'email' => 'admin@email.com',
            'password' => 'admin',
            'is_admin' => true,
        ]);

        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    public function test_listar_usuarios(): void
    {
        $this->criarAdmin();

        $response = $this->getJson('/api/usuarios');

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_criar_usuario(): void
    {
        $this->criarAdmin();

        $response = $this->postJson('/api/usuarios', [
            'nome' => 'Novo Usuario',
            'cpf' => '987.654.321-00',
            'email' => 'novo@email.com',
            'senha' => '123456',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['nome' => 'Novo Usuario']);
    }

    public function test_exibir_usuario(): void
    {
        $this->criarAdmin();

        $cliente = User::create([
            'nome' => 'Cliente Teste',
            'cpf' => '123.456.789-09',
            'email' => 'cliente@email.com',
            'password' => '123456',
        ]);

        $response = $this->getJson("/api/usuarios/{$cliente->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['nome' => 'Cliente Teste']);
    }

    public function test_atualizar_usuario(): void
    {
        $this->criarAdmin();

        $cliente = User::create([
            'nome' => 'Cliente Original',
            'cpf' => '123.456.789-09',
            'email' => 'cliente@email.com',
            'password' => '123456',
        ]);

        $response = $this->putJson("/api/usuarios/{$cliente->id}", [
            'nome' => 'Nome Atualizado',
            'cpf' => '123.456.789-09',
            'email' => 'cliente@email.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['nome' => 'Nome Atualizado']);
    }

    public function test_excluir_usuario(): void
    {
        $this->criarAdmin();

        $cliente = User::create([
            'nome' => 'Para Excluir',
            'cpf' => '111.222.333-44',
            'email' => 'excluir@email.com',
            'password' => '123456',
        ]);

        $response = $this->deleteJson("/api/usuarios/{$cliente->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('users', ['id' => $cliente->id]);
    }

    public function test_validacao_criar_usuario(): void
    {
        $this->criarAdmin();

        $response = $this->postJson('/api/usuarios', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nome', 'cpf', 'email', 'senha']);
    }

    public function test_filtrar_usuarios_por_nome(): void
    {
        $this->criarAdmin();

        User::create([
            'nome' => 'Maria Silva',
            'cpf' => '111.222.333-44',
            'email' => 'maria@email.com',
            'password' => '123456',
        ]);

        $response = $this->getJson('/api/usuarios?search=Maria');

        $response->assertStatus(200);
        $this->assertTrue(
            collect($response->json('data'))->contains('nome', 'Maria Silva')
        );
    }

    public function test_admin_nao_aparece_na_listagem(): void
    {
        $this->criarAdmin();

        $response = $this->getJson('/api/usuarios');

        $response->assertStatus(200);
        $this->assertFalse(
            collect($response->json('data'))->contains('email', 'admin@email.com')
        );
    }
}
