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
        Schema::create('identity__verifications', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('verification_type');
            $table->string('provider');
            $table->string('target_value');
            $table->enum('status',['pending','success','failed'])->default('pending');
            $table->string('reference_id');
            $table->string('response_data');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identity__verifications');
    }
};
