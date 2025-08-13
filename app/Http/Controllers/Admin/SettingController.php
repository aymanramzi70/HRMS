<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Gate;
class SettingController extends Controller
{
    /**
     * Display a listing of the settings.
     */
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }
    /**
     * Update the specified settings in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'company_name' => 'nullable|string|max:255',
            'hr_email' => 'nullable|email|max:255',
            'default_leave_days' => 'nullable|integer|min:0',
        ]);
        foreach ($request->all() as $key => $value) {
            if (in_array($key, ['_token', '_method'])) {
                continue;
            }
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        return redirect()->route('admin.settings.index')->with('success', __('messages.Settings updated successfully.'));
    }
}
