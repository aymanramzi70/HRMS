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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الأصل (مثال: لاب توب، هاتف)
            $table->string('serial_number')->unique()->nullable(); // الرقم التسلسلي (اختياري وفريد)
            $table->string('asset_tag')->unique()->nullable(); // وسم الأصل (اختياري وفريد، مثل رمز شريطي)
            $table->text('description')->nullable(); // وصف الأصل
            $table->decimal('purchase_price', 10, 2)->nullable(); // سعر الشراء
            $table->date('purchase_date')->nullable(); // تاريخ الشراء
            $table->string('status')->default('available'); // حالة الأصل (مثال: متاح, مخصص, صيانة, تالف)
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null'); // الموظف المخصص له الأصل
            $table->date('assigned_date')->nullable(); // تاريخ التخصيص
            $table->date('returned_date')->nullable(); // تاريخ الإرجاع
            $table->timestamps(); // created_at و updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
