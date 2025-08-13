<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;
use App\Models\Designation;
use Carbon\Carbon;
use Illuminate\Support\Str;
class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::query()->with(['department', 'designation']);
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('first_name_ar', 'like', '%' . $searchTerm . '%')
                    ->orWhere('last_name_ar', 'like', '%' . $searchTerm . '%')
                    ->orWhere('first_name_en', 'like', '%' . $searchTerm . '%')
                    ->orWhere('last_name_en', 'like', '%' . $searchTerm . '%')
                    ->orWhere('email', 'like', '%' . $searchTerm . '%');
                $q->orWhereHas('department', function ($dq) use ($searchTerm) {
                    $dq->where('name_ar', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
                })->orWhereHas('designation', function ($dgq) use ($searchTerm) {
                    $dgq->where('name_ar', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
                });
            });
        }
        if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->has('department_id') && !empty($request->department_id)) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->has('designation_id') && !empty($request->designation_id)) {
            $query->where('designation_id', $request->designation_id);
        }
        $employees = $query->latest()->paginate(10)->withQueryString();
        $search = $request->search;
        $statusFilter = $request->status;
        $departments = Department::all();
        $designations = Designation::all();
        return view('employees.index', compact('employees', 'search', 'statusFilter', 'departments', 'designations'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        $designations = Designation::all();
        return view('employees.create', compact('departments', 'designations'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_name_ar' => 'required|string|max:255',
            'last_name_ar' => 'required|string|max:255',
            'first_name_en' => 'required|string|max:255',
            'last_name_en' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:employees,email',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'hire_date' => 'required|date',
            'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'user_email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $employee = Employee::create($validatedData);
        $user = User::create([
            'name' => $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en'],
            'email' => $validatedData['user_email'],
            'password' => Hash::make($validatedData['password']),
        ]);
        $user->assignRole('employee');
        $employee->user_id = $user->id;
        $employee->save();
        return redirect()->route('employees.index')->with('success', __('messages.Employee created successfully.'));
    }
    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load(['department', 'designation', 'leaveBalances' => function ($query) {
            $query->where('year', Carbon::now()->year)->with('leaveType');
        }]);
        return view('employees.show', compact('employee'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $departments = Department::all();
        $designations = Designation::all();
        return view('employees.edit', compact('employee', 'departments', 'designations'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validatedData = $request->validate([
            'first_name_ar' => 'required|string|max:255',
            'last_name_ar' => 'required|string|max:255',
            'first_name_en' => 'required|string|max:255',
            'last_name_en' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)],
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'hire_date' => 'required|date',
            'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'user_email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user->id ?? null)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        $employee->update($validatedData);
        if ($employee->user) {
            $user = $employee->user;
            $user->email = $validatedData['user_email'];
            $user->name = $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en'];
            if (isset($validatedData['password']) && !empty($validatedData['password'])) {
                $user->password = Hash::make($validatedData['password']);
            }
            $user->save();
        }
        return redirect()->route('employees.index')->with('success', __('messages.Employee updated successfully.'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
            ->with('success', __('Employee deleted successfully.'));
    }
}
