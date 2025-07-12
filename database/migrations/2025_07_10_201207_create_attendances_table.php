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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade'); // ربط الحضور بالموظف
            $table->date('date');                                              // تاريخ الحضور
            $table->time('check_in_time')->nullable();                         // وقت الدخول
            $table->time('check_out_time')->nullable();                        // وقت الخروج
            $table->enum('status', ['present', 'absent', 'on_leave', 'holiday'])->default('present'); // حالة الحضور
            $table->timestamps();

            // ضمان عدم تكرار سجل دخول لنفس الموظف في نفس اليوم
            $table->unique(['employee_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::create('attendances', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('attendances');
//     }
// };
