<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('institution', function (Blueprint $table) {
            $table->id();
            $table->string('institution_type')->nullable(); // e.g. college, academy
            $table->string('name'); // institution name
            $table->text('welcome_note')->nullable();
            $table->string('founder')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('college')->nullable();
            $table->string('website')->nullable();
            $table->text('map')->nullable(); // embed code or JSON lat/lng

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('institution');
    }
};
