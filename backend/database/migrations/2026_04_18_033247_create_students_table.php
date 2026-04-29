<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_code')->unique(); // អត្តលេខសិស្ស
            $table->string('first_name'); // នាមខ្លួន
            $table->string('last_name'); // នាមត្រកូល
            $table->string('gender'); // ភេទ
            $table->date('date_of_birth'); // ថ្ងៃខែឆ្នាំកំណើត
            $table->string('phone_number')->nullable(); // លេខទូរស័ព្ទ
            $table->text('address')->nullable(); // អាសយដ្ឋាន
            $table->string('avatar')->nullable(); // រូបតំណាងសិស្ស
            
            // ស្ថានភាពសិស្ស
            $table->enum('status', ['Active', 'Dropped', 'Transferred'])->default('Active'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};