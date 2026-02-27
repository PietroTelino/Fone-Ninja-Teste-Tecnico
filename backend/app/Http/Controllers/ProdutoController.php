<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ProdutoController extends Controller
{
    public function index(): JsonResponse
    {
        $produtos = Produto::all();
        return response()->json($produtos);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'nome' => 'required|string|min:3',
                'preco_venda' => 'required|numeric|min:0.01',
            ]);

            $produto = Produto::create([
                'nome' => $data['nome'],
                'preco_venda' => $data['preco_venda'],
                'custo_medio' => 0,
                'estoque' => 0,
            ]);

            return response()->json($produto, 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        $produto = Produto::findOrFail($id);
        return response()->json($produto);
    }
}
