<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('original_url');
            $table->string('slug', 64)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
//             •	id
// •	user_id
// •	original_url
// •	slug
// •	expires_at
// •	is_active
// •	created_at
// •	updated_at

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
