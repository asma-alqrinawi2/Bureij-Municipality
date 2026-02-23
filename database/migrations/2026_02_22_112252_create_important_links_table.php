<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('important_links', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('desc')->nullable();

            // file | link | site (مثل الكود عندك)
            $table->enum('type', ['file','link','site'])->default('site');

            // للرابط الخارجي/الداخلي
            $table->string('url')->nullable();

            // للملف (يُحفظ في storage)
            $table->string('file_path')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('important_links');
    }
};
