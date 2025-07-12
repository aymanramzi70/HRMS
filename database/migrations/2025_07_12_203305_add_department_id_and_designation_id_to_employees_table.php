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
        Schema::table('employees', function (Blueprint $table) {
            // حذف الأعمدة القديمة أولاً
            $table->dropColumn(['job_title_ar', 'job_title_en', 'department_ar', 'department_en']);

            // إضافة الأعمدة الجديدة كمفاتيح أجنبية
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('designation_id')->nullable()->constrained()->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // إعادة الأعمدة النصية القديمة في حالة Rollback
            $table->string('job_title_ar')->nullable();
            $table->string('job_title_en')->nullable();
            $table->string('department_ar')->nullable();
            $table->string('department_en')->nullable();

            // إسقاط المفاتيح الأجنبية والأعمدة الجديدة
            $table->dropConstrainedForeignId('department_id');
            $table->dropConstrainedForeignId('designation_id');
        });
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
//         Schema::table('employees', function (Blueprint $table) {
//             // حذف الأعمدة القديمة أولاً
//             $table->dropColumn(['job_title_ar', 'job_title_en', 'department_ar', 'department_en']);

//             // إضافة الأعمدة الجديدة كمفاتيح أجنبية
//             $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
//             $table->foreignId('designation_id')->nullable()->constrained()->onDelete('set null');
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::table('employees', function (Blueprint $table) {
//             // إعادة الأعمدة النصية القديمة في حالة Rollback
//             $table->string('job_title_ar')->nullable();
//             $table->string('job_title_en')->nullable();
//             $table->string('department_ar')->nullable();
//             $table->string('department_en')->nullable();

//             // إسقاط المفاتيح الأجنبية والأعمدة الجديدة
//             $table->dropConstrainedForeignId('department_id');
//             $table->dropConstrainedForeignId('designation_id');
//         });
//     }
// };
