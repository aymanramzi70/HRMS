<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Employee; // لاستخدام نموذج الموظف
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // لاستخدام نظام التخزين في Laravel
use Illuminate\Support\Facades\Auth; // لاستخدام Auth

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource (documents).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $documentsQuery = Document::with('employee')->latest('created_at');

        // تصفية المستندات بناءً على دور المستخدم
        if ($user->hasRole('employee')) {
            // الموظف يرى مستنداته الخاصة فقط
            $employee = $user->employee;
            if ($employee) {
                $documentsQuery->where('employee_id', $employee->id);
            } else {
                $documentsQuery->whereRaw('1 = 0'); // لا تعرض أي شيء إذا لم يكن هناك ملف موظف مرتبط
            }
        }
        // Admin و Manager يرون كل المستندات (ما لم يتم تطبيق فلاتر)

        // فلاتر البحث
        if ($request->has('employee_id') && !empty($request->employee_id)) {
            // فلتر الموظف للمدراء والمسؤولين فقط
            if ($user->hasAnyRole(['admin', 'manager'])) {
                $documentsQuery->where('employee_id', $request->employee_id);
            }
        }

        if ($request->has('name') && !empty($request->name)) {
            $searchTerm = $request->name;
            $documentsQuery->where(function ($q) use ($searchTerm) {
                $q->where('name_ar', 'like', '%' . $searchTerm . '%')
                    ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
            });
        }

        $documents = $documentsQuery->paginate(10)->withQueryString();
        $employees = Employee::all(); // قائمة الموظفين للاستخدام في الفلاتر (للمدراء/المسؤولين)

        return view('documents.index', compact('documents', 'employees'));
    }

    /**
     * Show the form for creating a new document.
     */
    public function create()
    {
        // فقط المدراء والمسؤولون يمكنهم تحديد الموظف
        // الموظف العادي يرفع مستندات تخصه هو
        $employees = Auth::user()->hasAnyRole(['admin', 'manager']) ? Employee::all() : collect([Auth::user()->employee]);
        return view('documents.create', compact('employees'));
    }

    /**
     * Store a newly created document in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'document_file' => 'required|file|max:10240', // 10MB Max (adjust as needed)
            'description' => 'nullable|string|max:1000',
        ]);

        // التعامل مع رفع الملف
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('documents', $fileName, 'public'); // التخزين في 'storage/app/public/documents'

            Document::create([
                'employee_id' => $request->employee_id,
                'name_ar' => $request->name_ar,
                'name_en' => $request->name_en,
                'file_path' => $filePath,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'description' => $request->description,
            ]);

            return redirect()->route('documents.index')->with('success', __('messages.Document uploaded successfully.'));
        }

        return redirect()->back()->with('error', __('messages.File upload failed.'));
    }

    /**
     * Display the specified document (show details).
     */
    public function show(Document $document)
    {
        // التأكد أن المستخدم لديه صلاحية رؤية المستند (إما يخصه أو لديه صلاحية عامة)
        if (Auth::user()->hasRole('employee') && $document->employee_id !== Auth::user()->employee->id) {
            abort(403, __('messages.Unauthorized action.'));
        }
        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified document's metadata.
     */
    public function edit(Document $document)
    {
        // التأكد أن المستخدم لديه صلاحية تعديل المستند
        if (Auth::user()->hasRole('employee') && $document->employee_id !== Auth::user()->employee->id) {
            abort(403, __('messages.Unauthorized action.'));
        }
        $employees = Employee::all();
        return view('documents.edit', compact('document', 'employees'));
    }

    /**
     * Update the specified document's metadata in storage.
     */
    public function update(Request $request, Document $document)
    {
        // التأكد أن المستخدم لديه صلاحية تعديل المستند
        if (Auth::user()->hasRole('employee') && $document->employee_id !== Auth::user()->employee->id) {
            abort(403, __('messages.Unauthorized action.'));
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $document->update($request->except('document_file')); // لا نحدث الملف نفسه هنا

        return redirect()->route('documents.index')->with('success', __('messages.Document updated successfully.'));
    }

    /**
     * Remove the specified document from storage.
     */
    public function destroy(Document $document)
    {
        // التأكد أن المستخدم لديه صلاحية حذف المستند
        if (Auth::user()->hasRole('employee') && $document->employee_id !== Auth::user()->employee->id) {
            abort(403, __('messages.Unauthorized action.'));
        }

        // حذف الملف من نظام التخزين
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', __('messages.Document deleted successfully.'));
    }

    /**
     * Download the specified document.
     */
    public function download(Document $document)
    {
        // التأكد أن المستخدم لديه صلاحية تحميل المستند
        if (Auth::user()->hasRole('employee') && $document->employee_id !== Auth::user()->employee->id) {
            abort(403, __('messages.Unauthorized action.'));
        }

        // استخدام Storage::download لتحميل الملف
        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, basename($document->file_path));
        }

        return redirect()->back()->with('error', __('messages.File not found.'));
    }
}
