<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Asset Name --}}
    <div>
        <x-input-label for="name" :value="__('messages.Asset Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $asset->name ?? '')" required
            autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    {{-- Serial Number --}}
    <div>
        <x-input-label for="serial_number" :value="__('messages.Serial Number')" />
        <x-text-input id="serial_number" name="serial_number" type="text" class="mt-1 block w-full"
            :value="old('serial_number', $asset->serial_number ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('serial_number')" />
    </div>

    {{-- Asset Tag --}}
    <div>
        <x-input-label for="asset_tag" :value="__('messages.Asset Tag')" />
        <x-text-input id="asset_tag" name="asset_tag" type="text" class="mt-1 block w-full" :value="old('asset_tag', $asset->asset_tag ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('asset_tag')" />
    </div>

    {{-- Purchase Price --}}
    <div>
        <x-input-label for="purchase_price" :value="__('messages.Purchase Price')" />
        <x-text-input id="purchase_price" name="purchase_price" type="number" step="0.01" min="0"
            class="mt-1 block w-full" :value="old('purchase_price', $asset->purchase_price ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('purchase_price')" />
    </div>

    {{-- Purchase Date --}}
    <div>
        <x-input-label for="purchase_date" :value="__('messages.Purchase Date')" />
        <x-text-input id="purchase_date" name="purchase_date" type="date" class="mt-1 block w-full"
            :value="old('purchase_date', $asset->purchase_date?->format('Y-m-d') ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('purchase_date')" />
    </div>

    {{-- Status --}}
    <div>
        <x-input-label for="status" :value="__('messages.Status')" />
        <select id="status" name="status"
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            <option value="available" {{ old('status', $asset->status ?? '') == 'available' ? 'selected' : '' }}>
                {{ __('messages.Available') }}</option>
            <option value="assigned" {{ old('status', $asset->status ?? '') == 'assigned' ? 'selected' : '' }}>
                {{ __('messages.Assigned') }}</option>
            <option value="maintenance" {{ old('status', $asset->status ?? '') == 'maintenance' ? 'selected' : '' }}>
                {{ __('messages.Maintenance') }}</option>
            <option value="damaged" {{ old('status', $asset->status ?? '') == 'damaged' ? 'selected' : '' }}>
                {{ __('messages.Damaged') }}</option>
            <option value="retired" {{ old('status', $asset->status ?? '') == 'retired' ? 'selected' : '' }}>
                {{ __('messages.Retired') }}</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    {{-- Assigned Employee --}}
    <div>
        <x-input-label for="employee_id" :value="__('messages.Assigned To Employee')" />
        <select id="employee_id" name="employee_id"
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">{{ __('messages.Not Assigned') }}</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    {{ old('employee_id', $asset->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                    {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }}
                    {{ $employee->last_name_ar }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
    </div>

    {{-- Assigned Date --}}
    <div>
        <x-input-label for="assigned_date" :value="__('messages.Assigned Date')" />
        <x-text-input id="assigned_date" name="assigned_date" type="date" class="mt-1 block w-full"
            :value="old('assigned_date', $asset->assigned_date?->format('Y-m-d') ?? '')" />
        <x-input-error :messages="$errors->get('assigned_date')" class="mt-2" />
    </div>

    {{-- Returned Date --}}
    <div>
        <x-input-label for="returned_date" :value="__('messages.Returned Date')" />
        <x-text-input id="returned_date" name="returned_date" type="date" class="mt-1 block w-full"
            :value="old('returned_date', $asset->returned_date?->format('Y-m-d') ?? '')" />
        <x-input-error :messages="$errors->get('returned_date')" class="mt-2" />
    </div>
</div>

{{-- Description --}}
<div class="mt-4">
    <x-input-label for="description" :value="__('messages.Description')" />
    <textarea id="description" name="description" rows="4"
        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $asset->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
