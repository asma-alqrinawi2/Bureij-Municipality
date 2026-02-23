<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('service_template_path_steps', function (Blueprint $table) {
            $table->foreignId('job_place_id')
                ->nullable()
                ->constrained('job_places')
                ->nullOnDelete()
                ->after('service_template_id');

            $table->string('job_place_name')->nullable()->after('job_place_id');
        });
    }

    public function down(): void
    {
        Schema::table('service_template_path_steps', function (Blueprint $table) {
            $table->dropConstrainedForeignId('job_place_id');
            $table->dropColumn('job_place_name');
        });
    }
};
