<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 text-gray-900">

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
                        <h3 class="text-2xl font-bold text-gray-800">{{ __('messages.Manage Employees') }}</h3>
                        {{-- Added a title for the section --}}
                        @can('create employee')
                            <a href="{{ route('employees.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-plus-circle mr-2"></i> {{ __('messages.Add New Employee') }}
                            </a>
                        @endcan
                    </div>

                    {{-- Search and Filter Form --}}
                    <form method="GET" action="{{ route('employees.index') }}"
                        class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added padding, border, shadow, and background color --}}
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <x-input-label for="search" :value="__('messages.Search')" class="sr-only" /> {{-- Added label for accessibility --}}
                                <x-text-input type="text" name="search"
                                    placeholder="{{ __('messages.Search employees...') }}" value="{{ $search ?? '' }}"
                                    class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" />
                                <x-input-error :messages="$errors->get('search')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="status" :value="__('messages.Status')" class="sr-only" /> {{-- Added label for accessibility --}}
                                <select name="status"
                                    class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">{{ __('messages.All Statuses') }}</option>
                                    <option value="active" {{ ($statusFilter ?? '') == 'active' ? 'selected' : '' }}>
                                        {{ __('messages.Active') }}</option>
                                    <option value="on_leave"
                                        {{ ($statusFilter ?? '') == 'on_leave' ? 'selected' : '' }}>
                                        {{ __('messages.On Leave') }}</option>
                                    <option value="terminated"
                                        {{ ($statusFilter ?? '') == 'terminated' ? 'selected' : '' }}>
                                        {{ __('messages.Terminated') }}</option>
                                    <option value="resigned"
                                        {{ ($statusFilter ?? '') == 'resigned' ? 'selected' : '' }}>
                                        {{ __('messages.Resigned') }}</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            {{-- Department Filter --}}
                            <div>
                                <x-input-label for="department_id" :value="__('messages.Department')" class="sr-only" />
                                {{-- Added label for accessibility --}}
                                <select name="department_id"
                                    class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">{{ __('messages.All Departments') }}</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? $department->name_ar : $department->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Designation Filter --}}
                            <div>
                                <x-input-label for="designation_id" :value="__('messages.Designation')" class="sr-only" />
                                {{-- Added label for accessibility --}}
                                <select name="designation_id"
                                    class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">{{ __('messages.All Designations') }}</option>
                                    @foreach ($designations as $designation)
                                        <option value="{{ $designation->id }}"
                                            {{ request('designation_id') == $designation->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? $designation->name_ar : $designation->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-end mt-6 space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                            {{-- Increased margin-top and added space-x --}}
                            <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                {{-- Changed color to indigo --}}
                                <i class="fas fa-filter mr-2"></i> {{ __('messages.Apply Filters') }}
                            </x-primary-button>
                            @if (request('search') || request('status') || request('department_id') || request('designation_id'))
                                <a href="{{ route('employees.index') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    {{-- Changed color to gray --}}
                                    <i class="fas fa-redo mr-2"></i> {{ __('messages.Clear Filters') }}
                                </a>
                            @endif
                        </div>
                    </form>

                    {{-- Flash Messages (Error) --}}
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <div class="overflow-x-auto shadow-md rounded-lg"> {{-- Added shadow and rounded corners to the table container --}}
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100"> {{-- Lighter background for table header --}}
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{-- Darker text for headers --}}
                                        {{ __('messages.ID') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Name (AR)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Name (EN)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Email') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Department') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Designation') }}</th>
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
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $employee->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $employee->first_name_ar }}
                                            {{ $employee->last_name_ar }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $employee->first_name_en }}
                                            {{ $employee->last_name_en }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $employee->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ app()->getLocale() == 'ar' ? $employee->department->name_ar ?? __('messages.N/A') : $employee->department->name_en ?? __('messages.N/A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ app()->getLocale() == 'ar' ? $employee->designation->name_ar ?? __('messages.N/A') : $employee->designation->name_en ?? __('messages.N/A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if ($employee->status == 'active') bg-green-100 text-green-800
                                                @elseif($employee->status == 'on_leave') bg-blue-100 text-blue-800
                                                @elseif($employee->status == 'terminated') bg-red-100 text-red-800
                                                @elseif($employee->status == 'resigned') bg-gray-100 text-gray-800 @endif">
                                                {{ __('messages.' . ucfirst($employee->status)) }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            @can('view employees')
                                                <a href="{{ route('employees.show', $employee->id) }}"
                                                    class="text-blue-600 hover:text-blue-900 font-semibold transition duration-150 ease-in-out mr-3">
                                                    {{ __('messages.View') }}
                                                </a>
                                            @endcan
                                            @can('edit employee')
                                                <a href="{{ route('employees.edit', $employee->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 font-semibold transition duration-150 ease-in-out mr-3">
                                                    {{ __('messages.Edit') }}
                                                </a>
                                            @endcan
                                            @can('delete employee')
                                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this employee?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 font-semibold transition duration-150 ease-in-out">
                                                        {{ __('messages.Delete') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                            {{ __('messages.No employees found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8">
                        {{ $employees->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit User') }}: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('users.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="name" :value="__('messages.Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block
{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4 flex justify-between items-center">
                        @can('create employee')
                            <a href="{{ route('employees.create') }}"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('messages.Add New Employee') }}
                            </a>
                        @endcan
                    </div>

                    <form method="GET" action="{{ route('employees.index') }}" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <x-text-input type="text" name="search"
                                    placeholder="{{ __('messages.Search employees...') }}" value="{{ $search ?? '' }}"
                                    class="block w-full" />
                                <x-input-error :messages="$errors->get('search')" class="mt-2" />
                            </div>

                            <div>
                                <select name="status"
                                    class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">{{ __('messages.All Statuses') }}</option>
                                    <option value="active" {{ ($statusFilter ?? '') == 'active' ? 'selected' : '' }}>
                                        {{ __('messages.Active') }}</option>
                                    <option value="on_leave"
                                        {{ ($statusFilter ?? '') == 'on_leave' ? 'selected' : '' }}>
                                        {{ __('messages.On Leave') }}</option>
                                    <option value="terminated"
                                        {{ ($statusFilter ?? '') == 'terminated' ? 'selected' : '' }}>
                                        {{ __('messages.Terminated') }}</option>
                                    <option value="resigned"
                                        {{ ($statusFilter ?? '') == 'resigned' ? 'selected' : '' }}>
                                        {{ __('messages.Resigned') }}</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div>
                                <select name="department_id"
                                    class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">{{ __('messages.All Departments') }}</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? $department->name_ar : $department->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <select name="designation_id"
                                    class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">{{ __('messages.All Designations') }}</option>
                                    @foreach ($designations as $designation)
                                        <option value="{{ $designation->id }}"
                                            {{ request('designation_id') == $designation->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? $designation->name_ar : $designation->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button type="submit">
                                {{ __('messages.Apply Filters') }}
                            </x-primary-button>
                            @if (request('search') || request('status') || request('department_id') || request('designation_id'))
                                <a href="{{ route('employees.index') }}"
                                    class="ml-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    {{ __('messages.Clear Filters') }}
                                </a>
                            @endif
                        </div>
                    </form>


                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Name (AR)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Name (EN)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Email') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Department') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Designation') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Status') }}</th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">{{ __('messages.Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->first_name_ar }}
                                            {{ $employee->last_name_ar }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->first_name_en }}
                                            {{ $employee->last_name_en }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ app()->getLocale() == 'ar' ? $employee->department->name_ar ?? __('messages.N/A') : $employee->department->name_en ?? __('messages.N/A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ app()->getLocale() == 'ar' ? $employee->designation->name_ar ?? __('messages.N/A') : $employee->designation->name_en ?? __('messages.N/A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ __('messages.' . ucfirst($employee->status)) }}</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            @can('view employees')
                                                <a href="{{ route('employees.show', $employee->id) }}"
                                                    class="text-blue-600 hover:text-blue-900 ml-2">{{ __('messages.View') }}</a>
                                            @endcan
                                            @can('edit employee')
                                                <a href="{{ route('employees.edit', $employee->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 ml-2">{{ __('messages.Edit') }}</a>
                                            @endcan
                                            @can('delete employee')
                                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this employee?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 ml-2">{{ __('messages.Delete') }}</button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                            {{ __('messages.No employees found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $employees->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}












{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('employees.create') }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Add New Employee') }}
                        </a>
                    </div>



                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif



                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Name (AR)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Name (EN)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Email') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Job Title') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Status') }}</th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">{{ __('messages.Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($employees as $employee)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->first_name_ar }}
                                            {{ $employee->last_name_ar }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->first_name_en }}
                                            {{ $employee->last_name_en }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ app()->getLocale() == 'ar' ? $employee->job_title_ar : $employee->job_title_en }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->status }}</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            <a href="{{ route('employees.show', $employee->id) }}"
                                                class="text-blue-600 hover:text-blue-900 ml-2">{{ __('messages.View') }}</a>
                                            <a href="{{ route('employees.edit', $employee->id) }}"
                                                class="text-indigo-600 hover:text-indigo-900 ml-2">{{ __('messages.Edit') }}</a>
                                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                                method="POST" class="inline-block"
                                                onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this employee?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900 ml-2">{{ __('messages.Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $employees->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4 flex justify-between items-center">
                        <a href="{{ route('employees.create') }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Add New Employee') }}
                        </a> --}}

{{-- نموذج البحث والتصفية --}}
{{-- <form method="GET" action="{{ route('employees.index') }}"
                            class="flex items-center space-x-4 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                            <div class="relative">
                                <x-text-input type="text" name="search"
                                    placeholder="{{ __('messages.Search employees...') }}" value="{{ $search ?? '' }}"
                                    class="block w-full" />
                                <x-input-error :messages="$errors->get('search')" class="mt-2" />
                            </div>

                            <div class="relative">
                                <select name="status"
                                    class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="all" {{ ($statusFilter ?? '') == 'all' ? 'selected' : '' }}>
                                        {{ __('messages.All Statuses') }}</option>
                                    <option value="active" {{ ($statusFilter ?? '') == 'active' ? 'selected' : '' }}>
                                        {{ __('messages.Active') }}</option>
                                    <option value="on_leave"
                                        {{ ($statusFilter ?? '') == 'on_leave' ? 'selected' : '' }}>
                                        {{ __('messages.On Leave') }}</option>
                                    <option value="terminated"
                                        {{ ($statusFilter ?? '') == 'terminated' ? 'selected' : '' }}>
                                        {{ __('messages.Terminated') }}</option>
                                    <option value="resigned"
                                        {{ ($statusFilter ?? '') == 'resigned' ? 'selected' : '' }}>
                                        {{ __('messages.Resigned') }}</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <x-primary-button type="submit">
                                {{ __('messages.Apply') }}
                            </x-primary-button>
                        </form>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Name (AR)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Name (EN)') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Email') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Job Title') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Status') }}</th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">{{ __('messages.Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->first_name_ar }}
                                            {{ $employee->last_name_ar }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->first_name_en }}
                                            {{ $employee->last_name_en }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $employee->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ app()->getLocale() == 'ar' ? $employee->job_title_ar : $employee->job_title_en }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ __('messages.' . ucfirst($employee->status)) }}</td> --}}
{{-- ترجمة حالة الموظف --}}
{{-- <td
                                            class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            <a href="{{ route('employees.show', $employee->id) }}"
                                                class="text-blue-600 hover:text-blue-900 ml-2">{{ __('messages.View') }}</a>
                                            <a href="{{ route('employees.edit', $employee->id) }}"
                                                class="text-indigo-600 hover:text-indigo-900 ml-2">{{ __('messages.Edit') }}</a>
                                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                                method="POST" class="inline-block"
                                                onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this employee?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900 ml-2">{{ __('messages.Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                            {{ __('messages.No employees found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $employees->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
