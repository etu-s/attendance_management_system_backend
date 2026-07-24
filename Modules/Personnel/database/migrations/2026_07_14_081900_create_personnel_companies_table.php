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
        Schema::create('personnel_companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_code')->unique();
            $table->string('company_name');
            $table->boolean('is_default')->default(false);
            $table->text('address')->nullable();
            $table->string('email')->nullable();
            $table->string('fax')->nullable();
            $table->string('logo')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->boolean('status')->default(true);
            $table->foreignId('create_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_companies');
    }
};
