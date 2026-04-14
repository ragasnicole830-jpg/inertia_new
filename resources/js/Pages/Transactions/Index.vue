<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    transactions: Array,
    categories: Array,
    accounts: Array,
    filters: Object,
});

const form = useForm({
    description: '',
    amount: '',
    type: 'expense',
    category_id: '',
    account_id: props.accounts?.length ? props.accounts[0].id : '',
    date: new Date().toISOString().slice(0, 10),
    notes: '',
});

const editId = ref(null);
const editForm = useForm({
    description: '',
    amount: '',
    category_id: '',
    date: '',
    notes: '',
});

function startEdit(transaction) {
    editId.value = transaction.id;
    editForm.reset();
    editForm.description = transaction.description;
    editForm.amount = transaction.amount;
    editForm.category_id = transaction.category_id;
    editForm.date = transaction.date;
    editForm.notes = transaction.notes || '';
}

function cancelEdit() {
    editId.value = null;
    editForm.reset();
}

function saveEdit(id) {
    editForm.patch(route('transactions.update', id), {
        preserveScroll: true,
        onSuccess: () => {
            editId.value = null;
        },
    });
}

function resetCreateTransactionForm() {
    form.description = '';
    form.amount = '';
    form.type = 'expense';
    form.category_id = (props.categories || []).find((category) => category.type === 'expense')?.id || '';
    form.account_id = props.accounts?.length ? props.accounts[0].id : '';
    form.date = new Date().toISOString().slice(0, 10);
    form.notes = '';
}

function submitTransaction() {
    form.post(route('transactions.store'), {
        preserveScroll: true,
        onSuccess: () => {
            resetCreateTransactionForm();
        },
    });
}

const availableCategories = computed(() =>
    (props.categories || []).filter((category) => category.type === form.type),
);

watch(
    () => form.type,
    () => {
        const hasSelectedCategory = availableCategories.value.some(
            (category) => category.id === form.category_id,
        );

        if (!hasSelectedCategory) {
            form.category_id = availableCategories.value[0]?.id || '';
        }
    },
    { immediate: true },
);
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Track Expenses</h2>
                <p class="text-sm text-gray-500">Create, edit, or delete your expense records.</p>
            </div>
        </template>

        <Head title="Track Expenses" />

        <div class="p-6 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold">Track Expenses</h1>
                        <p class="text-sm text-gray-600">Create transactions and manage your spending.</p>
                    </div>
                    <Link
                        :href="route('dashboard')"
                        class="rounded-md border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                    >
                        Back to Dashboard
                    </Link>
                </div>

                <form
                    @submit.prevent="submitTransaction"
                    class="grid gap-4 lg:grid-cols-2"
                >
                    <div>
                        <InputLabel for="description" value="Description" />
                        <TextInput
                            id="description"
                            v-model="form.description"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>

                    <div>
                        <InputLabel for="amount" value="Amount" />
                        <TextInput
                            id="amount"
                            type="number"
                            step="0.01"
                            v-model="form.amount"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.amount" />
                    </div>

                    <div>
                        <InputLabel for="type" value="Type" />
                        <select
                            id="type"
                            v-model="form.type"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            <option value="expense">Expense</option>
                            <option value="income">Income</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.type" />
                    </div>

                    <div>
                        <InputLabel for="category_id" value="Category" />
                        <select
                            id="category_id"
                            v-model.number="form.category_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            <option value="" disabled>Select category</option>
                            <option
                                v-for="category in availableCategories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.category_id" />
                    </div>

                    <div>
                        <InputLabel for="account_id" value="Account" />
                        <select
                            id="account_id"
                            v-model.number="form.account_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            <option value="" disabled>Select account</option>
                            <option
                                v-for="account in accounts"
                                :key="account.id"
                                :value="account.id"
                            >
                                {{ account.name }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.account_id" />
                    </div>

                    <div>
                        <InputLabel for="date" value="Date" />
                        <TextInput
                            id="date"
                            type="date"
                            v-model="form.date"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.date" />
                    </div>

                    <div class="lg:col-span-2">
                        <InputLabel for="notes" value="Notes" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            rows="3"
                            placeholder="Optional notes"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.notes" />
                    </div>

                    <div class="lg:col-span-2 text-right">
                        <PrimaryButton type="submit">Create Transaction</PrimaryButton>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-semibold">Transactions</h2>
                        <p class="text-sm text-gray-600">You can edit or delete any transaction from this list.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Description</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Category</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Account</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <template v-for="transaction in transactions" :key="transaction.id">
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.date }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.description }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.category?.name || 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ transaction.account?.name || 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-gray-900">₱{{ transaction.amount }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700 space-x-2">
                                        <button
                                            type="button"
                                            class="rounded-md bg-blue-600 px-3 py-1 text-white hover:bg-blue-700"
                                            @click="startEdit(transaction)"
                                        >
                                            Edit
                                        </button>
                                        <Link
                                            :href="route('transactions.destroy', transaction.id)"
                                            method="delete"
                                            as="button"
                                            class="rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                        >
                                            Delete
                                        </Link>
                                    </td>
                                </tr>

                                <tr v-if="editId === transaction.id" class="bg-gray-50">
                                    <td colspan="6" class="px-4 py-4">
                                        <form
                                            @submit.prevent="saveEdit(transaction.id)"
                                            class="grid gap-4 lg:grid-cols-3"
                                        >
                                            <div>
                                                <InputLabel for="edit-description" value="Description" />
                                                <TextInput
                                                    id="edit-description"
                                                    v-model="editForm.description"
                                                    class="mt-1 block w-full"
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <InputLabel for="edit-amount" value="Amount" />
                                                <TextInput
                                                    id="edit-amount"
                                                    type="number"
                                                    step="0.01"
                                                    v-model="editForm.amount"
                                                    class="mt-1 block w-full"
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <InputLabel for="edit-category" value="Category" />
                                                <select
                                                    id="edit-category"
                                                    v-model.number="editForm.category_id"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                                >
                                                    <option value="" disabled>Select category</option>
                                                    <option
                                                        v-for="category in categories"
                                                        :key="category.id"
                                                        :value="category.id"
                                                    >
                                                        {{ category.name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div>
                                                <InputLabel for="edit-date" value="Date" />
                                                <TextInput
                                                    id="edit-date"
                                                    type="date"
                                                    v-model="editForm.date"
                                                    class="mt-1 block w-full"
                                                    required
                                                />
                                            </div>
                                            <div class="lg:col-span-2">
                                                <InputLabel for="edit-notes" value="Notes" />
                                                <textarea
                                                    id="edit-notes"
                                                    v-model="editForm.notes"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                                    rows="2"
                                                ></textarea>
                                            </div>
                                            <div class="flex items-end gap-2">
                                                <PrimaryButton type="submit">Save</PrimaryButton>
                                                <button
                                                    type="button"
                                                    class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm text-gray-700 hover:bg-gray-50"
                                                    @click="cancelEdit"
                                                >
                                                    Cancel
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            </template>
                            
                            <tr v-if="!transactions || transactions.length === 0">
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    No transactions yet. Create your first transaction above!
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
