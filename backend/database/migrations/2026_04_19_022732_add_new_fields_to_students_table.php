<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // បន្ថែម Field ថ្មីបន្ទាប់ពី Column 'date_of_birth'
            $table->integer('age')->nullable()->after('date_of_birth'); 
            $table->string('guardian_name')->nullable()->after('age');
            $table->string('guardian_occupation')->nullable()->after('guardian_name');
            
            // បន្ថែម Field កម្រិតថ្នាក់ (បើមិនទាន់មាន)
            $table->string('grade')->nullable()->after('gender'); 
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['age', 'guardian_name', 'guardian_occupation', 'grade']);
        });
    }
};