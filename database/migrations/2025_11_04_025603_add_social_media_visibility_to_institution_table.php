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
            $table->boolean('show_facebook')->default(true)->after('facebook_url');
            $table->boolean('show_instagram')->default(true)->after('instagram_url');
            $table->boolean('show_linkedin')->default(true)->after('linkedin_url');
            $table->boolean('show_website')->default(true)->after('website');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('institution', function (Blueprint $table) {
            $table->dropColumn(['show_facebook', 'show_instagram', 'show_linkedin', 'show_website']);
        });
    }
};
