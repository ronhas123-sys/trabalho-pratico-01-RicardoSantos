<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
        });

        Schema::rename('collections', 'podcasts');
        Schema::rename('products', 'episodes');

        Schema::table('episodes', function (Blueprint $table) {
            $table->renameColumn('collection_id', 'podcast_id');
        });

        Schema::table('episodes', function (Blueprint $table) {
            $table->foreign('podcast_id')->references('id')->on('podcasts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            $table->dropForeign(['podcast_id']);
            $table->renameColumn('podcast_id', 'collection_id');
        });

        Schema::rename('episodes', 'products');
        Schema::rename('podcasts', 'collections');

        Schema::table('products', function (Blueprint $table) {
            $table->foreign('collection_id')->references('id')->on('collections')->cascadeOnDelete();
        });
    }
};
