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
        if (! Schema::hasColumn('matches', 'stream_url')) {
            return;
        }

        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn('stream_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('matches', 'stream_url')) {
            return;
        }

        Schema::table('matches', function (Blueprint $table) {
            $table->string('stream_url')->nullable();
        });
    }
};
