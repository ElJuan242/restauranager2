<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('category', 50)->default('general');
            $table->decimal('quantity', 10, 2)->default(0);
            $table->string('unit', 30)->default('unidades'); // unidades, kg, litros, etc.
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('min_stock', 10, 2)->default(0); // alerta stock mínimo
            $table->boolean('active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
