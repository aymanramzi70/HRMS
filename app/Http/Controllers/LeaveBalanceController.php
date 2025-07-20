<?php

namespace App\Http\Controllers;

use App\Models\LeaveBalance;
use App\Models\Employee; // لاستخدام نموذج الموظف
use App\Models\LeaveType; // لاستخدام نموذج نوع الإجازة
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // لاستخدام قواعد التحقق
use Illuminate\Support\Facades\Gate; // لاستخدام الصلاحيات
use Carbon\Carbon; // لاستخدام التواريخ

class LeaveBalanceController extends Controller
{
    /**
     * Display a listing of the leave balances.
     */
    public function index(Request $request)
    {
        Gate::authorize('manage leave balances'); // صلاحية جديدة

        $query = LeaveBalance::with(['employee', 'leaveType']);

        // فلاتر البحث (اختياري، يمكن إضافتها لاحقاً)
        if ($request->has('employee_id') && !empty($request->employee_id)) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->has('leave_type_id') && !empty($request->leave_type_id)) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->has('year') && !empty($request->year)) {
            $query->where('year', $request->year);
        }

        $leaveBalances = $query->latest('year')->paginate(10)->withQueryString();
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();
        $years = range(Carbon::now()->year - 5, Carbon::now()->year + 5);

        return view('leave_balances.index', compact('leaveBalances', 'employees', 'leaveTypes', 'years'));
    }

    /**
     * Show the form for creating a new leave balance.
     */
    public function create()
    {
        Gate::authorize('manage leave balances');
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();
        $currentYear = Carbon::now()->year;
        return view('leave_balances.create', compact('employees', 'leaveTypes', 'currentYear'));
    }

    /**
     * Store a newly created leave balance in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('manage leave balances');

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
            'total_days' => 'required|numeric|min:0',
            'used_days' => 'nullable|numeric|min:0', // يمكن أن يكون صفر عند الإنشاء
        ]);

        // التحقق من عدم وجود رصيد مكرر لنفس الموظف ونوع الإجازة والسنة
        $existingBalance = LeaveBalance::where('employee_id', $request->employee_id)
                                      ->where('leave_type_id', $request->leave_type_id)
                                      ->where('year', $request->year)
                                      ->first();
        if ($existingBalance) {
            return redirect()->back()->withInput()->withErrors(['general' => __('messages.Leave balance already exists for this employee, leave type, and year.')]);
        }

        LeaveBalance::create($request->all());

        return redirect()->route('leave_balances.index')
                         ->with('success', __('messages.Leave balance created successfully.'));
    }

    /**
     * Show the form for editing the specified leave balance.
     */
    public function edit(LeaveBalance $leaveBalance)
    {
        Gate::authorize('manage leave balances');
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();
        return view('leave_balances.edit', compact('leaveBalance', 'employees', 'leaveTypes'));
    }

    /**
     * Update the specified leave balance in storage.
     */
    public function update(Request $request, LeaveBalance $leaveBalance)
    {
        Gate::authorize('manage leave balances');

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
            'total_days' => 'required|numeric|min:0',
            'used_days' => 'required|numeric|min:0|lte:total_days', // الأيام المستخدمة لا يجب أن تتجاوز الإجمالي
        ]);

        // التحقق من عدم وجود رصيد مكرر (باستثناء الرصيد الحالي نفسه)
        $existingBalance = LeaveBalance::where('employee_id', $request->employee_id)
                                      ->where('leave_type_id', $request->leave_type_id)
                                      ->where('year', $request->year)
                                      ->where('id', '!=', $leaveBalance->id)
                                      ->first();
        if ($existingBalance) {
            return redirect()->back()->withInput()->withErrors(['general' => __('messages.Leave balance already exists for this employee, leave type, and year.')]);
        }

        $leaveBalance->update($request->all());

        return redirect()->route('leave_balances.index')
                         ->with('success', __('messages.Leave balance updated successfully.'));
    }

    /**
     * Remove the specified leave balance from storage.
     */
    public function destroy(LeaveBalance $leaveBalance)
    {
        Gate::authorize('manage leave balances');
        $leaveBalance->delete();
        return redirect()->route('leave_balances.index')
                         ->with('success', __('messages.Leave balance deleted successfully.'));
    }
}
