<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venda extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente',
        'total',
        'lucro',
        'status'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'lucro' => 'decimal:2',
    ];

    public function itens()
    {
        return $this->hasMany(ItemVenda::class);
    }
}
