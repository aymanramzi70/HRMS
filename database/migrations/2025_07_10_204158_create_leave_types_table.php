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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');         // اسم نوع الإجازة بالعربية (مثال: إجازة سنوية)
            $table->string('name_en');         // اسم نوع الإجازة بالإنجليزية (مثال: Annual Leave)
            $table->integer('default_days');   // عدد الأيام الافتراضي لهذا النوع من الإجازات (سنويًا)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
