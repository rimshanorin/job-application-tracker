<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    company_name: '',
    job_title: '',
    location: '',
    job_type: '',
    status: 'applied',
    salary: '',
    job_url: '',
    applied_date: '',
    notes: '',
});

const submit = () => {
    form.post('/applications');
};
</script>

<template>
    <AppLayout>
        <div class="mx-auto max-w-4xl">
            <!-- Page Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Add Job Application
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Add a new job application to keep track of your job search.
                    </p>
                </div>

                <Link
                    href="/applications"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                >
                    Back
                </Link>
            </div>

            <!-- Form Card -->
            <form
                @submit.prevent="submit"
                class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
            >
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <!-- Company Name -->
                    <div>
                        <label
                            for="company_name"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Company Name *
                        </label>

                        <input
                            id="company_name"
                            v-model="form.company_name"
                            type="text"
                            placeholder="e.g. Google"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition focus:border-gray-900"
                        />

                        <p
                            v-if="form.errors.company_name"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.company_name }}
                        </p>
                    </div>

                    <!-- Job Title -->
                    <div>
                        <label
                            for="job_title"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Job Title *
                        </label>

                        <input
                            id="job_title"
                            v-model="form.job_title"
                            type="text"
                            placeholder="e.g. Frontend Developer"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition focus:border-gray-900"
                        />

                        <p
                            v-if="form.errors.job_title"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.job_title }}
                        </p>
                    </div>

                    <!-- Location -->
                    <div>
                        <label
                            for="location"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Location
                        </label>

                        <input
                            id="location"
                            v-model="form.location"
                            type="text"
                            placeholder="e.g. Karachi, Pakistan"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition focus:border-gray-900"
                        />

                        <p
                            v-if="form.errors.location"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.location }}
                        </p>
                    </div>

                    <!-- Job Type -->
                    <div>
                        <label
                            for="job_type"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Job Type
                        </label>

                        <select
                            id="job_type"
                            v-model="form.job_type"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 outline-none transition focus:border-gray-900"
                        >
                            <option value="">Select job type</option>
                            <option value="full-time">Full Time</option>
                            <option value="part-time">Part Time</option>
                            <option value="contract">Contract</option>
                            <option value="internship">Internship</option>
                            <option value="freelance">Freelance</option>
                        </select>

                        <p
                            v-if="form.errors.job_type"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.job_type }}
                        </p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label
                            for="status"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Application Status *
                        </label>

                        <select
                            id="status"
                            v-model="form.status"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 outline-none transition focus:border-gray-900"
                        >
                            <option value="applied">Applied</option>
                            <option value="reviewing">Reviewing</option>
                            <option value="interview">Interview</option>
                            <option value="offer">Offer</option>
                            <option value="rejected">Rejected</option>
                        </select>

                        <p
                            v-if="form.errors.status"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.status }}
                        </p>
                    </div>

                    <!-- Salary -->
                    <div>
                        <label
                            for="salary"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Salary
                        </label>

                        <input
                            id="salary"
                            v-model="form.salary"
                            type="text"
                            placeholder="e.g. 100,000 PKR"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition focus:border-gray-900"
                        />

                        <p
                            v-if="form.errors.salary"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.salary }}
                        </p>
                    </div>

                    <!-- Job URL -->
                    <div class="md:col-span-2">
                        <label
                            for="job_url"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Job URL
                        </label>

                        <input
                            id="job_url"
                            v-model="form.job_url"
                            type="url"
                            placeholder="https://example.com/job"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition focus:border-gray-900"
                        />

                        <p
                            v-if="form.errors.job_url"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.job_url }}
                        </p>
                    </div>

                    <!-- Applied Date -->
                    <div>
                        <label
                            for="applied_date"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Applied Date
                        </label>

                        <input
                            id="applied_date"
                            v-model="form.applied_date"
                            type="date"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition focus:border-gray-900"
                        />

                        <p
                            v-if="form.errors.applied_date"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.applied_date }}
                        </p>
                    </div>

                </div>

                <!-- Notes -->
                <div class="mt-6">
                    <label
                        for="notes"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Notes
                    </label>

                    <textarea
                        id="notes"
                        v-model="form.notes"
                        rows="5"
                        placeholder="Add any notes about this application..."
                        class="w-full resize-none rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-gray-900"
                    ></textarea>

                    <p
                        v-if="form.errors.notes"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.notes }}
                    </p>
                </div>

                <!-- Buttons -->
                <div
                    class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6"
                >
                    <Link
                        href="/applications"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Cancel
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{
                            form.processing
                                ? 'Saving...'
                                : 'Save Application'
                        }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
