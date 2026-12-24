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
        if (! Schema::hasColumn('matches', 'locked_at')) {
            return;
        }

        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn('locked_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('matches', 'locked_at')) {
            return;
        }

        Schema::table('matches', function (Blueprint $table) {
            $table->timestamp('locked_at')->nullable();
        });
    }
};
