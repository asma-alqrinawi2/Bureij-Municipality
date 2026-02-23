<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('footers', function (Blueprint $table) {
            $table->json('links_1')->nullable();       // روابط مهمة
            $table->json('links_2')->nullable();       // صفحات تعريفية
            $table->json('social_links')->nullable();  // روابط التواصل
        });
    }

    public function down(): void
    {
        Schema::table('footers', function (Blueprint $table) {
            $table->dropColumn(['links_1', 'links_2', 'social_links']);
        });
    }
};
