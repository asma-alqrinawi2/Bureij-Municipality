<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_templates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_category_id')
                ->constrained('service_categories')
                ->cascadeOnDelete();

            $table->foreignId('service_path_template_id')
                ->nullable()
                ->constrained('service_path_templates')
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->nullable()->unique();

            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->longText('details')->nullable();
            $table->longText('additional_data_form')->nullable();

            $table->decimal('service_fees', 12, 2)->default(0);
            $table->unsignedSmallInteger('work_days')->default(0);

            $table->boolean('is_shown_in_citizen')->default(false);
            $table->boolean('is_shown_in_website')->default(true);

            $table->string('status')->default('enabled');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_templates');
    }
};
