<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Asset Details') }}: <span class="text-indigo-600">{{ $asset->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                        {{ __('messages.Asset Information') }}</h3> {{-- Added a main title for the section --}}

                    {{-- General Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.General Information') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Asset Name') }}:</strong> {{ $asset->name }}</p>
                            <p><strong>{{ __('messages.Serial Number') }}:</strong>
                                {{ $asset->serial_number ?? __('messages.N/A') }}</p>
                            <p><strong>{{ __('messages.Asset Tag') }}:</strong>
                                {{ $asset->asset_tag ?? __('messages.N/A') }}</p>
                            <p class="md:col-span-2"><strong>{{ __('messages.Description') }}:</strong>
                                {{ $asset->description ?? __('messages.N/A') }}</p> {{-- Span two columns --}}
                            <p><strong>{{ __('messages.Purchase Price') }}:</strong>
                                {{ $asset->purchase_price ? number_format($asset->purchase_price, 2) : __('messages.N/A') }}
                            </p>
                            <p><strong>{{ __('messages.Purchase Date') }}:</strong>
                                {{ $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : __('messages.N/A') }}
                            </p>
                            <p><strong>{{ __('messages.Status') }}:</strong>
                                <span
                                    class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                                    @if ($asset->status == 'available') bg-green-100 text-green-800
                                    @elseif($asset->status == 'assigned') bg-blue-100 text-blue-800
                                    @elseif($asset->status == 'maintenance') bg-yellow-100 text-yellow-800
                                    @elseif($asset->status == 'damaged') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ __('messages.' . ucfirst($asset->status)) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    {{-- Assignment Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Assignment Information') }}</h4> {{-- New title for this section --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Assigned To Employee') }}:</strong>
                                @if ($asset->employee)
                                    {{ $asset->employee->first_name_en }} {{ $asset->employee->last_name_en }}
                                    ({{ $asset->employee->first_name_ar }} {{ $asset->employee->last_name_ar }})
                                @else
                                    {{ __('messages.Not Assigned') }}
                                @endif
                            </p>
                            <p><strong>{{ __('messages.Assigned Date') }}:</strong>
                                {{ $asset->assigned_date ? $asset->assigned_date->format('Y-m-d') : __('messages.N/A') }}
                            </p>
                            <p><strong>{{ __('messages.Returned Date') }}:</strong>
                                {{ $asset->returned_date ? $asset->returned_date->format('Y-m-d') : __('messages.N/A') }}
                            </p>
                        </div>
                    </div>

                    {{-- Audit Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Audit Information') }}</h4> {{-- New title for this section --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Created At') }}:</strong>
                                {{ $asset->created_at->format('Y-m-d H:i') }}</p>
                            <p><strong>{{ __('messages.Updated At') }}:</strong>
                                {{ $asset->updated_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>

                    <div
                        class="mt-6 flex justify-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                        @can('manage assets')
                            {{-- Can edit/delete --}}
                            <a href="{{ route('assets.edit', $asset->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-edit mr-2"></i> {{ __('messages.Edit Asset') }}
                            </a>
                            <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="inline-block"
                                onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this asset?') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-trash-alt mr-2"></i> {{ __('messages.Delete') }}
                                </button>
                            </form>
                        @endcan
                        <a href="{{ route('assets.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>


{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Asset Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="mb-4">
                        <p><strong>{{ __('messages.Asset Name') }}:</strong> {{ $asset->name }}</p>
                        <p><strong>{{ __('messages.Serial Number') }}:</strong>
                            {{ $asset->serial_number ?? __('messages.N/A') }}</p>
                        <p><strong>{{ __('messages.Asset Tag') }}:</strong>
                            {{ $asset->asset_tag ?? __('messages.N/A') }}</p>
                        <p><strong>{{ __('messages.Description') }}:</strong>
                            {{ $asset->description ?? __('messages.N/A') }}</p>
                        <p><strong>{{ __('messages.Purchase Price') }}:</strong>
                            {{ $asset->purchase_price ? number_format($asset->purchase_price, 2) : __('messages.N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Purchase Date') }}:</strong>
                            {{ $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : __('messages.N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Status') }}:</strong>
                            {{ __('messages.' . ucfirst($asset->status)) }}</p>
                        <p><strong>{{ __('messages.Assigned To Employee') }}:</strong>
                            @if ($asset->employee)
                                {{ $asset->employee->first_name_en }} {{ $asset->employee->last_name_en }}
                                ({{ $asset->employee->first_name_ar }} {{ $asset->employee->last_name_ar }})
                            @else
                                {{ __('messages.Not Assigned') }}
                            @endif
                        </p>
                        <p><strong>{{ __('messages.Assigned Date') }}:</strong>
                            {{ $asset->assigned_date ? $asset->assigned_date->format('Y-m-d') : __('messages.N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Returned Date') }}:</strong>
                            {{ $asset->returned_date ? $asset->returned_date->format('Y-m-d') : __('messages.N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Created At') }}:</strong>
                            {{ $asset->created_at->format('Y-m-d H:i') }}</p>
                        <p><strong>{{ __('messages.Updated At') }}:</strong>
                            {{ $asset->updated_at->format('Y-m-d H:i') }}</p>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('assets.edit', $asset->id) }}"
                            class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mr-2">
                            {{ __('messages.Edit Asset') }}
                        </a>
                        <a href="{{ route('assets.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
