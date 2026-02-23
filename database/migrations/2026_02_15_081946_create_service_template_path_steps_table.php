<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_template_path_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_template_id')
                ->constrained('service_templates')
                ->cascadeOnDelete();

            $table->unsignedInteger('step_no')->default(1);
            $table->string('name');

            $table->timestamps();

            $table->unique(['service_template_id', 'step_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_template_path_steps');
    }
};
