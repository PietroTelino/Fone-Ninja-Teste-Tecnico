<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Produto;
use App\Models\ItemCompra;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    public function index(): JsonResponse
    {
        $compras = Compra::with('itens.produto')->orderByDesc('created_at')->get();
        return response()->json($compras);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'fornecedor' => 'required|string|min:3',
                'produtos' => 'required|array|min:1',
                'produtos.*.id' => 'required|integer|exists:produtos,id',
                'produtos.*.quantidade' => 'required|integer|min:1',
                'produtos.*.preco_unitario' => 'required|numeric|min:0.01',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        return DB::transaction(function () use ($data) {
            $total = 0;
            $itens = [];

            foreach ($data['produtos'] as $item) {
                $produto = Produto::lockForUpdate()->findOrFail($item['id']);
                $subtotal = $item['quantidade'] * $item['preco_unitario'];
                $total += $subtotal;

                $estoqueAtual = $produto->estoque;
                $custoAtual = $produto->custo_medio;
                $novaQtd = $item['quantidade'];
                $novoCusto = $item['preco_unitario'];
                $totalQtd = $estoqueAtual + $novaQtd;
                $novoCustoMedio = $totalQtd > 0
                    ? (($estoqueAtual * $custoAtual) + ($novaQtd * $novoCusto)) / $totalQtd
                    : $novoCusto;

                $produto->update([
                    'estoque' => $totalQtd,
                    'custo_medio' => $novoCustoMedio,
                ]);

                $itens[] = [
                    'produto_id' => $produto->id,
                    'quantidade' => $novaQtd,
                    'preco_unitario' => $novoCusto,
                    'subtotal' => $subtotal,
                ];
            }

            $compra = Compra::create([
                'fornecedor' => $data['fornecedor'],
                'total' => $total,
            ]);

            foreach ($itens as $item) {
                $compra->itens()->create($item);
            }

            return response()->json($compra->load('itens.produto'), 201);
        });
    }

    public function show(int $id): JsonResponse
    {
        $compra = Compra::with('itens.produto')->findOrFail($id);
        return response()->json($compra);
    }
}
