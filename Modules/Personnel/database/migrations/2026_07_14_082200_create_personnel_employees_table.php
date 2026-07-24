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
        Schema::create('personnel_employees', function (Blueprint $table) {
            $table->id();
            $table->string('emp_code')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('photo')->nullable();
            $table->string('gender');
            $table->date('birthday')->nullable();
            $table->text('address')->nullable();
            $table->date('hire_date')->nullable();
            $table->string('emp_type');
            $table->boolean('status')->default(true);
            $table->foreignId('department_id')->nullable()->constrained('personnel_departments')->onDelete('set null');
            $table->foreignId('position_id')->nullable()->constrained('personnel_positions')->onDelete('set null');
            $table->foreignId('company_id')->nullable()->constrained('personnel_companies')->onDelete('set null');
            $table->foreignId('area_id')->nullable()->constrained('personnel_areas')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // Add foreign key constraint for department_manager_id on departments table now that personnel_employees exists
        Schema::table('personnel_departments', function (Blueprint $table) {
            $table->foreign('department_manager_id')->references('id')->on('personnel_employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnel_departments', function (Blueprint $table) {
            $table->dropForeign(['department_manager_id']);
        });

        Schema::dropIfExists('personnel_employees');
    }
};
