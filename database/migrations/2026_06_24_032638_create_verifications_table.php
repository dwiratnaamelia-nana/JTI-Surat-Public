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
        Schema::create('verifications', function (Blueprint $table) {
            $table->string('id', 40)->primary();
            $table->string('type', 40);
            $table->string('model_id', 40);
            $table->string('code', 125);
            $table->text('data')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();
            $table->index(['model_id', 'type'], 'verifications|model_id-type');
            $table->index(['type', 'code'], 'verifications|type-code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifications');
    }
};
