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
        Schema::create('transfer_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->enum('method',['manual','automatic']);
            $table->integer('provider_transfer_id');
            $table->string('response_data');
            $table->integer('request_withdraw_id');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_withdrawals');
    }
};
