<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Transaction', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id'); 
            $table->enum('type', ['IN', 'OUT']); 
            $table->integer('quantity'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Transaction');
    }
};
