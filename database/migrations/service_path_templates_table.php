<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_path_templates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_path_type_template_id')
                ->constrained('service_path_type_templates')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('version')->nullable();
            $table->string('user_level')->nullable();

            $table->text('accept_conditions')->nullable();
            $table->string('accept_conditions_title')->nullable();
            $table->string('accept_conditions_checkbox')->nullable();
            $table->string('header_image')->nullable();

            $table->string('status')->default('enabled');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_path_templates');
    }
};
