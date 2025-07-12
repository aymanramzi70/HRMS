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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade'); // المستند يخص أي موظف
            $table->string('name_ar');         // اسم المستند بالعربية (مثال: عقد عمل)
            $table->string('name_en');         // اسم المستند بالإنجليزية (مثال: Employment Contract)
            $table->string('file_path');       // المسار الفعلي للملف على الخادم
            $table->string('file_type')->nullable(); // نوع الملف (مثل application/pdf, image/jpeg)
            $table->string('file_size')->nullable(); // حجم الملف بالبايت
            $table->text('description')->nullable(); // وصف اختياري للمستند
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
