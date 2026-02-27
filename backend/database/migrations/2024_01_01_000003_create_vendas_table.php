<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendas', function (Blueprint $table) {
            $table->id();
            $table->string('cliente');
            $table->decimal('total', 10, 2);
            $table->decimal('lucro', 10, 2);
            $table->string('status')->default('ativa');
            $table->timestamps();
        });

        Schema::create('item_vendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venda_id')->constrained('vendas')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos');
            $table->integer('quantidade');
            $table->decimal('preco_unitario', 10, 2);
            $table->decimal('custo_medio_snapshot', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('lucro', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_vendas');
        Schema::dropIfExists('vendas');
    }
};
