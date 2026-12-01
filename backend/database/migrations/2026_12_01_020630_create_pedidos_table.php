<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
            Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->string('estado', 20)->default('PENDIENTE');
            $table->decimal('total', 12, 2)->default(0);
            $table->dateTime('fecha')->useCurrent();
            $table->timestamps();

            $table->index(['usuario_id', 'estado']);
        });

        DB::statement("ALTER TABLE pedidos ADD CONSTRAINT ck_pedidos_estado CHECK (estado IN ('PENDIENTE','CONFIRMADO','CANCELADO'))");
    }

    
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
