<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('council_pages', function (Blueprint $table) {
            $table->id();
            $table->string('council_type')->unique();
            $table->string('title');
            $table->longText('about')->nullable();
            $table->longText('structure')->nullable();
            $table->string('hero_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('council_pages');
    }
};
