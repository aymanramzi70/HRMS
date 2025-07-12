<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; // لاستخدام الصلاحيات

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('manage departments'); // التأكد أن المستخدم لديه صلاحية إدارة الأقسام
        $departments = Department::paginate(10); // جلب الأقسام مع تقسيمها لصفحات
        return view('departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('manage departments');
        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('manage departments');

        $request->validate([
            'name_ar' => 'required|string|max:255|unique:departments,name_ar',
            'name_en' => 'required|string|max:255|unique:departments,name_en',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')
            ->with('success', __('messages.Department created successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        Gate::authorize('manage departments');
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        Gate::authorize('manage departments');

        $request->validate([
            'name_ar' => 'required|string|max:255|unique:departments,name_ar,' . $department->id,
            'name_en' => 'required|string|max:255|unique:departments,name_en,' . $department->id,
        ]);

        $department->update($request->all());

        return redirect()->route('departments.index')
            ->with('success', __('messages.Department updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        Gate::authorize('manage departments');
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', __('messages.Department deleted successfully.'));
    }
}
