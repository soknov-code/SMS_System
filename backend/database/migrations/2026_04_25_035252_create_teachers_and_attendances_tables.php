<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // បង្កើតតារាង teachers
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('teacher_code')->unique();
            $table->string('name');
            $table->string('gender');
            $table->string('phone_number')->nullable();
            $table->timestamps();
        });

        // បង្កើតតារាង teacher_attendances
        Schema::create('teacher_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['present', 'late', 'absent', 'permission'])->default('present');
            $table->string('time_in')->nullable(); // ម៉ោងចូល
            $table->string('note')->nullable(); // កំណត់ចំណាំ
            $table->timestamps();

            // កុំឱ្យកត់វត្តមានគ្រូម្នាក់ជាន់គ្នាក្នុងថ្ងៃតែមួយ
            $table->unique(['teacher_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_attendances');
        Schema::dropIfExists('teachers');
    }
};