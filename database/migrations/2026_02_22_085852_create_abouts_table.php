<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();

            $table->string('page_title')->default('عن البلدية'); // عنوان الصفحة
            $table->string('hero_image')->nullable();            // صورة أعلى الصفحة

            $table->text('intro_1')->nullable(); // الفقرة الأولى
            $table->text('intro_2')->nullable(); // الفقرة الثانية

            $table->string('vision_title')->default('الرؤية');
            $table->text('vision_text')->nullable();

            $table->string('mission_title')->default('الرسالة');
            $table->text('mission_text')->nullable();

            $table->json('objectives')->nullable();      // أهداف البلدية (قائمة)
            $table->json('important_links')->nullable(); // روابط مهمة (قائمة)

            $table->boolean('show_services_section')->default(true); // إظهار قسم الخدمات
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
