<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->boolean('show_contact_section')->default(true);

            $table->string('contact_title')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('work_hours')->nullable();

            $table->string('contact_image')->nullable();

            // روابط سوشيال (JSON)
            $table->json('social_links')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->dropColumn([
                'show_contact_section',
                'contact_title',
                'contact_address',
                'contact_phone',
                'contact_email',
                'work_hours',
                'contact_image',
                'social_links',
            ]);
        });
    }
};
