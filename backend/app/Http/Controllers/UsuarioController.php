<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%");
            });
        }

        return $query->paginate($request->input('per_page', 10));
    }

    public function store(UsuarioRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['senha']);
        unset($data['senha']);

        $user = User::create($data);

        return response()->json($user, 201);
    }

    public function show(User $usuario)
    {
        return $usuario->load('produtos');
    }

    public function update(UsuarioRequest $request, User $usuario)
    {
        $data = $request->validated();

        if (!empty($data['senha'])) {
            $data['password'] = bcrypt($data['senha']);
        }
        unset($data['senha']);

        $usuario->update($data);

        return response()->json($usuario);
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();

        return response()->json(null, 204);
    }
}
