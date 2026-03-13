<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {

            // usuario que registra la venta
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete()
                  ->after('cliente_id');

            // medio de pago
            $table->string('medio_pago')
                  ->after('fecha');

            // estado de la venta
            $table->enum('estado', ['emitida','pagada','anulada'])
                  ->default('emitida')
                  ->after('total');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            $table->dropColumn('medio_pago');
            $table->dropColumn('estado');

        });
    }
};
