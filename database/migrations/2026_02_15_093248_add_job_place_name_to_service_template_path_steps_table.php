<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    if (!Schema::hasColumn('service_template_path_steps', 'job_place_name')) {
        Schema::table('service_template_path_steps', function (Blueprint $table) {
            $table->string('job_place_name')->nullable()->after('job_place_id');
        });
    }
}

public function down(): void
{
    Schema::table('service_template_path_steps', function (Blueprint $table) {
        $table->dropColumn('job_place_name');
    });
}

};
