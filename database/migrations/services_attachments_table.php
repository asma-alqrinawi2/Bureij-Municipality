<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_template_id')
                ->constrained('service_templates')
                ->cascadeOnDelete();

            $table->foreignId('attachment_type_id')
                ->constrained('attachment_types')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('request_id')->nullable();

            $table->string('name')->nullable();
            $table->string('type')->nullable();
            $table->string('file')->nullable();

            $table->boolean('required')->default(false);
            $table->string('status')->default('enabled');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services_attachments');
    }
};
