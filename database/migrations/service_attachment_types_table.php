<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_attachment_types', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_template_id')
                ->constrained('service_templates')
                ->cascadeOnDelete();

            $table->foreignId('attachment_type_id')
                ->constrained('attachment_types')
                ->cascadeOnDelete();

            $table->string('name')->nullable();
            $table->boolean('request_pervious')->default(false);
            $table->boolean('is_required')->default(false);

            $table->string('status')->default('enabled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_attachment_types');
    }
};
