<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\LeaveType; // لاستخدام أنواع الإجازات
use App\Models\Employee;   // لاستخدام نموذج الموظف
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User; // استيراد نموذج المستخدم
use Illuminate\Support\Facades\Auth;
use App\Notifications\LeaveRequestSubmitted; // استيراد إشعار تقديم الطلب
use App\Notifications\LeaveRequestStatusUpdated; // استيراد إشعار تحديث الحالة
use Carbon\Carbon; // لاستخدام مكتبة التواريخ والأوقات
use Illuminate\Support\Facades\Notification; // لاستخدام الإشعارات
use App\Models\LeaveBalance;
use Illuminate\Support\Facades\Gate;

class LeaveController extends Controller
{
    // لا نضع constructor هنا، بل نطبق الصلاحيات في ملف المسارات routes/web.php كما في EmployeeController و AttendanceController

    /**
     * Display a listing of the resource (leave requests).
     */
    // public function index(Request $request)
    // {
    //     $query = Leave::with(['employee', 'leaveType', 'approver'])->latest('created_at'); // eager load relationships

    //     // فلاتر البحث
    //     if ($request->has('employee_id') && !empty($request->employee_id)) {
    //         $query->where('employee_id', $request->employee_id);
    //     }
    //     if ($request->has('leave_type_id') && !empty($request->leave_type_id)) {
    //         $query->where('leave_type_id', $request->leave_type_id);
    //     }
    //     if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
    //         $query->where('status', $request->status);
    //     }
    //     if ($request->has('start_date') && !empty($request->start_date)) {
    //         $query->whereDate('start_date', '>=', $request->start_date);
    //     }
    //     if ($request->has('end_date') && !empty($request->end_date)) {
    //         $query->whereDate('end_date', '<=', $request->end_date);
    //     }

    //     // إذا كان المستخدم ليس مديراً أو مسؤولاً، فليشاهد فقط طلباته الخاصة
    //     // تحقق من هوية المستخدم الموظف المرتبطة بحساب المستخدم
    //     $currentEmployee = auth()->user()->employee;
    //     if (!auth()->user()->hasAnyRole(['admin', 'manager']) && $currentEmployee) {
    //         $query->where('employee_id', $currentEmployee->id);
    //     } elseif (!auth()->user()->hasAnyRole(['admin', 'manager']) && !$currentEmployee) {
    //         // If not admin/manager and no associated employee, they shouldn't see anything.
    //         // This might happen if a user account exists but no employee profile is linked.
    //         // We can return an empty collection or redirect. For now, empty collection.
    //         $leaves = collect();
    //         $employees = Employee::all();
    //         $leaveTypes = LeaveType::all();
    //         return view('leaves.index', compact('leaves', 'employees', 'leaveTypes'));
    //     }


    //     $leaves = $query->paginate(10)->withQueryString();
    //     $employees = Employee::all();
    //     $leaveTypes = LeaveType::all();

    //     return view('leaves.index', compact('leaves', 'employees', 'leaveTypes'));
    // }
    public function index(Request $request)
    {
        $user = Auth::user();
        $leavesQuery = Leave::with(['employee', 'leaveType', 'approver'])->latest('created_at');

        if ($user->hasRole('employee')) {
            $employee = $user->employee;
            if ($employee) {
                $leavesQuery->where('employee_id', $employee->id);
            } else {
                $leavesQuery->whereRaw('1 = 0');
            }
        }

        if ($request->has('employee_id') && !empty($request->employee_id)) {
            if ($user->hasAnyRole(['admin', 'manager'])) {
                $leavesQuery->where('employee_id', $request->employee_id);
            }
        }
        if ($request->has('leave_type_id') && !empty($request->leave_type_id)) {
            $leavesQuery->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
            $leavesQuery->where('status', $request->status);
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $leavesQuery->whereDate('start_date', '>=', $request->start_date);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $leavesQuery->whereDate('end_date', '<=', $request->end_date);
        }

        $leaves = $leavesQuery->paginate(10)->withQueryString();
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
        // $adminAndManagers = User::role(['admin', 'manager'])->get();
        // foreach ($adminAndManagers as $user) {
        //     $user->notify(new LeaveRequestSubmitted($leave));
        // }
        $adminAndManagers = User::role(['admin', 'manager'])->get();


        Notification::send($adminAndManagers, new LeaveRequestSubmitted($leave));
        return redirect()->route('leaves.index')->with('success', __('messages.Leave request submitted successfully.'));


        // return redirect()->route('leaves.index')->with('success', __('messages.Leave request submitted successfully.'));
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
    // public function update(Request $request, Leave $leave)
    // {
    //     $oldStatus = $leave->status; // حفظ الحالة القديمة قبل التحديث
    //     $validatedData = $request->validate([
    //         'employee_id' => 'required|exists:employees,id',
    //         'leave_type_id' => 'required|exists:leave_types,id',
    //         'start_date' => 'required|date|after_or_equal:today',
    //         'end_date' => 'required|date|after_or_equal:start_date',
    //         'reason' => 'required|string|max:1000',
    //         'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'cancelled'])],
    //         'rejection_reason' => 'nullable|string|max:500',
    //     ]);

    //     $leave->update($validatedData);
    //     if ($leave->status !== $oldStatus) {
    //         $employeeUser = $leave->employee->user; // جلب المستخدم المرتبط بالموظف
    //         if ($employeeUser) {
    //             $employeeUser->notify(new LeaveRequestStatusUpdated($leave, $oldStatus));
    //         }
    //     }

    //     return redirect()->route('leaves.index')->with('success', __('messages.Leave request updated successfully.'));

    //     // return redirect()->route('leaves.index')->with('success', __('messages.Leave request updated successfully.'));
    // }
    public function update(Request $request, Leave $leave)
    {
        $oldStatus = $leave->status; // حفظ الحالة القديمة قبل التحديث

        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            // قاعدة start_date: 'today' صارمة للإجازات الماضية، نتركها 'date' فقط
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'cancelled'])],
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $leave->update($validatedData); // تحديث الإجازة أولاً

        // منطق تعديل رصيد الإجازات بناءً على تغيير الحالة (مراجعة وتعديل)
        // إذا تغيرت الحالة إلى 'approved' من حالة غير 'approved'
        if ($validatedData['status'] === 'approved' && $oldStatus !== 'approved') {
            $totalLeaveDays = Carbon::parse($validatedData['start_date'])->diffInDays(Carbon::parse($validatedData['end_date'])) + 1;
            $leaveBalance = LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $validatedData['employee_id'],
                    'leave_type_id' => $validatedData['leave_type_id'],
                    'year' => Carbon::parse($validatedData['start_date'])->year,
                ],
                ['total_days' => optional($leave->leaveType)->default_days ?? 0, 'used_days' => 0]
            );
            $leaveBalance->increment('used_days', $totalLeaveDays);
        }
        // إذا تغيرت الحالة من 'approved' إلى حالة أخرى (rejected, cancelled, pending)
        elseif ($oldStatus === 'approved' && $validatedData['status'] !== 'approved') {
            $totalLeaveDays = Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1; // استخدم بيانات $leave القديمة
            $leaveBalance = LeaveBalance::where('employee_id', $leave->employee_id)
                ->where('leave_type_id', $leave->leave_type_id)
                ->where('year', Carbon::parse($leave->start_date)->year)
                ->first();
            if ($leaveBalance) {
                $leaveBalance->decrement('used_days', $totalLeaveDays);
            }
        }
        // يمكن إضافة منطق معقد هنا إذا كانت الإجازة تتغير بين rejected/cancelled/pending

        // إرسال إشعار للموظف إذا تغيرت حالة طلبه
        if ($leave->status !== $oldStatus) {
            $employeeUser = $leave->employee->user;
            if ($employeeUser) {
                $employeeUser->notify(new LeaveRequestStatusUpdated($leave, $oldStatus));
            }
        }

        return redirect()->route('leaves.index')->with('success', __('messages.Leave request updated successfully.'));
    }
    /* Remove the specified resource from storage.
     */
    // public function destroy(Leave $leave)
    // {
    //     $leave->delete();
    //     return redirect()->route('leaves.index')->with('success', __('messages.Leave request deleted successfully.'));
    // }
    public function destroy(Leave $leave)
    {
        Gate::authorize('manage all leave requests');

        // إذا كانت الإجازة المحذوفة معتمدة، يجب استعادة الأيام إلى الرصيد
        if ($leave->status === 'approved') {
            $totalLeaveDays = Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
            $leaveBalance = LeaveBalance::where('employee_id', $leave->employee_id)
                ->where('leave_type_id', $leave->leave_type_id)
                ->where('year', Carbon::parse($leave->start_date)->year)
                ->first();
            if ($leaveBalance) {
                $leaveBalance->decrement('used_days', $totalLeaveDays);
            }
        }

        $leave->delete();
        return redirect()->route('leaves.index')
            ->with('success', __('messages.Leave request deleted successfully.'));
    }
    /**
     * Approve a leave request.
     */
    // public function approve(Leave $leave)
    // {
    //     // التحقق من صلاحية المستخدم للموافقة
    //     // هذا سيتم معالجته بواسطة الـ middleware لكن من الجيد وجوده للمنطق الإضافي
    //     if (!auth()->user()->can('approve leave request')) {
    //         abort(403, __('messages.Unauthorized action.'));
    //     }

    //     // فقط الطلبات المعلقة يمكن الموافقة عليها
    //     if ($leave->status !== 'pending') {
    //         return redirect()->back()->with('error', __('messages.Only pending requests can be approved.'));
    //     }
    //     $oldStatus = $leave->status; // حفظ الحالة القديمة

    //     $leave->update([
    //         'status' => 'approved',
    //         'approved_by' => auth()->id(), // حفظ معرف المستخدم الذي وافق
    //         'rejection_reason' => null,    // مسح سبب الرفض إن وجد
    //     ]);
    //     // إرسال إشعار للموظف بعد الموافقة
    //     $employeeUser = $leave->employee->user;
    //     if ($employeeUser) {
    //         $employeeUser->notify(new LeaveRequestStatusUpdated($leave, $oldStatus));
    //     }

    //     return redirect()->back()->with('success', __('messages.Leave request approved successfully.'));
    // }
    public function approve(Leave $leave)
    {
        // التحقق من صلاحية المستخدم للموافقة
        if (!auth()->user()->can('approve leave request')) {
            abort(403, __('messages.Unauthorized action.'));
        }

        // فقط الطلبات المعلقة يمكن الموافقة عليها
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', __('messages.Only pending requests can be approved.'));
        }

        $oldStatus = $leave->status; // حفظ الحالة القديمة

        // منطق خصم الأيام من رصيد الإجازات (جديد)
        $totalLeaveDays = Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
        $leaveBalance = LeaveBalance::firstOrCreate(
            [
                'employee_id' => $leave->employee_id,
                'leave_type_id' => $leave->leave_type_id,
                'year' => Carbon::parse($leave->start_date)->year,
            ],
            // إذا كان الرصيد غير موجود، سيتم إنشاؤه بقيم افتراضية
            // هنا يمكنك استخدام قيمة افتراضية لـ total_days من إعدادات الشركة أو من LeaveType
            // مثال: 'total_days' => $leave->leaveType->default_days ?? 0,
            // حالياً، سنتركها كما هي لتعتمد على التحديث اللاحق أو الإعدادات الأولية
            ['total_days' => optional($leave->leaveType)->default_days ?? 0, 'used_days' => 0]
        );
        $leaveBalance->increment('used_days', $totalLeaveDays);


        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(), // حفظ معرف المستخدم الذي وافق
            'rejection_reason' => null,    // مسح سبب الرفض إن وجد
        ]);

        // إرسال إشعار للموظف بعد الموافقة
        $employeeUser = $leave->employee->user;
        if ($employeeUser) {
            $employeeUser->notify(new LeaveRequestStatusUpdated($leave, $oldStatus));
        }

        return redirect()->back()->with('success', __('messages.Leave request approved successfully.'));
    }

    /**
     * Reject a leave request.
     */
    public function reject(Request $request, Leave $leave)
    {
        if (!auth()->user()->can('approve leave request')) {
            abort(403, __('messages.Unauthorized action.'));
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => __('messages.Rejection reason is required to reject the leave request.'),
        ]);

        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', __('messages.Only pending requests can be rejected.'));
        }

        $oldStatus = $leave->status; // حفظ الحالة القديمة

        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        // إرسال إشعار للموظف بعد الرفض
        $employeeUser = $leave->employee->user;
        if ($employeeUser) {
            $employeeUser->notify(new LeaveRequestStatusUpdated($leave, $oldStatus));
        }

        return redirect()->back()->with('success', __('messages.Leave request rejected successfully.'));
    }
    // public function reject(Request $request, Leave $leave)
    // {
    //     // التحقق من صلاحية المستخدم للرفض
    //     if (!auth()->user()->can('approve leave request')) { // نفس صلاحية الموافقة تُستخدم للرفض
    //         abort(403, __('messages.Unauthorized action.'));
    //     }

    //     $request->validate([
    //         'rejection_reason' => 'required|string|max:500',
    //     ], [
    //         'rejection_reason.required' => __('messages.Rejection reason is required to reject the leave request.'),
    //     ]);

    //     // فقط الطلبات المعلقة يمكن رفضها
    //     if ($leave->status !== 'pending') {
    //         return redirect()->back()->with('error', __('messages.Only pending requests can be rejected.'));
    //     }

    //     $leave->update([
    //         'status' => 'rejected',
    //         'approved_by' => auth()->id(),
    //         'rejection_reason' => $request->rejection_reason,
    //     ]);

    //     return redirect()->back()->with('success', __('messages.Leave request rejected successfully.'));
    // }
}
