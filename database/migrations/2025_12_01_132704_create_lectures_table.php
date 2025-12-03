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
        Schema::create('lectures', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string(('email'))->unique();
            $table->string(('address'))->nullable();
            $table->unsignedInteger('student_id');
            $table->constraint('lectures_students_fk')
            ->foreign('student_id')->references('id')->on('students');
            $table->timestamps();
        });

        // Schema::table('lectures', function (Blueprint $table) {
        //    $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        // });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lectures');
    }
};
