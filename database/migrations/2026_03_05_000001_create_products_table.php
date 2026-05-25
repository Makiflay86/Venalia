<?php
// Migración para la tabla de productos con nombre, descripción, precio, estado y búsqueda full-text.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('nombre');
            $table->string('slug')->unique()->nullable();
            $table->text('descripcion');
            $table->decimal('precio', 15, 2);
            $table->string('estado')->default('activo');
            $table->timestamps();

            $table->index('estado');
            $table->index('category_id');
            $table->index('created_at');
            $table->index(['estado', 'category_id']);
            $table->fullText(['nombre', 'descripcion']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
