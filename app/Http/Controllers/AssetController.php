<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee; // استيراد نموذج الموظف
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // استيراد Rule للتحقق من uniqueness

class AssetController extends Controller
{
    /**
     * Display a listing of the assets.
     */
    public function index()
    {
        // جلب جميع الأصول مع معلومات الموظف المرتبط بها (إذا وجد)
        $assets = Asset::with('employee')->latest()->paginate(10);
        return view('assets.index', compact('assets'));
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        $employees = Employee::all(); // جلب جميع الموظفين لاختيار من بينهم
        return view('assets.create', compact('employees'));
    }

    /**
     * Store a newly created asset in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',
            'asset_tag' => 'nullable|string|max:255|unique:assets,asset_tag',
            'description' => 'nullable|string',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'status' => 'required|string|in:available,assigned,maintenance,damaged,retired', // حالات محددة
            'employee_id' => 'nullable|exists:employees,id', // يجب أن يكون معرف موظف موجود
            'assigned_date' => 'nullable|date|required_with:employee_id', // مطلوب إذا تم تحديد موظف
            'returned_date' => 'nullable|date|after_or_equal:assigned_date', // يجب أن يكون بعد أو يساوي تاريخ التخصيص
        ]);

        $asset = Asset::create($request->all());

        // تحديث حالة الأصل وتواريخ التخصيص/الإرجاع بناءً على employee_id
        if ($request->employee_id) {
            $asset->status = 'assigned';
            $asset->assigned_date = $request->assigned_date ?? now(); // تعيين تاريخ التخصيص إذا لم يكن موجوداً
            $asset->returned_date = null; // لا يوجد تاريخ إرجاع عند التخصيص
        } else {
            $asset->status = 'available';
            $asset->assigned_date = null;
            $asset->returned_date = null; // لا يوجد تاريخ إرجاع إذا لم يكن مخصصاً
        }
        $asset->save();


        return redirect()->route('assets.index')
            ->with('success', __('messages.Asset created successfully.'));
    }

    /**
     * Display the specified asset.
     */
    public function show(Asset $asset)
    {
        return view('assets.show', compact('asset'));
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit(Asset $asset)
    {
        $employees = Employee::all();
        return view('assets.edit', compact('asset', 'employees'));
    }

    /**
     * Update the specified asset in storage.
     */
    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('assets')->ignore($asset->id)],
            'asset_tag' => ['nullable', 'string', 'max:255', Rule::unique('assets')->ignore($asset->id)],
            'description' => 'nullable|string',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'status' => 'required|string|in:available,assigned,maintenance,damaged,retired',
            'employee_id' => 'nullable|exists:employees,id',
            'assigned_date' => 'nullable|date|required_with:employee_id',
            'returned_date' => 'nullable|date|after_or_equal:assigned_date',
        ]);

        // منطق تحديث الحالة بناءً على التخصيص
        $oldEmployeeId = $asset->employee_id; // حفظ الموظف القديم
        $newEmployeeId = $request->employee_id;

        $asset->update($request->all());

        // إذا تم تخصيص الأصل لموظف جديد أو تم تغيير الموظف
        if ($newEmployeeId && $newEmployeeId != $oldEmployeeId) {
            $asset->status = 'assigned';
            $asset->assigned_date = $request->assigned_date ?? now();
            $asset->returned_date = null;
        }
        // إذا تم إلغاء تخصيص الأصل (أي كان مخصصاً وأصبح employee_id فارغاً)
        elseif (!$newEmployeeId && $oldEmployeeId) {
            $asset->status = 'available';
            $asset->assigned_date = null;
            $asset->returned_date = $request->returned_date ?? now(); // تعيين تاريخ الإرجاع
        }
        // إذا كانت الحالة قد تغيرت يدوياً (مثال: من متاح إلى صيانة)
        elseif ($request->status && $request->status !== $asset->status) {
            $asset->status = $request->status;
        }
        $asset->save();


        return redirect()->route('assets.index')
            ->with('success', __('messages.Asset updated successfully.'));
    }

    /**
     * Remove the specified asset from storage.
     */
    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')
            ->with('success', __('messages.Asset deleted successfully.'));
    }
}
// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class AssetController extends Controller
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
//     public function show(string $id)
//     {
//         //
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit(string $id)
//     {
//         //
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update(Request $request, string $id)
//     {
//         //
//     }

//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy(string $id)
//     {
//         //
//     }
// }
