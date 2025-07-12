<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; // لاستخدام الصلاحيات

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('manage designations'); // التأكد أن المستخدم لديه صلاحية إدارة المسميات الوظيفية
        $designations = Designation::paginate(10); // جلب المسميات الوظيفية مع تقسيمها لصفحات
        return view('designations.index', compact('designations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('manage designations');
        return view('designations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('manage designations');

        $request->validate([
            'name_ar' => 'required|string|max:255|unique:designations,name_ar',
            'name_en' => 'required|string|max:255|unique:designations,name_en',
        ]);

        Designation::create($request->all());

        return redirect()->route('designations.index')
            ->with('success', __('messages.Designation created successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Designation $designation)
    {
        Gate::authorize('manage designations');
        return view('designations.edit', compact('designation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Designation $designation)
    {
        Gate::authorize('manage designations');

        $request->validate([
            'name_ar' => 'required|string|max:255|unique:designations,name_ar,' . $designation->id,
            'name_en' => 'required|string|max:255|unique:designations,name_en,' . $designation->id,
        ]);

        $designation->update($request->all());

        return redirect()->route('designations.index')
            ->with('success', __('messages.Designation updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Designation $designation)
    {
        Gate::authorize('manage designations');
        $designation->delete();

        return redirect()->route('designations.index')
            ->with('success', __('messages.Designation deleted successfully.'));
    }
}
