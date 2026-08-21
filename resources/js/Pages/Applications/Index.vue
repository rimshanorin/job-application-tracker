<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    applications: Object,
     filters: Object,
});

const showDeleteModal = ref(false);
const selectedApplication = ref(null);
// additionally added
const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');

const filterApplications = () => {
    router.get(
        '/applications',
        {
            search: search.value,
            status: status.value,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
};

const resetFilters = () => {
    search.value = '';
    status.value = '';

    router.get(
        '/applications',
        {},
        {
            preserveState: true,
            replace: true,
        }
    );
};

const formatDate = (date) => {
    if (!date) return '—';

    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
};

const statusClasses = {
    applied: 'bg-blue-100 text-blue-700',
    reviewing: 'bg-yellow-100 text-yellow-700',
    interview: 'bg-purple-100 text-purple-700',
    offer: 'bg-green-100 text-green-700',
    rejected: 'bg-red-100 text-red-700',
};

const openDeleteModal = (application) => {
    selectedApplication.value = application;
    showDeleteModal.value = true;
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    selectedApplication.value = null;
};

const deleteApplication = () => {
    if (!selectedApplication.value) return;

    router.delete(
        `/applications/${selectedApplication.value.id}`,
        {
            onSuccess: () => {
                closeDeleteModal();
            },
        }
    );
};
</script>

<template>
    <AppLayout>
        <div class="mx-auto max-w-7xl">

            <!-- Page Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        My Applications
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Track and manage all your job applications.
                    </p>
                </div>

                <Link
                    href="/applications/create"
                    class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800"
                >
                    + Add Application
                </Link>
            </div>

            <!-- Applications Card -->
            <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
<!-- additionally added -->
 <!-- Card Header -->
<div class="border-b border-gray-200 px-6 py-5">
    <div
        class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"
    >
        <div>
            <h2 class="text-lg font-semibold text-gray-900">
                Applications
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                {{ applications.total }} total applications
            </p>
        </div>

        <!-- Search and Filter -->
        <div
            class="flex flex-col gap-3 sm:flex-row sm:items-center"
        >
            <!-- Search -->
            <div class="relative">
                <input
                    v-model="search"
                    @keyup.enter="filterApplications"
                    type="text"
                    placeholder="Search company or job title..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-gray-900 sm:w-64"
                />
            </div>

            <!-- Status Filter -->
            <select
                v-model="status"
                @change="filterApplications"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-gray-900"
            >
                <option value="">
                    All Statuses
                </option>

                <option value="applied">
                    Applied
                </option>

                <option value="reviewing">
                    Reviewing
                </option>

                <option value="interview">
                    Interview
                </option>

                <option value="offer">
                    Offer
                </option>

                <option value="rejected">
                    Rejected
                </option>
            </select>

            <!-- Search Button -->
            <button
                type="button"
                @click="filterApplications"
                class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800"
            >
                Search
            </button>

            <!-- Reset Button -->
            <button
                v-if="search || status"
                type="button"
                @click="resetFilters"
                class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
            >
                Reset
            </button>
        </div>
    </div>
</div>
                <!-- Table Header -->
                <div class="border-b border-gray-200 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                Applications
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ applications.total }} total applications
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div
                    v-if="applications.data.length === 0"
                    class="px-6 py-16 text-center"
                >
                    <div class="text-5xl">
                        💼
                    </div>

                    <h3 class="mt-4 text-lg font-semibold text-gray-900">
                        No applications yet
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm text-gray-500">
                        Start tracking your job search by adding your first job application.
                    </p>

                    <Link
                        href="/applications/create"
                        class="mt-6 inline-flex rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-800"
                    >
                        + Add Your First Application
                    </Link>
                </div>

                <!-- Table -->
                <div
                    v-else
                    class="overflow-x-auto"
                >
                    <table class="w-full text-left">
                        <thead class="border-b border-gray-200 bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Company
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Job Title
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Applied Date
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="application in applications.data"
                                :key="application.id"
                                class="transition hover:bg-gray-50"
                            >
                                <!-- Company -->
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ application.company_name }}
                                    </div>

                                    <div
                                        v-if="application.location"
                                        class="mt-1 text-sm text-gray-500"
                                    >
                                        {{ application.location }}
                                    </div>
                                </td>

                                <!-- Job Title -->
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ application.job_title }}
                                    </div>

                                    <div
                                        v-if="application.job_type"
                                        class="mt-1 text-sm capitalize text-gray-500"
                                    >
                                        {{ application.job_type.replace('-', ' ') }}
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-medium capitalize"
                                        :class="statusClasses[application.status]"
                                    >
                                        {{ application.status }}
                                    </span>
                                </td>

                                <!-- Applied Date -->
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ formatDate(application.applied_date) }}
                                </td>

                                <!-- Actions -->
                               <td class="px-6 py-4">
    <div class="flex justify-end gap-3">
        <Link
            :href="`/applications/${application.id}`"
            class="text-sm font-medium text-gray-600 hover:text-gray-900"
        >
            View
        </Link>

        <Link
            :href="`/applications/${application.id}/edit`"
            class="text-sm font-medium text-blue-600 hover:text-blue-800"
        >
            Edit
        </Link>

        <button
            type="button"
            @click="openDeleteModal(application)"
            class="text-sm font-medium text-red-600 hover:text-red-800"
        >
            Delete
        </button>
    </div>
</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- additionally added -->
                <!-- Pagination -->
<div
    v-if="applications.data.length > 0 && applications.last_page > 1"
    class="flex flex-col gap-4 border-t border-gray-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
>
    <!-- Results Information -->
    <p class="text-sm text-gray-500">
        Showing
        <span class="font-medium text-gray-700">
            {{ applications.from }}
        </span>
        to
        <span class="font-medium text-gray-700">
            {{ applications.to }}
        </span>
        of
        <span class="font-medium text-gray-700">
            {{ applications.total }}
        </span>
        applications
    </p>

    <!-- Pagination Links -->
    <div class="flex items-center gap-1">
        <template
            v-for="link in applications.links"
            :key="link.label"
        >
            <Link
                v-if="link.url"
                :href="link.url"
                v-html="link.label"
                class="flex h-9 min-w-9 items-center justify-center rounded-lg px-3 text-sm transition"
                :class="
                    link.active
                        ? 'bg-gray-900 text-white'
                        : 'text-gray-600 hover:bg-gray-100'
                "
            />

            <span
                v-else
                v-html="link.label"
                class="flex h-9 min-w-9 cursor-not-allowed items-center justify-center rounded-lg px-3 text-sm text-gray-400"
            />
        </template>
    </div>
</div>

            </div>
        </div>
        <!-- additionally added -->
        <!-- Delete Confirmation Modal -->
<div
    v-if="showDeleteModal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
>
    <div
        class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
    >
        <h2 class="text-lg font-semibold text-gray-900">
            Delete Job Application?
        </h2>

        <p class="mt-3 text-sm text-gray-600">
            Are you sure you want to delete the application for
            <strong>
                {{ selectedApplication?.company_name }}
            </strong>?

            This action cannot be undone.
        </p>

        <div class="mt-6 flex justify-end gap-3">
            <button
                type="button"
                @click="closeDeleteModal"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
            >
                Cancel
            </button>

            <button
                type="button"
                @click="deleteApplication"
                class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700"
            >
                Delete Application
            </button>
        </div>
    </div>
</div>
    </AppLayout>
</template>
