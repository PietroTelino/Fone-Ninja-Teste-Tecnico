<?php

namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VendaController extends Controller
{
    public function index(): JsonResponse
    {
        $vendas = Venda::with('itens.produto')->orderByDesc('created_at')->get();
        return response()->json($vendas);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'cliente' => 'required|string|min:3',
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
            $lucroTotal = 0;
            $itens = [];

            foreach ($data['produtos'] as $item) {
                $produto = Produto::lockForUpdate()->findOrFail($item['id']);

                if ($produto->estoque < $item['quantidade']) {
                    return response()->json([
                        'message' => "Estoque insuficiente para o produto: {$produto->nome}. Disponível: {$produto->estoque}"
                    ], 422);
                }

                $subtotal = $item['quantidade'] * $item['preco_unitario'];
                $custo = $item['quantidade'] * $produto->custo_medio;
                $lucro = $subtotal - $custo;
                $total += $subtotal;
                $lucroTotal += $lucro;

                $itens[] = [
                    'produto_id' => $produto->id,
                    'quantidade' => $item['quantidade'],
                    'preco_unitario' => $item['preco_unitario'],
                    'custo_medio_snapshot' => $produto->custo_medio,
                    'subtotal' => $subtotal,
                    'lucro' => $lucro,
                    'produto' => $produto,
                ];
            }

            foreach ($itens as $item) {
                $item['produto']->decrement('estoque', $item['quantidade']);
            }

            $venda = Venda::create([
                'cliente' => $data['cliente'],
                'total' => $total,
                'lucro' => $lucroTotal,
                'status' => 'ativa',
            ]);

            foreach ($itens as $item) {
                $venda->itens()->create([
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'preco_unitario' => $item['preco_unitario'],
                    'custo_medio_snapshot' => $item['custo_medio_snapshot'],
                    'subtotal' => $item['subtotal'],
                    'lucro' => $item['lucro'],
                ]);
            }

            return response()->json([
                'venda' => $venda->load('itens.produto'),
                'total' => $total,
                'lucro' => $lucroTotal,
            ], 201);
        });
    }

    public function show(int $id): JsonResponse
    {
        $venda = Venda::with('itens.produto')->findOrFail($id);
        return response()->json($venda);
    }

    public function cancelar(int $id): JsonResponse
    {
        $venda = Venda::with('itens')->findOrFail($id);

        if ($venda->status === 'cancelada') {
            return response()->json(['message' => 'Venda já está cancelada.'], 400);
        }

        return DB::transaction(function () use ($venda) {
            foreach ($venda->itens as $item) {
                $produto = Produto::lockForUpdate()->findOrFail($item->produto_id);

                $produto->increment('estoque', $item->quantidade);
            }

            $venda->update(['status' => 'cancelada']);

            return response()->json(['message' => 'Venda cancelada com sucesso.', 'venda' => $venda]);
        });
    }
}
