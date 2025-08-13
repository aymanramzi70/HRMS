<?php
namespace App\Http\Controllers;
use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class AssetController extends Controller
{
    /**
     * Display a listing of the assets.
     */
    public function index()
    {
        $assets = Asset::with('employee')->latest()->paginate(10);
        return view('assets.index', compact('assets'));
    }
    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        $employees = Employee::all();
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
            'status' => 'required|string|in:available,assigned,maintenance,damaged,retired',
            'employee_id' => 'nullable|exists:employees,id',
            'assigned_date' => 'nullable|date|required_with:employee_id',
            'returned_date' => 'nullable|date|after_or_equal:assigned_date',
        ]);
        $asset = Asset::create($request->all());
        if ($request->employee_id) {
            $asset->status = 'assigned';
            $asset->assigned_date = $request->assigned_date ?? now();
            $asset->returned_date = null;
        } else {
            $asset->status = 'available';
            $asset->assigned_date = null;
            $asset->returned_date = null;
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
        $oldEmployeeId = $asset->employee_id;
        $newEmployeeId = $request->employee_id;
        $asset->update($request->all());
        if ($newEmployeeId && $newEmployeeId != $oldEmployeeId) {
            $asset->status = 'assigned';
            $asset->assigned_date = $request->assigned_date ?? now();
            $asset->returned_date = null;
        }
        elseif (!$newEmployeeId && $oldEmployeeId) {
            $asset->status = 'available';
            $asset->assigned_date = null;
            $asset->returned_date = $request->returned_date ?? now();
        }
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
