<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 191)->unique();
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('courses')->insert([
            ['code' => 'BSIT', 'name' => 'Bachelor of Science in Information Technology', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'BSHM', 'name' => 'Bachelor of Science in Hospitality Management', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'BSOA', 'name' => 'Bachelor of Science in Office Administration', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'BSBA', 'name' => 'Bachelor of Science in Business Administration', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'CRIM', 'name' => 'Bachelor of Science in Criminology', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'BSED', 'name' => 'Bachelor of Secondary Education', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
