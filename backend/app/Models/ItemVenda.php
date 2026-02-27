<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemVenda extends Model
{
    protected $fillable = [
        'venda_id',
        'produto_id',
        'quantidade',
        'preco_unitario',
        'custo_medio_snapshot',
        'subtotal',
        'lucro'
    ];

    protected $casts = [
        'preco_unitario' => 'decimal:2',
        'custo_medio_snapshot' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'lucro' => 'decimal:2',
        'quantidade' => 'integer',
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    public function venda()
    {
        return $this->belongsTo(Venda::class);
    }
}
