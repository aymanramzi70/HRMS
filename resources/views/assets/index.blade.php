<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Assets Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Success!') }}</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-800">{{ __('messages.Manage Assets') }}</h3>
                        @can('manage assets')
                            <a href="{{ route('assets.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-plus-circle mr-2"></i> {{ __('messages.Add New Asset') }}
                            </a>
                        @endcan
                    </div>

                    {{-- Search and Filter Form (Optional, can be added later if needed) --}}
                    {{-- <form method="GET" action="{{ route('assets.index') }}" class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="search_asset_name" :value="__('messages.Asset Name')" class="sr-only"/>
                                <x-text-input id="search_asset_name" name="name" type="text" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="{{ __('messages.Search by asset name...') }}" value="{{ request('name') }}"/>
                            </div>
                            <div>
                                <x-input-label for="filter_status" :value="__('messages.Status')" class="sr-only"/>
                                <select id="filter_status" name="status" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('messages.All Statuses') }}</option>
                                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>{{ __('messages.Available') }}</option>
                                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>{{ __('messages.Assigned') }}</option>
                                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>{{ __('messages.Maintenance') }}</option>
                                    <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>{{ __('messages.Damaged') }}</option>
                                    <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>{{ __('messages.Retired') }}</option>
                                </select>
                            </div>
                            <div class="flex items-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                    <i class="fas fa-filter mr-2"></i> {{ __('messages.Apply Filters') }}
                                </x-primary-button>
                                @if (request('name') || request('status'))
                                    <a href="{{ route('assets.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        <i class="fas fa-redo mr-2"></i> {{ __('messages.Clear Filters') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form> --}}

                    <div class="overflow-x-auto shadow-md rounded-lg"> {{-- Added shadow and rounded corners to the table container --}}
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100"> {{-- Lighter background for table header --}}
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.ID') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Asset Name') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Serial Number') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Assigned To Employee') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Status') }}</th>
                                    <th scope="col"
                                        class="relative px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                                        <span class="sr-only">{{ __('messages.Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($assets as $asset)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $asset->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $asset->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $asset->serial_number ?? __('messages.N/A') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @if ($asset->employee)
                                                {{ $asset->employee->first_name_en }}
                                                {{ $asset->employee->last_name_en }}
                                                <br>
                                                <span
                                                    class="text-gray-500 text-xs">({{ $asset->employee->first_name_ar }}
                                                    {{ $asset->employee->last_name_ar }})</span>
                                            @else
                                                {{ __('messages.Not Assigned') }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if ($asset->status == 'available') bg-green-100 text-green-800
                                                @elseif($asset->status == 'assigned') bg-blue-100 text-blue-800
                                                @elseif($asset->status == 'maintenance') bg-yellow-100 text-yellow-800
                                                @elseif($asset->status == 'damaged') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ __('messages.' . ucfirst($asset->status)) }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            <a href="{{ route('assets.show', $asset->id) }}"
                                                class="text-blue-600 hover:text-blue-900 font-semibold transition duration-150 ease-in-out mr-3">
                                                {{ __('messages.View') }}
                                            </a>
                                            <a href="{{ route('assets.edit', $asset->id) }}"
                                                class="text-indigo-600 hover:text-indigo-900 font-semibold transition duration-150 ease-in-out mr-3">
                                                {{ __('messages.Edit') }}
                                            </a>
                                            <form action="{{ route('assets.destroy', $asset->id) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this asset?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900 font-semibold transition duration-150 ease-in-out">
                                                    {{ __('messages.Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6"
                                            class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                            {{ __('messages.No assets found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $assets->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
