<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->string('tender_number')->nullable();
            $table->string('category')->nullable();
            $table->string('status', 50)->default('مفتوح');
            $table->string('summary', 255)->nullable();
            $table->text('content')->nullable();

            $table->string('submission_location')->nullable();
            $table->timestamp('submission_deadline')->nullable();
            $table->timestamp('opening_at')->nullable();
            $table->string('opening_location')->nullable();
            $table->string('document_fee_text', 120)->nullable();
            $table->string('bid_bond_text', 120)->nullable();

            // ملفات
            $table->string('announcement_file')->nullable();
            $table->string('tender_document_file')->nullable();
            $table->json('attachments')->nullable();

            $table->string('external_url')->nullable();

            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
