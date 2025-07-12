<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Employee Name (Hidden for employees uploading their own documents) --}}
    @if (auth()->user()->hasAnyRole(['admin', 'manager']))
        <div>
            <x-input-label for="employee_id" :value="__('messages.Employee')" />
            <select id="employee_id" name="employee_id"
                class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required>
                <option value="">{{ __('messages.Select Employee') }}</option>
                @foreach ($employees as $employeeOption)
                    {{-- renamed to employeeOption to avoid conflict with $employee in edit view --}}
                    <option value="{{ $employeeOption->id }}"
                        {{ old('employee_id', $document->employee_id ?? '') == $employeeOption->id ? 'selected' : '' }}>
                        {{ $employeeOption->first_name_en }} {{ $employeeOption->last_name_en }}
                        ({{ $employeeOption->first_name_ar }} {{ $employeeOption->last_name_ar }})
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('employee_id')" />
        </div>
    @else
        {{-- For regular employees, the employee_id is set to their own ID automatically --}}
        <input type="hidden" name="employee_id" value="{{ auth()->user()->employee->id ?? '' }}">
    @endif

    {{-- Document Name (AR) --}}
    <div>
        <x-input-label for="name_ar" :value="__('messages.Document Name (AR)')" />
        <x-text-input id="name_ar" name="name_ar" type="text" class="mt-1 block w-full" :value="old('name_ar', $document->name_ar ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('name_ar')" />
    </div>

    {{-- Document Name (EN) --}}
    <div>
        <x-input-label for="name_en" :value="__('messages.Document Name (EN)')" />
        <x-text-input id="name_en" name="name_en" type="text" class="mt-1 block w-full" :value="old('name_en', $document->name_en ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('name_en')" />
    </div>

    {{-- Document File (Only for Create Form) --}}
    @if (!isset($document->id))
        {{-- This means it's a create form --}}
        <div>
            <x-input-label for="document_file" :value="__('messages.Select File')" />
            <input type="file" id="document_file" name="document_file"
                class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-1"
                required>
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.Max file size: 10MB') }}</p>
            <x-input-error class="mt-2" :messages="$errors->get('document_file')" />
        </div>
    @else
        {{-- Display current file name for edit form --}}
        <div>
            <x-input-label :value="__('messages.Current File')" />
            <p class="mt-1 text-sm text-gray-900 truncate">
                <a href="{{ route('documents.download', $document->id) }}" class="text-blue-600 hover:underline">
                    {{ basename($document->file_path) }}
                </a>
            </p>
        </div>
    @endif
</div>

{{-- Description --}}
<div class="mt-4">
    <x-input-label for="description" :value="__('messages.Description')" />
    <textarea id="description" name="description" rows="4"
        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $document->description ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
