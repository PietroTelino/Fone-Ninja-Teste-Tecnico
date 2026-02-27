<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'preco_venda',
        'custo_medio',
        'estoque'
    ];

    protected $casts = [
        'preco_venda' => 'decimal:2',
        'custo_medio' => 'decimal:2',
        'estoque' => 'integer',
    ];

    public function itensCompra()
    {
        return $this->hasMany(ItemCompra::class);
    }

    public function itensVenda()
    {
        return $this->hasMany(ItemVenda::class);
    }
}
