<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('precio')
                ->default(0);

            $table->string('estado_pago')
                ->default('pendiente');

            $table->string('mp_order_id')
                ->nullable();

            $table->string('mp_payment_id')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn([
                'precio',
                'estado_pago',
                'mp_order_id',
                'mp_payment_id',
            ]);
        });
    }
};
