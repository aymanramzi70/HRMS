<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Document Details') }}: <span
                class="text-indigo-600">{{ app()->getLocale() == 'ar' ? $document->name_ar : $document->name_en }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                        {{ __('messages.Document Information') }}</h3> {{-- Added a main title for the section --}}

                    {{-- Document Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.General Information') }}</h4> {{-- New title for this section --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Employee Name') }}:</strong>
                                {{ $document->employee->first_name_en }} {{ $document->employee->last_name_en }}
                                ({{ $document->employee->first_name_ar }} {{ $document->employee->last_name_ar }})</p>
                            <p><strong>{{ __('messages.Document Name (AR)') }}:</strong> {{ $document->name_ar }}</p>
                            <p><strong>{{ __('messages.Document Name (EN)') }}:</strong> {{ $document->name_en }}</p>
                            <p><strong>{{ __('messages.File Type') }}:</strong> {{ $document->file_type }}</p>
                            <p><strong>{{ __('messages.File Size') }}:</strong>
                                {{ number_format($document->file_size / 1024, 2) }} KB</p>
                            <p><strong>{{ __('messages.Uploaded On') }}:</strong>
                                {{ $document->created_at->format('Y-m-d H:i') }}</p>
                            <p class="md:col-span-2"><strong>{{ __('messages.Description') }}:</strong>
                                {{ $document->description ?? __('messages.N/A') }}</p> {{-- Span two columns --}}
                        </div>
                    </div>

                    <div
                        class="mt-6 flex justify-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                        @can('view documents')
                            {{-- Can view/download --}}
                            <a href="{{ route('documents.download', $document->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-download mr-2"></i> {{ __('messages.Download File') }}
                            </a>
                        @endcan
                        @can('edit document')
                            {{-- Can edit --}}
                            <a href="{{ route('documents.edit', $document->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-edit mr-2"></i> {{ __('messages.Edit Document') }}
                            </a>
                        @endcan
                        <a href="{{ route('documents.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
