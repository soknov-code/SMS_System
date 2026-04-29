<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            
            // ភ្ជាប់ទៅកាន់តារាង students (ប្រសិនបើសិស្សត្រូវលុប វត្តមានក៏លុបតាមដែរ)
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            
            $table->date('date');
            
            // កំណត់ជម្រើសវត្តមាន (present, late, absent, permission)
            $table->enum('status', ['present', 'late', 'absent', 'permission'])->default('present');
            
            // កំណត់ចំណាំផ្សេងៗ (ឧទាហរណ៍៖ ឈឺធ្ងន់, មានធុរៈ...)
            $table->string('note')->nullable();
            
            $table->timestamps();

            // ការពារកុំឱ្យកត់វត្តមានសិស្សម្នាក់ ២ ដងក្នុងថ្ងៃតែមួយ
            $table->unique(['student_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
    }
};