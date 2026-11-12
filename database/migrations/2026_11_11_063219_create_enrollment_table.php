
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment', function (Blueprint $table) {

            $table->id();

            // Foreign Keys
            $table->foreignId('student_id')
                  ->constrained('stundent')
                  ->cascadeOnDelete();

            $table->foreignId('subject_id')
                  ->constrained('subject')
                  ->cascadeOnDelete();

            // Enrollment Information
            $table->date('enrollment_date')
                  ->useCurrent();

            $table->string('school_year');

            $table->string('semester');

            $table->string('status')
                  ->default('Enrolled');

            // Prevent duplicate enrollment
            $table->unique([
                'student_id',
                'subject_id',
                'school_year',
                'semester'
            ], 'unique_enrollment');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment');
    }
};
