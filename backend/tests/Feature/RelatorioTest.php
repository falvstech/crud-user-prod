<?php

namespace Tests\Feature;

use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelatorioTest extends TestCase
{
    use RefreshDatabase;

    public function test_relatorio_sql(): void
    {
        $admin = User::create([
            'nome' => 'Admin',
            'cpf' => '000.000.000-00',
            'email' => 'admin@email.com',
            'password' => 'admin',
            'is_admin' => true,
        ]);

        $cliente = User::create([
            'nome' => 'Cliente Teste',
            'cpf' => '123.456.789-09',
            'email' => 'cliente@email.com',
            'password' => '123456',
        ]);

        Produto::create(['nome' => 'Produto A', 'preco' => 100.00, 'user_id' => $cliente->id]);
        Produto::create(['nome' => 'Produto B', 'preco' => 200.00, 'user_id' => $cliente->id]);

        $this->actingAs($admin, 'sanctum');

        $response = $this->getJson('/api/relatorio-sql');

        $response->assertStatus(200);

        $dados = $response->json();
        $this->assertNotEmpty($dados);
    }
}
