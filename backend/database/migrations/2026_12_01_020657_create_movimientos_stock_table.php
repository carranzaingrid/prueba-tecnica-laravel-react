<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('movimientos_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->foreignId('pedido_id')->nullable()->constrained('pedidos');
            $table->string('tipo', 20);      // ENTRADA | SALIDA | RESTITUCION
            $table->integer('cantidad');
            $table->string('motivo', 255)->nullable();
            $table->dateTime('fecha')->useCurrent();
            $table->timestamps();

            $table->index(['producto_id', 'fecha']);
        });

        DB::statement("ALTER TABLE movimientos_stock ADD CONSTRAINT ck_mov_tipo CHECK (tipo IN ('ENTRADA','SALIDA','RESTITUCION'))");
        DB::statement('ALTER TABLE movimientos_stock ADD CONSTRAINT ck_mov_cantidad CHECK (cantidad > 0)');
    }

    
    public function down(): void
    {
        Schema::dropIfExists('movimientos_stock');
    }
};
