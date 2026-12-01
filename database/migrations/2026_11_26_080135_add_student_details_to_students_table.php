<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('gender');
            $table->string('course');
            $table->string('year_level');
            $table->string('contact_number')->nullable();
            $table->text('address')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['student_number']);
            $table->dropUnique(['email']);

            $table->dropColumn([
                'student_number',
                'first_name',
                'last_name',
                'email',
                'gender',
                'course',
                'year_level',
                'contact_number',
                'address',
            ]);
        });
    }
};
