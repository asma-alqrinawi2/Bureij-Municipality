<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        if (! Schema::hasColumn('council_activities', 'image_paths')) {
            Schema::table('council_activities', function (Blueprint $table) {
                $table->text('image_paths')->nullable();
            });
        }
    }

    public function down(): void
    {

        if (Schema::hasColumn('council_activities', 'image_paths')) {
            Schema::table('council_activities', function (Blueprint $table) {
                $table->dropColumn('image_paths');
            });
        }
    }
};
