<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    stats: Object,
    analytics: Object,
    recentApplications: Array,
});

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
</script>

<template>
    <AppLayout>
        <div class="mx-auto max-w-7xl">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Dashboard
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Here is an overview of your job search.
                    </p>
                </div>

                <Link
                    href="/applications/create"
                    class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800"
                >
                    + Add Application
                </Link>
            </div>

            <!-- Statistics Cards -->
            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                <!-- Total -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Applications
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ stats.total }}
                    </p>
                </div>

                <!-- Applied -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Applied
                    </p>

                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ stats.applied }}
                    </p>
                </div>

                <!-- Reviewing -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Reviewing
                    </p>

                    <p class="mt-3 text-3xl font-bold text-yellow-600">
                        {{ stats.reviewing }}
                    </p>
                </div>

                <!-- Interview -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Interviews
                    </p>

                    <p class="mt-3 text-3xl font-bold text-purple-600">
                        {{ stats.interview }}
                    </p>
                </div>

                <!-- Offer -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Offers
                    </p>

                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ stats.offer }}
                    </p>
                </div>

                <!-- Rejected -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Rejected
                    </p>

                    <p class="mt-3 text-3xl font-bold text-red-600">
                        {{ stats.rejected }}
                    </p>
                </div>

            </div>

            <!-- Analytics Section -->
<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

    <!-- Application Progress -->
    <div
        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2"
    >
        <div>
            <h2 class="text-lg font-semibold text-gray-900">
                Application Progress
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Distribution of your job applications by status.
            </p>
        </div>

        <div class="mt-6 space-y-5">

            <!-- Applied -->
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">
                        Applied
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ analytics.appliedPercentage }}%
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div
                        class="h-full rounded-full bg-blue-500 transition-all duration-500"
                        :style="{ width: `${analytics.appliedPercentage}%` }"
                    ></div>
                </div>
            </div>

            <!-- Reviewing -->
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">
                        Reviewing
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ analytics.reviewingPercentage }}%
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div
                        class="h-full rounded-full bg-yellow-500 transition-all duration-500"
                        :style="{ width: `${analytics.reviewingPercentage}%` }"
                    ></div>
                </div>
            </div>

            <!-- Interview -->
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">
                        Interview
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ analytics.interviewPercentage }}%
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div
                        class="h-full rounded-full bg-purple-500 transition-all duration-500"
                        :style="{ width: `${analytics.interviewPercentage}%` }"
                    ></div>
                </div>
            </div>

            <!-- Offer -->
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">
                        Offer
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ analytics.offerPercentage }}%
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div
                        class="h-full rounded-full bg-green-500 transition-all duration-500"
                        :style="{ width: `${analytics.offerPercentage}%` }"
                    ></div>
                </div>
            </div>

            <!-- Rejected -->
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">
                        Rejected
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ analytics.rejectedPercentage }}%
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div
                        class="h-full rounded-full bg-red-500 transition-all duration-500"
                        :style="{ width: `${analytics.rejectedPercentage}%` }"
                    ></div>
                </div>
            </div>

        </div>
    </div>

    <!-- Quick Analytics -->
    <div class="space-y-6">

        <!-- Success Rate -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Success Rate
            </p>

            <p class="mt-3 text-3xl font-bold text-green-600">
                {{ analytics.successRate }}%
            </p>

            <p class="mt-2 text-sm text-gray-500">
                Applications that resulted in an offer.
            </p>
        </div>

        <!-- Interview Rate -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Interview Rate
            </p>

            <p class="mt-3 text-3xl font-bold text-purple-600">
                {{ analytics.interviewRate }}%
            </p>

            <p class="mt-2 text-sm text-gray-500">
                Applications currently in the interview stage.
            </p>
        </div>

    </div>
</div>

            <!-- Recent Applications -->
            <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Recent Applications
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Your latest job applications.
                        </p>
                    </div>

                    <Link
                        href="/applications"
                        class="text-sm font-medium text-gray-700 hover:text-gray-900"
                    >
                        View All →
                    </Link>
                </div>

                <!-- Empty State -->
                <div
                    v-if="recentApplications.length === 0"
                    class="px-6 py-12 text-center"
                >
                    <div class="text-4xl">
                        💼
                    </div>

                    <h3 class="mt-3 font-semibold text-gray-900">
                        No applications yet
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Add your first job application to start tracking your progress.
                    </p>

                    <Link
                        href="/applications/create"
                        class="mt-5 inline-flex rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-800"
                    >
                        + Add Application
                    </Link>
                </div>

                <!-- Recent Applications Table -->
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
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="application in recentApplications"
                                :key="application.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ application.company_name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ application.job_title }}
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-medium capitalize"
                                        :class="statusClasses[application.status]"
                                    >
                                        {{ application.status }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ formatDate(application.applied_date) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AppLayout>
</template>
