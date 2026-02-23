<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->string('category')->nullable();
            $table->string('summary', 255)->nullable();
            $table->text('content')->nullable();

            $table->string('image')->nullable();
            $table->json('attachments')->nullable();

            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();

            $table->date('expires_at')->nullable();
            $table->string('external_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
