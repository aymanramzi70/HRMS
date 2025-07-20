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
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade'); // الموظف
            $table->foreignId('leave_type_id')->constrained()->onDelete('cascade'); // نوع الإجازة (سنوية، مرضية، إلخ)
            $table->year('year'); // السنة التي ينتمي إليها الرصيد
            $table->decimal('total_days', 5, 2); // إجمالي الأيام الممنوحة في هذه السنة
            $table->decimal('used_days', 5, 2)->default(0.00); // الأيام المستخدمة من هذا الرصيد
            $table->timestamps();

            // التأكد من عدم وجود رصيد مكرر لنفس الموظف ونوع الإجازة والسنة
            $table->unique(['employee_id', 'leave_type_id', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};
