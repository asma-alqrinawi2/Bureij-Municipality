<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('council_members', function (Blueprint $table) {
            $table->string('council_type')->default('municipal')->after('id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('council_members', function (Blueprint $table) {
            $table->dropColumn('council_type');
        });
    }
};
