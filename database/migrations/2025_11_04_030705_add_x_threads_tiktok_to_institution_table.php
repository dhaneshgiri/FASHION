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
        Schema::table('institution', function (Blueprint $table) {
            $table->string('x_url')->nullable()->after('linkedin_url');
            $table->string('threads_url')->nullable()->after('x_url');
            $table->string('tiktok_url')->nullable()->after('threads_url');
            $table->boolean('show_x')->default(true)->after('x_url');
            $table->boolean('show_threads')->default(true)->after('threads_url');
            $table->boolean('show_tiktok')->default(true)->after('tiktok_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('institution', function (Blueprint $table) {
            $table->dropColumn(['x_url', 'threads_url', 'tiktok_url', 'show_x', 'show_threads', 'show_tiktok']);
        });
    }
};
