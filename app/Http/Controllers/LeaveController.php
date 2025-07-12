<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\LeaveType; // لاستخدام أنواع الإجازات
use App\Models\Employee;   // لاستخدام نموذج الموظف
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use Carbon\Carbon; // لاستخدام مكتبة التواريخ والأوقات

class LeaveController extends Controller
{
    // لا نضع constructor هنا، بل نطبق الصلاحيات في ملف المسارات routes/web.php كما في EmployeeController و AttendanceController

    /**
     * Display a listing of the resource (leave requests).
     */
    public function index(Request $request)
    {
        $query = Leave::with(['employee', 'leaveType', 'approver'])->latest('created_at'); // eager load relationships

        // فلاتر البحث
        if ($request->has('employee_id') && !empty($request->employee_id)) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->has('leave_type_id') && !empty($request->leave_type_id)) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        // إذا كان المستخدم ليس مديراً أو مسؤولاً، فليشاهد فقط طلباته الخاصة
        // تحقق من هوية المستخدم الموظف المرتبطة بحساب المستخدم
        $currentEmployee = auth()->user()->employee;
        if (!auth()->user()->hasAnyRole(['admin', 'manager']) && $currentEmployee) {
            $query->where('employee_id', $currentEmployee->id);
        } elseif (!auth()->user()->hasAnyRole(['admin', 'manager']) && !$currentEmployee) {
            // If not admin/manager and no associated employee, they shouldn't see anything.
            // This might happen if a user account exists but no employee profile is linked.
            // We can return an empty collection or redirect. For now, empty collection.
            $leaves = collect();
            $employees = Employee::all();
            $leaveTypes = LeaveType::all();
            return view('leaves.index', compact('leaves', 'employees', 'leaveTypes'));
        }


        $leaves = $query->paginate(10)->withQueryString();
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();

        return view('leaves.index', compact('leaves', 'employees', 'leaveTypes'));
    }

    /**
     * Show the form for creating a new resource (leave request).
     */
    public function create()
    {
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();
        return view('leaves.create', compact('employees', 'leaveTypes'));
    }

    /**
     * Store a newly created resource in storage (leave request).
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
        ]);

        // يمكن هنا إضافة منطق للتحقق من رصيد الإجازات المتبقي للموظف بناءً على total_days
        // هذا يتطلب جدولاً جديداً 'leave_balances' مثلاً، ويمكن إضافته لاحقاً.

        $leave = Leave::create($validatedData);

        return redirect()->route('leaves.index')->with('success', __('messages.Leave request submitted successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Leave $leave)
    {
        return view('leaves.show', compact('leave'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Leave $leave)
    {
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();
        return view('leaves.edit', compact('leave', 'employees', 'leaveTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Leave $leave)
    {
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'cancelled'])],
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $leave->update($validatedData);

        return redirect()->route('leaves.index')->with('success', __('messages.Leave request updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Leave $leave)
    {
        $leave->delete();
        return redirect()->route('leaves.index')->with('success', __('messages.Leave request deleted successfully.'));
    }

    /**
     * Approve a leave request.
     */
    public function approve(Leave $leave)
    {
        // التحقق من صلاحية المستخدم للموافقة
        // هذا سيتم معالجته بواسطة الـ middleware لكن من الجيد وجوده للمنطق الإضافي
        if (!auth()->user()->can('approve leave request')) {
            abort(403, __('messages.Unauthorized action.'));
        }

        // فقط الطلبات المعلقة يمكن الموافقة عليها
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', __('messages.Only pending requests can be approved.'));
        }

        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(), // حفظ معرف المستخدم الذي وافق
            'rejection_reason' => null,    // مسح سبب الرفض إن وجد
        ]);

        return redirect()->back()->with('success', __('messages.Leave request approved successfully.'));
    }

    /**
     * Reject a leave request.
     */
    public function reject(Request $request, Leave $leave)
    {
        // التحقق من صلاحية المستخدم للرفض
        if (!auth()->user()->can('approve leave request')) { // نفس صلاحية الموافقة تُستخدم للرفض
            abort(403, __('messages.Unauthorized action.'));
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => __('messages.Rejection reason is required to reject the leave request.'),
        ]);

        // فقط الطلبات المعلقة يمكن رفضها
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', __('messages.Only pending requests can be rejected.'));
        }

        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->back()->with('success', __('messages.Leave request rejected successfully.'));
    }
}
