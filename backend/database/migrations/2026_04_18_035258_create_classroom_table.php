<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('class_name'); // ឧ. ថ្នាក់ទី១ ក
            $table->string('grade_level'); // ឧ. ថ្នាក់ទី១ (កម្រិតថ្នាក់)
            $table->integer('capacity')->default(40); // ចំនួនសិស្សអតិបរមាក្នុង១ថ្នាក់
            $table->string('room_number')->nullable(); // លេខបន្ទប់
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_rooms');
    }
};