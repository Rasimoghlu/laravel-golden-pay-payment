<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('golden_pay_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('payment_key', 36)->unique();
            $table->string('order_id')->index();
            $table->decimal('amount', 10, 2);
            $table->string('status')->index()->default('pending');
            $table->string('merchant_name')->nullable();
            $table->string('card_number', 19)->nullable();
            $table->string('rrn', 20)->nullable();
            $table->string('payment_date', 19)->nullable();
            $table->string('description', 500)->nullable();
            $table->string('language', 2)->nullable();
            $table->string('pay_page_url', 2048)->nullable();
            $table->integer('check_count')->default(0);
            $table->json('raw_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('golden_pay_transactions');
    }
};
