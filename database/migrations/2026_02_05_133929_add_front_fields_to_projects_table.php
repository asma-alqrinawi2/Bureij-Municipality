<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

    Schema::table('projects', function (Blueprint $table) {
        if (!Schema::hasColumn('projects', 'is_published')) {
            $table->boolean('is_published')->default(true)->after('image');
        } else {

        }

        if (!Schema::hasColumn('projects', 'published_at')) {
            $table->timestamp('published_at')->nullable()->after('is_published');
        }

        if (!Schema::hasColumn('projects', 'project_type')) {
            $table->string('project_type')->nullable()->after('title');
        }

        if (!Schema::hasColumn('projects', 'goals')) {
            $table->text('goals')->nullable()->after('description');
        }

        if (!Schema::hasColumn('projects', 'funding_source')) {
            $table->string('funding_source')->nullable()->after('region');
        }

        if (!Schema::hasColumn('projects', 'budget')) {
            $table->decimal('budget', 12, 2)->nullable()->after('funding_source');
        }

        if (!Schema::hasColumn('projects', 'start_date')) {
            $table->date('start_date')->nullable()->after('budget');
        }

        if (!Schema::hasColumn('projects', 'end_date')) {
            $table->date('end_date')->nullable()->after('start_date');
        }

        if (!Schema::hasColumn('projects', 'gallery')) {
            $table->json('gallery')->nullable()->after('image');
        }
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            //
        });
    }
};
