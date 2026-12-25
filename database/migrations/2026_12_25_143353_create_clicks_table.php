<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('link_id')->constrained()->cascadeOnDelete();
            $table->char('country', 2)->nullable();
            $table->text('referrer')->nullable();
            $table->string('browser', 50)->nullable();
            $table->char('ip_hash', 64);
            $table->timestamp('visited_at');

            $table->index(['link_id', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clicks');
    }
};
