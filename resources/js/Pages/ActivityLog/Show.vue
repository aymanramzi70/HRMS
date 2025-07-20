<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    activity: Object,
});

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
    return new Date(dateString).toLocaleDateString(navigator.language, options);
};
</script>

<template>
    <Head :title="__('messages.Activity Details')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('messages.Activity Details') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Activity Log Entry Details') }}</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Description') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.description }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Log Name') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.log_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Event') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.event }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Subject Type') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.subject_type ? activity.subject_type.split('\\').pop() : '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Subject ID') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.subject_id || '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Causer') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.causer ? activity.causer.name : __('messages.System') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Causer ID') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ activity.causer_id || '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ __('messages.Date') }}:</p>
                                <p class="mt-1 text-gray-900 font-semibold">{{ formatDate(activity.created_at) }}</p>
                            </div>
                        </div>

                        <div class="mt-6 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">{{ __('messages.Properties') }}</h4>
                            <pre class="bg-gray-100 p-4 rounded-md text-sm overflow-auto text-gray-800 font-mono">{{ JSON.stringify(activity.properties, null, 2) }}</pre>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <Link :href="route('activity-logs.index')">
                                <PrimaryButton class="bg-gray-600 hover:bg-gray-700">
                                    <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to Activity Log') }}
                                </PrimaryButton>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
