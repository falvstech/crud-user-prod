<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Models\Produto;
use App\Models\User;

class ProdutoController extends Controller
{
    public function index(User $usuario)
    {
        return $usuario->produtos()->paginate(10);
    }

    public function store(ProdutoRequest $request, User $usuario)
    {
        $produto = $usuario->produtos()->create($request->validated());

        return response()->json($produto, 201);
    }

    public function show(User $usuario, Produto $produto)
    {
        return $produto;
    }

    public function update(ProdutoRequest $request, User $usuario, Produto $produto)
    {
        $produto->update($request->validated());

        return response()->json($produto);
    }

    public function destroy(User $usuario, Produto $produto)
    {
        $produto->delete();

        return response()->json(null, 204);
    }
}
