<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    public function index()
    {
        $relatorio = DB::select("
            SELECT
                u.id,
                u.nome,
                COUNT(p.id) AS total_produtos,
                COALESCE(AVG(p.preco), 0) AS media_preco,
                COALESCE(SUM(p.preco), 0) AS valor_total,
                COALESCE(MAX(p.preco), 0) AS produto_mais_caro
            FROM users u
            LEFT JOIN produtos p ON p.user_id = u.id
            GROUP BY u.id, u.nome
            ORDER BY total_produtos DESC
        ");

        return response()->json($relatorio);
    }
}
