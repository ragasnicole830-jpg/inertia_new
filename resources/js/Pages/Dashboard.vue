<script setup>
import { Link, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
  totalIncome: Number,
  totalExpense: Number,
  balance: Number,
  recentTransactions: Array,
  budgets: Array,
});
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-xl font-semibold text-gray-900">Dashboard</h2>
                <p class="text-sm text-gray-500">Quick access to expense tracking, budgets, and reports.</p>
            </div>
        </template>

        <Head title="Dashboard" />

        <div class="p-6">
            <div class="grid gap-4 md:grid-cols-3 mb-8">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Track Expenses</p>
                            <p class="mt-3 text-xl font-semibold text-gray-900">{{ recentTransactions.length }}</p>
                        </div>
                        <div class="rounded-full bg-indigo-50 p-3 text-indigo-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-5a2 2 0 00-2-2H5l7-7 7 7h-2a2 2 0 00-2 2v5m-4 4h.01" />
                            </svg>
                        </div>
                    </div>
                    <Link
                        :href="route('transactions.index')"
                        class="mt-5 inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Open Expenses
                    </Link>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Budgets</p>
                            <p class="mt-3 text-xl font-semibold text-gray-900">{{ budgets.length }}</p>
                        </div>
                        <div class="rounded-full bg-green-50 p-3 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.333 0-2 .667-2 2s.667 2 2 2 2-.667 2-2-.667-2-2-2zm0 8c-2.667 0-8 1.333-8 4v1h16v-1c0-2.667-5.333-4-8-4z" />
                            </svg>
                        </div>
                    </div>
                    <Link
                        :href="route('budgets.index')"
                        class="mt-5 inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700"
                    >
                        Open Budgets
                    </Link>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Reports</p>
                            <p class="mt-3 text-xl font-semibold text-gray-900">View records</p>
                        </div>
                        <div class="rounded-full bg-blue-50 p-3 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h6m0 0v6m0-6L5 17" />
                            </svg>
                        </div>
                    </div>
                    <Link
                        :href="route('reports.index')"
                        class="mt-5 inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        Open Reports
                    </Link>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Recent Transactions</h2>
                        <p class="text-sm text-gray-500">Edit or delete recent expense entries quickly.</p>
                    </div>
                    <Link
                        :href="route('transactions.index')"
                        class="rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
                    >
                        View all
                    </Link>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-gray-500">Date</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-gray-500">Description</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-gray-500">Category</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-gray-500">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="recentTransactions.length === 0">
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                    No recent transactions yet.
                                </td>
                            </tr>
                            <tr v-for="transaction in recentTransactions" :key="transaction.id">
                                <td class="px-4 py-4 text-gray-700">{{ transaction.date }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ transaction.description }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ transaction.category?.name || 'N/A' }}</td>
                                <td class="px-4 py-4 font-semibold text-gray-900">₱{{ transaction.amount }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
