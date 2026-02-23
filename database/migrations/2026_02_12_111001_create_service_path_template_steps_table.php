<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_path_template_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_path_template_id')
                ->constrained('service_path_templates')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('step_no');

            $table->foreignId('job_place_id')
                ->nullable()
                ->constrained('job_places')
                ->nullOnDelete();

            $table->string('job_place_name')->nullable();

            $table->enum('action', ['قبول', 'تحويل'])->default('تحويل');

            $table->timestamps();

            $table->unique(['service_path_template_id', 'step_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_path_template_steps');
    }
};
