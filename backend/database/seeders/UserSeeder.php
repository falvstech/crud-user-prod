<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nome' => 'Administrador',
            'cpf' => '000.000.000-00',
            'email' => 'admin@email.com',
            'password' => 'admin',
            'is_admin' => true,
            'created_at' => Carbon::parse('2025-01-01'),
            'updated_at' => Carbon::parse('2025-01-01'),
        ]);

        $clientes = [
            'Maria Silva', 'Joao Santos', 'Ana Oliveira', 'Carlos Pereira',
            'Fernanda Costa', 'Rafael Souza', 'Julia Lima', 'Pedro Almeida',
            'Beatriz Ferreira', 'Lucas Ribeiro', 'Camila Rocha', 'Bruno Martins',
            'Larissa Gomes', 'Diego Nascimento', 'Patricia Araujo', 'Thiago Barbosa',
            'Amanda Cardoso', 'Felipe Correia', 'Vanessa Dias', 'Gustavo Fernandes',
            'Isabela Mendes', 'Roberto Moreira', 'Natalia Nunes', 'Marcelo Pinto',
            'Daniela Ramos', 'Leandro Teixeira', 'Priscila Vieira', 'Eduardo Castro',
            'Renata Cunha', 'Andre Lopes', 'Monica Freitas', 'Rodrigo Carvalho',
            'Simone Azevedo', 'Gabriel Monteiro', 'Tatiana Reis', 'Vinicius Duarte',
            'Claudia Fonseca', 'Marcos Melo', 'Aline Tavares', 'Paulo Batista',
            'Sandra Cavalcanti', 'Leonardo Pires', 'Cristiane Borges', 'Fabio Campos',
            'Elaine Machado', 'Alexandre Medeiros', 'Luciana Brito', 'Ricardo Aguiar',
            'Carla Nogueira', 'Henrique Pacheco',
        ];

        $baseDate = Carbon::parse('2025-03-01');

        foreach ($clientes as $i => $nome) {
            $partes = explode(' ', strtolower($nome));
            $email = $partes[0] . '.' . $partes[1] . '@email.com';
            $cpfNum = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            $cpf = "{$cpfNum}.{$cpfNum}.{$cpfNum}-{$cpfNum}";

            $createdAt = $baseDate->copy()->addDays(rand(0, 365));

            User::create([
                'nome' => $nome,
                'cpf' => $cpf,
                'email' => $email,
                'password' => '123456',
                'is_admin' => false,
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addDays(rand(0, 30)),
            ]);
        }
    }
}
