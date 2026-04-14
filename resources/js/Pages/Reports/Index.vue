<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    summary: Object,
    filters: Object,
    transactions: Array,
});

const form = useForm({
    start_date: props.filters.start_date || new Date().toISOString().slice(0, 10),
    end_date: props.filters.end_date || new Date().toISOString().slice(0, 10),
});
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Reports</h2>
                <p class="text-sm text-gray-500">Generate a financial report for any date range.</p>
            </div>
        </template>

        <div class="p-6">
            <Head title="Reports" />

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold">Reports</h1>
                        <p class="text-sm text-gray-600">
                            Generate a financial report for any date range.
                        </p>
                    </div>
                </div>

                <form
                    @submit.prevent="form.get(route('reports.generate'))"
                    class="grid gap-4 lg:grid-cols-3"
                >
                    <div>
                        <InputLabel for="start_date" value="Start Date" />
                        <input
                            id="start_date"
                            type="date"
                            v-model="form.start_date"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.start_date" />
                    </div>

                    <div>
                        <InputLabel for="end_date" value="End Date" />
                        <input
                            id="end_date"
                            type="date"
                            v-model="form.end_date"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.end_date" />
                    </div>

                    <div class="flex items-end">
                        <PrimaryButton type="submit">Generate Report</PrimaryButton>
                    </div>
                </form>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-lg bg-green-50 p-6">
                    <p class="text-sm text-gray-500">Income</p>
                    <p class="mt-2 text-2xl font-semibold text-green-700">₱{{ props.summary.total_income }}</p>
                </div>
                <div class="rounded-lg bg-red-50 p-6">
                    <p class="text-sm text-gray-500">Expense</p>
                    <p class="mt-2 text-2xl font-semibold text-red-700">₱{{ props.summary.total_expense }}</p>
                </div>
                <div class="rounded-lg bg-blue-50 p-6">
                    <p class="text-sm text-gray-500">Net Savings</p>
                    <p class="mt-2 text-2xl font-semibold text-blue-700">₱{{ props.summary.net_savings }}</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="mb-4">
                    <h2 class="text-xl font-semibold">Transactions</h2>
                    <p class="text-sm text-gray-500">Showing transactions from {{ props.summary.start_date }} to {{ props.summary.end_date }}.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Description</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Type</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="props.transactions.length === 0">
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                    No transactions found for this date range.
                                </td>
                            </tr>
                            <tr v-for="transaction in props.transactions" :key="transaction.id">
                                <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.date }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.description }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.type }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-gray-900">₱{{ transaction.amount }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
        </AuthenticatedLayout>
</template>
