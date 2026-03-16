<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $resumo = DB::select("
            SELECT
                (SELECT COUNT(*) FROM users WHERE is_admin = false) AS total_clientes,
                (SELECT COUNT(*) FROM produtos) AS total_produtos,
                (SELECT COALESCE(AVG(preco), 0) FROM produtos) AS ticket_medio,
                (SELECT COALESCE(SUM(preco), 0) FROM produtos) AS faturamento_total
        ")[0];

        $clientesPorMes = DB::select("
            SELECT
                TO_CHAR(created_at, 'YYYY-MM') AS mes,
                COUNT(*) AS total
            FROM users
            WHERE is_admin = false
            GROUP BY mes
            ORDER BY mes
        ");

        $produtosPorFaixa = DB::select("
            SELECT
                CASE
                    WHEN preco BETWEEN 0 AND 50 THEN 'R$ 0 - R$ 50'
                    WHEN preco BETWEEN 50.01 AND 200 THEN 'R$ 50 - R$ 200'
                    WHEN preco BETWEEN 200.01 AND 1000 THEN 'R$ 200 - R$ 1.000'
                    WHEN preco > 1000 THEN 'Acima de R$ 1.000'
                END AS faixa,
                COUNT(*) AS quantidade,
                COALESCE(SUM(preco), 0) AS valor_total
            FROM produtos
            GROUP BY faixa
            ORDER BY MIN(preco)
        ");

        $topClientes = DB::select("
            SELECT
                u.nome,
                COUNT(p.id) AS total_produtos,
                COALESCE(SUM(p.preco), 0) AS valor_total
            FROM users u
            INNER JOIN produtos p ON p.user_id = u.id
            WHERE u.is_admin = false
            GROUP BY u.id, u.nome
            ORDER BY valor_total DESC
            LIMIT 10
        ");

        $topProdutos = DB::select("
            SELECT
                p.nome,
                COUNT(*) AS vezes_vendido,
                p.preco,
                COUNT(*) * p.preco AS receita_total
            FROM produtos p
            GROUP BY p.nome, p.preco
            ORDER BY vezes_vendido DESC, receita_total DESC
            LIMIT 10
        ");

        return response()->json([
            'resumo' => $resumo,
            'clientes_por_mes' => $clientesPorMes,
            'produtos_por_faixa' => $produtosPorFaixa,
            'top_clientes' => $topClientes,
            'top_produtos' => $topProdutos,
        ]);
    }
}
