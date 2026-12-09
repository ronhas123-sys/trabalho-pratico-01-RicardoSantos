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
        Schema::table('products', function (Blueprint $table) {
            $table->string('host_name')->nullable();
            $table->date('published_at')->nullable();
            $table->json('topics')->nullable();
            $table->json('highlights')->nullable();
            $table->longText('transcript')->nullable();
            $table->text('audio_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'host_name',
                'published_at',
                'topics',
                'highlights',
                'transcript',
                'audio_url',
            ]);
        });
    }
};
