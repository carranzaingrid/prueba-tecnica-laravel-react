<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('nombre', 150);
            $table->decimal('precio', 12, 2);
            $table->integer('stock')->default(0);
            $table->string('estado', 20)->default('ACTIVO')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE productos ADD CONSTRAINT ck_productos_stock CHECK (stock >= 0)');
        DB::statement('ALTER TABLE productos ADD CONSTRAINT ck_productos_precio CHECK (precio >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};