<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    activityLogs: Object,
    filters: Object,
    logNames: Array,
    users: Array,
});

const form = useForm({
    search: props.filters.search || '',
    log_name: props.filters.log_name || '',
    causer_id: props.filters.causer_id || '',
});

const resetFilters = () => {
    form.search = '';
    form.log_name = '';
    form.causer_id = '';
    router.get(route('activity-logs.index'));
};

watch(
    () => form.data(),
    () => {
        router.get(route('activity-logs.index'), form.data(), {
            preserveState: true,
            replace: true,
        });
    },
    { deep: true }
);

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
    return new Date(dateString).toLocaleDateString(navigator.language, options);
};
</script>

<template>
    <Head :title="__('messages.Activity Log')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('messages.Activity Log') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Filter Activities') }}</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <div>
                                <InputLabel for="search" :value="__('messages.Search')" />
                                <TextInput
                                    id="search"
                                    type="text"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    v-model="form.search"
                                    :placeholder="__('messages.Search by description, subject, log name, or event')"
                                />
                            </div>
                            <div>
                                <InputLabel for="log_name" :value="__('messages.Log Name')" />
                                <SelectInput
                                    id="log_name"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    v-model="form.log_name"
                                    :options="[{ value: '', label: __('messages.All') }, ...logNames.map(name => ({ value: name, label: name }))]"
                                />
                            </div>
                            <div>
                                <InputLabel for="causer_id" :value="__('messages.Causer')" />
                                <SelectInput
                                    id="causer_id"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    v-model="form.causer_id"
                                    :options="[{ value: '', label: __('messages.All') }, ...users.map(user => ({ value: user.id, label: user.name }))]"
                                />
                            </div>
                            <div class="flex items-end md:col-span-3 justify-end mt-4 space-x-3" :class="{'flex-row-reverse space-x-reverse': $page.props.locale == 'ar'}">
                                <PrimaryButton @click="router.get(route('activity-logs.index'), form.data(), { preserveState: true, replace: true })" class="bg-indigo-600 hover:bg-indigo-700">
                                    <i class="fas fa-filter mr-2"></i> {{ __('messages.Apply Filters') }}
                                </PrimaryButton>
                                <PrimaryButton @click="resetFilters" class="bg-gray-600 hover:bg-gray-700">
                                    <i class="fas fa-redo mr-2"></i> {{ __('messages.Reset Filters') }}
                                </PrimaryButton>
                            </div>
                        </div>

                        <div class="overflow-x-auto mt-6 shadow-md rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Description') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Log Name') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Event') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Subject Type') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Causer') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Date') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Actions') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="log in activityLogs.data" :key="log.id" class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ log.description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ log.log_name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ log.event }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ log.subject_type ? log.subject_type.split('\\').pop() : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ log.causer ? log.causer.name : __('messages.System') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ formatDate(log.created_at) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <Link :href="route('activity-logs.show', log.id)" class="text-blue-600 hover:text-blue-900 font-semibold transition duration-150 ease-in-out">
                                                {{ __('messages.View Details') }}
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="activityLogs.data.length === 0">
                                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            {{ __('messages.No activity logs found.') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="activityLogs.links" class="mt-8" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
