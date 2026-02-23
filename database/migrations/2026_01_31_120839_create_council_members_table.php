<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('council_members', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('position')->nullable();
            $table->string('photo_path')->nullable();

            // تواصل
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->string('national_id')->nullable();
            $table->string('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->longText('education')->nullable();
            $table->longText('experience')->nullable();
            $table->longText('memberships')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('council_members');
    }
};
