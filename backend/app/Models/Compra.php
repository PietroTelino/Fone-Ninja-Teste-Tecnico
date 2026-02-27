<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Compra extends Model
{
    use HasFactory;

    protected $fillable = [
        'fornecedor',
        'total'
    ];

    protected $casts = [
        'total' => 'decimal:2'
    ];

    public function itens()
    {
        return $this->hasMany(ItemCompra::class);
    }
}
