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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 40);
            $table->string('model_id', 40);
            $table->text('data')->nullable();
            $table->dateTime('read_at')->nullable();
            $table->timestamps();
            $table->index(['model_id', 'type'], 'notifications|model_id-type');
            $table->index(['type'], 'notifications|type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
