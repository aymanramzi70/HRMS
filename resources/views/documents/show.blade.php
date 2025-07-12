<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Document Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="mb-4">
                        <p><strong>{{ __('messages.Employee Name') }}:</strong> {{ $document->employee->first_name_en }}
                            {{ $document->employee->last_name_en }} ({{ $document->employee->first_name_ar }}
                            {{ $document->employee->last_name_ar }})</p>
                        <p><strong>{{ __('messages.Document Name (AR)') }}:</strong> {{ $document->name_ar }}</p>
                        <p><strong>{{ __('messages.Document Name (EN)') }}:</strong> {{ $document->name_en }}</p>
                        <p><strong>{{ __('messages.File Type') }}:</strong> {{ $document->file_type }}</p>
                        <p><strong>{{ __('messages.File Size') }}:</strong>
                            {{ number_format($document->file_size / 1024, 2) }} KB</p>
                        <p><strong>{{ __('messages.Uploaded On') }}:</strong>
                            {{ $document->created_at->format('Y-m-d H:i') }}</p>
                        <p><strong>{{ __('messages.Description') }}:</strong>
                            {{ $document->description ?? __('messages.N/A') }}</p>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('documents.download', $document->id) }}"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">
                            {{ __('messages.Download File') }}
                        </a>
                        <a href="{{ route('documents.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
