<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // لإضافة قواعد التحقق
use App\Models\User; // استيراد نموذج المستخدم
use Illuminate\Support\Facades\Hash; // لاستخدام Hash لتشفير كلمة المرور
use App\Models\Department; // استيراد نموذج القسم
use App\Models\Designation; // استيراد نموذج المسمى الوظيف
use Carbon\Carbon;
use Illuminate\Support\Str; // لاستخدام Str لتوليد كلمات مرور عشوائية


class EmployeeController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $employees = Employee::latest()->paginate(10); // جلب الموظفين مع ترقيم الصفحات
    //     return view('employees.index', compact('employees'));
    // }

    public function index(Request $request)
    {
        // ابدأ استعلام Eloquent
        // $query = Employee::query();
        $query = Employee::query()->with(['department', 'designation']); // جلب العلاقات المرتبطة (القسم والمسمى الوظيفي) بشكل مسبق

        // 1. إضافة وظيفة البحث (Search)
        // if ($request->has('search') && !empty($request->search)) {
        //     $searchTerm = $request->search;
        //     $query->where(function ($q) use ($searchTerm) {
        //         $q->where('first_name_ar', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('last_name_ar', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('first_name_en', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('last_name_en', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('email', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('job_title_ar', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('job_title_en', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('department_ar', 'like', '%' . $searchTerm . '%')
        //             ->orWhere('department_en', 'like', '%' . $searchTerm . '%');
        //     });
        // }
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('first_name_ar', 'like', '%' . $searchTerm . '%')
                    ->orWhere('last_name_ar', 'like', '%' . $searchTerm . '%')
                    ->orWhere('first_name_en', 'like', '%' . $searchTerm . '%')
                    ->orWhere('last_name_en', 'like', '%' . $searchTerm . '%')
                    ->orWhere('email', 'like', '%' . $searchTerm . '%');
                // البحث في اسم القسم والمسمى الوظيفي أيضاً
                $q->orWhereHas('department', function ($dq) use ($searchTerm) {
                    $dq->where('name_ar', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
                })->orWhereHas('designation', function ($dgq) use ($searchTerm) {
                    $dgq->where('name_ar', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
                });
            });
        }

        // 2. إضافة وظيفة التصفية حسب الحالة (Filter by Status)
        if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        // 3. إضافة فلاتر جديدة حسب القسم والمسمى الوظيفي
        if ($request->has('department_id') && !empty($request->department_id)) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->has('designation_id') && !empty($request->designation_id)) {
            $query->where('designation_id', $request->designation_id);
        }

        // جلب الموظفين بعد تطبيق البحث والتصفية، مع الترتيب والترقيم
        $employees = $query->latest()->paginate(10)->withQueryString();

        // تمرير مصطلح البحث وحالة التصفية إلى الواجهة للحفاظ على حالة النموذج
        $search = $request->search;
        $statusFilter = $request->status;
        $departments = Department::all(); // لجلب الأقسام للفلاتر
        $designations = Designation::all(); // لجلب المسميات الوظيفية للفلاتر
        return view('employees.index', compact('employees', 'search', 'statusFilter', 'departments', 'designations'));


        // return view('employees.index', compact('employees', 'search', 'statusFilter'));
    }


    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     return view('employees.create');
    // }
    public function create()
    {
        $departments = Department::all(); // جلب جميع الأقسام
        $designations = Designation::all(); // جلب جميع المسميات الوظيفية
        return view('employees.create', compact('departments', 'designations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => 'required|email|unique:employees,email',
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:255',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'job_title_ar' => 'required|string|max:255',
    //         'job_title_en' => 'required|string|max:255',
    //         'department_ar' => 'nullable|string|max:255',
    //         'department_en' => 'nullable|string|max:255',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //     ]);

    //     Employee::create($request->all());

    //     return redirect()->route('employees.index')
    //         ->with('success', __('Employee created successfully.'));
    // }

    // public function store(Request $request)
    // {
    //     // قواعد التحقق من الصحة
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:employees', // البريد الإلكتروني يجب أن يكون فريدًا
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'job_title_ar' => 'required|string|max:255',
    //         'job_title_en' => 'required|string|max:255',
    //         'department_ar' => 'nullable|string|max:255',
    //         'department_en' => 'nullable|string|max:255',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])], // التحقق من أن الحالة من القيم المسموح بها
    //     ]);

    //     Employee::create($validatedData);

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee created successfully.'));
    // }

    // public function store(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:employees,email', // البريد الإلكتروني للموظف يجب أن يكون فريدًا
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'job_title_ar' => 'required|string|max:255',
    //         'job_title_en' => 'required|string|max:255',
    //         'department_ar' => 'nullable|string|max:255',
    //         'department_en' => 'nullable|string|max:255',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //         // قواعد جديدة لإنشاء المستخدم
    //         'user_email' => 'nullable|string|email|max:255|unique:users,email', // بريد المستخدم (اختياري، إذا لم يتم إدخاله، سيستخدم بريد الموظف)
    //         'password' => 'nullable|string|min:8|confirmed', // كلمة المرور (اختياري، يمكن توليدها)
    //         'assign_user_account' => 'nullable', // مربع اختيار لتحديد ما إذا كنا نريد إنشاء حساب مستخدم
    //     ]);
    //     // dd($validatedData);

    //     $employee = Employee::create($validatedData);

    //     // منطق إنشاء حساب المستخدم وربطه بالموظف
    //     // if (isset($validatedData['assign_user_account']) && $validatedData['assign_user_account']) {
    //     if ($request->has('assign_user_account') && $request->assign_user_account === 'on') {
    //         $userEmail = $validatedData['user_email'] ?? $validatedData['email']; // استخدم بريد المستخدم إذا قدم، وإلا بريد الموظف
    //         $password = $validatedData['password'] ?? \Illuminate\Support\Str::random(10); // توليد كلمة مرور عشوائية إذا لم يتم إدخالها

    //         $user = User::create([
    //             'name' => $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en'],
    //             'email' => $userEmail,
    //             'password' => Hash::make($password),
    //         ]);

    //         // تعيين دور 'employee' للمستخدم الجديد تلقائياً
    //         $user->assignRole('employee');

    //         // ربط الموظف بحساب المستخدم الذي تم إنشاؤه
    //         $employee->user_id = $user->id;
    //         $employee->save();

    //         // يمكنك هنا إرسال بريد إلكتروني للموظف بمعلومات تسجيل الدخول (اسم المستخدم وكلمة المرور)
    //         // هذا يتطلب إعداد نظام البريد الإلكتروني في Laravel
    //         // مثال: Mail::to($user->email)->send(new WelcomeEmployeeMail($user, $password));
    //     }

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee created successfully.'));
    // }

    // public function store(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:employees,email',
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //         'department_id' => 'nullable|exists:departments,id', // قواعد جديدة
    //         'designation_id' => 'nullable|exists:designations,id', // قواعد جديدة
    //         'user_email' => 'nullable|string|email|max:255|unique:users,email',
    //         'password' => 'nullable|string|min:8|confirmed',
    //         'assign_user_account' => 'nullable',
    //     ]);

    //     $employee = Employee::create($validatedData);

    //     if ($request->has('assign_user_account') && $request->assign_user_account === 'on') {
    //         $userEmail = $validatedData['user_email'] ?? $validatedData['email'];
    //         $password = $validatedData['password'] ?? Str::random(10);

    //         $user = User::create([
    //             'name' => $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en'],
    //             'email' => $userEmail,
    //             'password' => Hash::make($password),
    //         ]);

    //         $user->assignRole('employee');

    //         $employee->user_id = $user->id;
    //         $employee->save();
    //     }

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee created successfully.'));
    // }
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
            // قواعد جديدة لحساب المستخدم (أصبحت إجبارية)
            'user_email' => 'required|string|email|max:255|unique:users,email', // أصبح مطلوباً
            'password' => 'required|string|min:8|confirmed', // أصبح مطلوباً
            // 'assign_user_account' => 'nullable', // تم إزالة هذا الحقل من النموذج، لذا لا داعي لقاعدته هنا
        ]);

        // إنشاء الموظف أولاً
        $employee = Employee::create($validatedData);

        // إنشاء حساب المستخدم وربطه بالموظف (أصبح إجباريًا ودائمًا يتم تنفيذه)
        $user = User::create([
            'name' => $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en'],
            'email' => $validatedData['user_email'], // استخدام البريد الإلكتروني من حقل user_email
            'password' => Hash::make($validatedData['password']),
        ]);

        // تعيين دور 'employee' للمستخدم الجديد تلقائياً
        $user->assignRole('employee');

        // ربط الموظف بحساب المستخدم الذي تم إنشاؤه
        $employee->user_id = $user->id;
        $employee->save();

        // يمكنك هنا إرسال بريد إلكتروني للموظف بمعلومات تسجيل الدخول

        return redirect()->route('employees.index')->with('success', __('messages.Employee created successfully.'));
    }


    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load(['department', 'designation', 'leaveBalances' => function ($query) { // <--- أضفت leaveBalances هنا
            $query->where('year', Carbon::now()->year)->with('leaveType'); // جلب أرصدة السنة الحالية ونوع الإجازة
        }]);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $departments = Department::all(); // جلب جميع الأقسام
        $designations = Designation::all(); // جلب جميع المسميات الوظيفية
        return view('employees.edit', compact('employee', 'departments', 'designations')); // وتمريرها هنا
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Employee $employee)
    // {
    //     $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => ['required', 'email', Rule::unique('employees')->ignore($employee->id)],
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:255',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'job_title_ar' => 'required|string|max:255',
    //         'job_title_en' => 'required|string|max:255',
    //         'department_ar' => 'nullable|string|max:255',
    //         'department_en' => 'nullable|string|max:255',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //     ]);

    //     $employee->update($request->all());

    //     return redirect()->route('employees.index')
    //         ->with('success', __('Employee updated successfully.'));
    // }

    // public function update(Request $request, Employee $employee)
    // {
    //     // قواعد التحقق من الصحة
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => ['required', 'string', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)], // البريد الإلكتروني فريد باستثناء الموظف الحالي
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'job_title_ar' => 'required|string|max:255',
    //         'job_title_en' => 'required|string|max:255',
    //         'department_ar' => 'nullable|string|max:255',
    //         'department_en' => 'nullable|string|max:255',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //     ]);

    //     $employee->update($validatedData);

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee updated successfully.'));
    // }

    // public function update(Request $request, Employee $employee)
    // {
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => ['required', 'string', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)],
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'job_title_ar' => 'required|string|max:255',
    //         'job_title_en' => 'required|string|max:255',
    //         'department_ar' => 'nullable|string|max:255',
    //         'department_en' => 'nullable|string|max:255',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //         // قواعد لتحديث بيانات المستخدم المرتبط (إذا كان موجوداً)
    //         'user_email_update' => ['nullable', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user->id ?? null)],
    //         'password_update' => 'nullable|string|min:8|confirmed',
    //     ]);

    //     $employee->update($validatedData);

    //     // تحديث حساب المستخدم المرتبط إذا كان موجوداً
    //     if ($employee->user) {
    //         $user = $employee->user;
    //         if (isset($validatedData['user_email_update']) && !empty($validatedData['user_email_update'])) {
    //             $user->email = $validatedData['user_email_update'];
    //         }
    //         if (isset($validatedData['password_update']) && !empty($validatedData['password_update'])) {
    //             $user->password = Hash::make($validatedData['password_update']);
    //         }
    //         $user->name = $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en']; // تحديث اسم المستخدم أيضاً
    //         $user->save();
    //     }

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee updated successfully.'));
    // }
    // public function update(Request $request, Employee $employee)
    // {
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => ['required', 'string', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)],
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //         'department_id' => 'nullable|exists:departments,id', // قواعد جديدة
    //         'designation_id' => 'nullable|exists:designations,id', // قواعد جديدة
    //         'user_email_update' => ['nullable', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user->id ?? null)],
    //         'password_update' => 'nullable|string|min:8|confirmed',
    //     ]);

    //     $employee->update($validatedData);

    //     if ($employee->user) {
    //         $user = $employee->user;
    //         if (isset($validatedData['user_email_update']) && !empty($validatedData['user_email_update'])) {
    //             $user->email = $validatedData['user_email_update'];
    //         }
    //         if (isset($validatedData['password_update']) && !empty($validatedData['password_update'])) {
    //             $user->password = Hash::make($validatedData['password_update']);
    //         }
    //         $user->name = $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en'];
    //         $user->save();
    //     }

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee updated successfully.'));
    // }
    // public function update(Request $request, Employee $employee)
    // {
    //     $validatedData = $request->validate([
    //         'first_name_ar' => 'required|string|max:255',
    //         'last_name_ar' => 'required|string|max:255',
    //         'first_name_en' => 'required|string|max:255',
    //         'last_name_en' => 'required|string|max:255',
    //         'email' => ['required', 'string', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)],
    //         'phone_number' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:500',
    //         'date_of_birth' => 'nullable|date',
    //         'hire_date' => 'required|date',
    //         'status' => ['required', Rule::in(['active', 'on_leave', 'terminated', 'resigned'])],
    //         'department_id' => 'nullable|exists:departments,id',
    //         'designation_id' => 'nullable|exists:designations,id',
    //         // قواعد لتحديث بيانات المستخدم المرتبط (إذا كان موجوداً)
    //         'user_email_update' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user->id ?? null)], // أصبح مطلوباً
    //         'password_update' => 'nullable|string|min:8|confirmed', // لا يزال اختياريًا للتحديث
    //     ]);

    //     $employee->update($validatedData);

    //     // تحديث حساب المستخدم المرتبط (يجب أن يكون موجوداً الآن دائماً)
    //     if ($employee->user) { // هذا الشرط سيظل صحيحاً دائماً الآن
    //         $user = $employee->user;
    //         $user->email = $validatedData['user_email_update']; // تحديث البريد الإلكتروني
    //         if (isset($validatedData['password_update']) && !empty($validatedData['password_update'])) {
    //             $user->password = Hash::make($validatedData['password_update']);
    //         }
    //         $user->name = $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en']; // تحديث اسم المستخدم أيضاً
    //         $user->save();
    //     }

    //     return redirect()->route('employees.index')->with('success', __('messages.Employee updated successfully.'));
    // }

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
            // قواعد لتحديث بيانات المستخدم المرتبط (اختيارية لكلمة المرور)
            'user_email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user->id ?? null)],
            'password' => 'nullable|string|min:8|confirmed', // <--- أصبح nullable هنا
        ]);

        $employee->update($validatedData);

        // تحديث حساب المستخدم المرتبط
        if ($employee->user) {
            $user = $employee->user;
            $user->email = $validatedData['user_email']; // تحديث البريد الإلكتروني (مطلوب دائمًا)
            $user->name = $validatedData['first_name_en'] . ' ' . $validatedData['last_name_en']; // تحديث الاسم

            // فقط قم بتحديث كلمة المرور إذا تم تقديمها في النموذج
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
// namespace App\Http\Controllers;

// use App\Models\Employee;
// use Illuminate\Http\Request;

// class EmployeeController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index()
//     {
//         //
//     }

//     /**
//      * Show the form for creating a new resource.
//      */
//     public function create()
//     {
//         //
//     }

//     /**
//      * Store a newly created resource in storage.
//      */
//     public function store(Request $request)
//     {
//         //
//     }

//     /**
//      * Display the specified resource.
//      */
//     public function show(Employee $employee)
//     {
//         //
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit(Employee $employee)
//     {
//         //
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update(Request $request, Employee $employee)
//     {
//         //
//     }

//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy(Employee $employee)
//     {
//         //
//     }
// }
