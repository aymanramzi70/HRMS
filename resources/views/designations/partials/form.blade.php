<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Name (AR) --}}
    <div>
        <x-input-label for="name_ar" :value="__('messages.Designation Name (AR)')" />
        <x-text-input id="name_ar" name="name_ar" type="text" class="mt-1 block w-full" :value="old('name_ar', $designation->name_ar ?? '')" required
            autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('name_ar')" />
    </div>

    {{-- Name (EN) --}}
    <div>
        <x-input-label for="name_en" :value="__('messages.Designation Name (EN)')" />
        <x-text-input id="name_en" name="name_en" type="text" class="mt-1 block w-full" :value="old('name_en', $designation->name_en ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('name_en')" />
    </div>
</div>
