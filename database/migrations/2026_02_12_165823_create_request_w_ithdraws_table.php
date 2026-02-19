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
        Schema::create('request_w_ithdraws', function (Blueprint $table) {
            $table->id();
            $table->float('amount_toman');
            $table->enum('status', ['pending', 'accepted', 'rejected']);
            $table->string('wallet_transaction_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_w_ithdraws');
    }
};
