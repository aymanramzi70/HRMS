<div class="grid grid-cols-1 md:grid-cols-2 gap-6"> {{-- Main grid for two columns --}}
    {{-- Name (AR) --}}
    <div>
        <x-input-label for="name_ar" :value="__('messages.Department Name (AR)')" />
        <x-text-input id="name_ar" name="name_ar" type="text" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" :value="old('name_ar', $department->name_ar ?? '')" required
            autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('name_ar')" />
    </div>

    {{-- Name (EN) --}}
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="name_en" :value="__('messages.Department Name (EN)')" />
        <x-text-input id="name_en" name="name_en" type="text" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" :value="old('name_en', $department->name_en ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('name_en')" />
    </div>
</div>
