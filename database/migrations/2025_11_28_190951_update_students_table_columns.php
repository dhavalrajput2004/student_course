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
        Schema::table('students', function (Blueprint $table) {
            // Rename columns to match frontend
            $table->renameColumn('phone_number', 'phone');
            $table->renameColumn('email_address', 'email');
            
            // Add new columns if they don't exist
            $table->string('er_number', 50)->nullable()->change();
            $table->string('student_image')->nullable()->change();
            $table->text('address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Revert column names
            $table->renameColumn('phone', 'phone_number');
            $table->renameColumn('email', 'email_address');
            
            // Revert column changes
            $table->string('er_number')->change();
            $table->string('student_image')->change();
            $table->text('address')->change();
        });
    }
};
