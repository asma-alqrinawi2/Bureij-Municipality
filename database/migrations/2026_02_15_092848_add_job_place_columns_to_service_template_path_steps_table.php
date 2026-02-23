<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('service_template_path_steps', function (Blueprint $table) {

            if (! Schema::hasColumn('service_template_path_steps', 'job_place_id')) {
                $table->unsignedBigInteger('job_place_id')->nullable()->after('service_template_id');
            }


            if (! Schema::hasColumn('service_template_path_steps', 'job_place_name')) {
                $table->string('job_place_name')->nullable()->after('job_place_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('service_template_path_steps', function (Blueprint $table) {
            if (Schema::hasColumn('service_template_path_steps', 'job_place_name')) {
                $table->dropColumn('job_place_name');
            }

            if (Schema::hasColumn('service_template_path_steps', 'job_place_id')) {
                $table->dropColumn('job_place_id');
            }
        });
    }
};
