<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    budgets: Array,
    categories: Array,
    summary: Object,
});

const form = useForm({
    category_id: '',
    amount: '',
    start_date: new Date().toISOString().slice(0, 10),
    end_date: new Date().toISOString().slice(0, 10),
    notes: '',
});

const editId = ref(null);
const editForm = useForm({
    amount: '',
});

function startEdit(budget) {
    editId.value = budget.id;
    editForm.reset({
        amount: budget.amount,
    });
}

function cancelEdit() {
    editId.value = null;
    editForm.reset();
}

function saveEdit(id) {
    editForm.patch(route('budgets.update', id), {
        preserveScroll: true,
        onSuccess: () => {
            editId.value = null;
        },
    });
}

function resetCreateBudgetForm() {
    form.category_id = props.categories?.length ? props.categories[0].id : '';
    form.amount = '';
    form.start_date = new Date().toISOString().slice(0, 10);
    form.end_date = new Date().toISOString().slice(0, 10);
    form.notes = '';
}

function submitBudget() {
    form.post(route('budgets.store'), {
        preserveScroll: true,
        onSuccess: () => {
            resetCreateBudgetForm();
        },
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Budget Planning</h2>
                <p class="text-sm text-gray-500">Create monthly budgets and manage spending per category.</p>
            </div>
        </template>

        <Head title="Budget" />

        <div class="p-6 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold">Budget Planning</h1>
                        <p class="text-sm text-gray-600">Create monthly budgets and keep track of spending per category.</p>
                    </div>
                    <Link
                        :href="route('dashboard')"
                        class="rounded-md border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                    >
                        Back to Dashboard
                    </Link>
                </div>

                <form
                    @submit.prevent="submitBudget"
                    class="grid gap-4 lg:grid-cols-2"
                >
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
                                v-for="category in props.categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.category_id" />
                    </div>

                    <div>
                        <InputLabel for="amount" value="Budget Amount" />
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
                        <InputLabel for="start_date" value="Start Date" />
                        <TextInput
                            id="start_date"
                            type="date"
                            v-model="form.start_date"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.start_date" />
                    </div>

                    <div>
                        <InputLabel for="end_date" value="End Date" />
                        <TextInput
                            id="end_date"
                            type="date"
                            v-model="form.end_date"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.end_date" />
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
                        <PrimaryButton type="submit">Create Budget</PrimaryButton>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Category</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Spent</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Remaining</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <template v-for="budget in props.budgets" :key="budget.id">
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ budget.category_name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">₱{{ budget.amount }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">₱{{ budget.spent }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">₱{{ budget.remaining }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700 space-x-2">
                                        <button
                                            type="button"
                                            class="rounded-md bg-blue-600 px-3 py-1 text-white hover:bg-blue-700"
                                            @click="startEdit(budget)"
                                        >
                                            Edit
                                        </button>
                                        <Link
                                            :href="route('budgets.destroy', budget.id)"
                                            method="delete"
                                            as="button"
                                            class="rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                        >
                                            Delete
                                        </Link>
                                    </td>
                                </tr>
                                <tr v-if="editId === budget.id" class="bg-gray-50">
                                    <td colspan="5" class="px-4 py-4">
                                        <form
                                            @submit.prevent="saveEdit(budget.id)"
                                            class="grid gap-4 lg:grid-cols-3"
                                        >
                                            <div>
                                                <InputLabel for="edit-amount" value="New Amount" />
                                                <TextInput
                                                    id="edit-amount"
                                                    type="number"
                                                    step="0.01"
                                                    v-model="editForm.amount"
                                                    class="mt-1 block w-full"
                                                    required
                                                />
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
