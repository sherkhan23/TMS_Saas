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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // тут конечно было просто свзяать на урове моделей, но решил сделать так, так как это SaaS
            $table->foreignId('tenant_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('external_id')->nullable();
            // вроде external_id должен быть уникален в рамках tenant
            $table->unique(['tenant_id', 'external_id']);
            $table->string('customer_name');
            $table->string('phone');
            $table->string('pickup_address');
            $table->string('delivery_address');
            $table->dateTime('delivery_date');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
