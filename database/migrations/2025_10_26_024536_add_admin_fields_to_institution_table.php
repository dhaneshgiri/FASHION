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
            $table->string('logo')->nullable()->after('image');
            $table->text('about_text')->nullable()->after('logo');
            $table->string('about_image')->nullable()->after('about_text');
            $table->string('leadership_message_type')->nullable()->after('about_image');
            $table->text('leadership_message')->nullable()->after('leadership_message_type');
            $table->string('email')->nullable()->after('leadership_message');
            $table->string('facebook_url')->nullable()->after('email');
            $table->string('instagram_url')->nullable()->after('facebook_url');
            $table->string('linkedin_url')->nullable()->after('instagram_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('institution', function (Blueprint $table) {
            $table->dropColumn([
                'logo', 
                'about_text', 
                'about_image', 
                'leadership_message_type', 
                'leadership_message',
                'email',
                'facebook_url',
                'instagram_url',
                'linkedin_url'
            ]);
        });
    }
};