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
        Schema::create('personnel_positions', function (Blueprint $table) {
            $table->id();
            $table->string('position_code')->unique();
            $table->string('position_name');
            $table->boolean('is_default')->default(false);
            $table->foreignId('parent_position_id')->nullable()->constrained('personnel_positions')->onDelete('set null');
            $table->foreignId('company_id')->nullable()->constrained('personnel_companies')->onDelete('set null');
            $table->boolean('status')->default(true);
            $table->foreignId('created_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_positions');
    }
};
