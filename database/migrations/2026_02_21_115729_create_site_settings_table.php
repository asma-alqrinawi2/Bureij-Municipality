<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('footers', function (Blueprint $table) {
            $table->id();


            $table->string('about_title')->default('عن البلدية');
            $table->text('about_text')->nullable();

            // Column titles for links
            $table->string('links_1_title')->default('روابط مهمة');
            $table->string('links_2_title')->default('صفحات تعريفية');

            // Column 4: Contact
            $table->string('contact_title')->default('تواصل معنا');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // Social links
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();
            $table->string('instagram')->nullable();

            // Bottom copyright
            $table->string('copyright')
                ->default('كافة الحقوق محفوظة © بلدية البريج');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footers');
    }
};
