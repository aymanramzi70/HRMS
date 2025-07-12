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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade'); // الموظف الذي قدم الطلب
            $table->foreignId('leave_type_id')->constrained()->onDelete('cascade'); // نوع الإجازة (سنوية، مرضية، إلخ)
            $table->date('start_date');                                           // تاريخ بدء الإجازة
            $table->date('end_date');                                             // تاريخ انتهاء الإجازة
            $table->integer('total_days');                                        // إجمالي عدد أيام الإجازة
            $table->text('reason');                                               // سبب طلب الإجازة
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending'); // حالة الطلب
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null'); // من وافق على الإجازة (يمكن أن يكون مدير أو مسؤول HR)
            $table->text('rejection_reason')->nullable();                         // سبب الرفض إن وجدت
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
