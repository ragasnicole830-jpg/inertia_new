<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Budget;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Default expense categories
        $expenseCategories = [
            ['Food & Dining', '🍔', '#EF4444'],
            ['Transportation', '🚗', '#F59E0B'],
            ['Shopping', '🛍️', '#10B981'],
            ['Entertainment', '🎬', '#3B82F6'],
            ['Bills & Utilities', '💡', '#6366F1'],
            ['Healthcare', '🏥', '#EC4899'],
            ['Education', '📚', '#8B5CF6'],
            ['Rent/Mortgage', '🏠', '#14B8A6'],
            ['Insurance', '🛡️', '#F97316'],
            ['Other', '📌', '#6B7280'],
        ];

        foreach ($expenseCategories as $category) {
            Category::create([
                'user_id' => $user->id,
                'name' => $category[0],
                'icon' => $category[1],
                'color' => $category[2],
                'type' => 'expense',
            ]);
        }

        // Default income categories
        $incomeCategories = [
            ['Salary', '💰', '#10B981'],
            ['Freelance', '💻', '#3B82F6'],
            ['Investment', '📈', '#8B5CF6'],
            ['Gift', '🎁', '#EC4899'],
            ['Other Income', '✨', '#F59E0B'],
        ];

        foreach ($incomeCategories as $category) {
            Category::create([
                'user_id' => $user->id,
                'name' => $category[0],
                'icon' => $category[1],
                'color' => $category[2],
                'type' => 'income',
            ]);
        }

        // Default accounts
        $cashAccount = Account::create([
            'user_id' => $user->id,
            'name' => 'Cash',
            'type' => 'cash',
            'initial_balance' => 1000,
            'current_balance' => 1000,
            'currency' => 'USD',
        ]);

        $bankAccount = Account::create([
            'user_id' => $user->id,
            'name' => 'Bank',
            'type' => 'bank',
            'initial_balance' => 5000,
            'current_balance' => 5000,
            'currency' => 'USD',
        ]);

        $categoryMap = Category::where('user_id', $user->id)
            ->pluck('id', 'name')
            ->toArray();

        $accountMap = [
            'Cash' => $cashAccount->id,
            'Bank' => $bankAccount->id,
        ];

        $transactions = [
            [
                'description' => 'Grocery shopping',
                'amount' => 230.00,
                'type' => 'expense',
                'category' => 'Food & Dining',
                'account' => 'Cash',
                'date' => Carbon::now()->subDays(2)->toDateString(),
                'notes' => 'Weekly groceries',
            ],
            [
                'description' => 'Monthly salary',
                'amount' => 3200.00,
                'type' => 'income',
                'category' => 'Salary',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(5)->toDateString(),
                'notes' => 'Main income',
            ],
            [
                'description' => 'Gas refill',
                'amount' => 65.00,
                'type' => 'expense',
                'category' => 'Transportation',
                'account' => 'Cash',
                'date' => Carbon::now()->subDays(1)->toDateString(),
                'notes' => 'Fuel expense',
            ],
            [
                'description' => 'New shoes',
                'amount' => 120.00,
                'type' => 'expense',
                'category' => 'Shopping',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(6)->toDateString(),
                'notes' => 'Work shoes',
            ],
            [
                'description' => 'Restaurant dinner',
                'amount' => 85.50,
                'type' => 'expense',
                'category' => 'Food & Dining',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(3)->toDateString(),
                'notes' => 'Dinner with friends',
            ],
            [
                'description' => 'Movie tickets',
                'amount' => 28.00,
                'type' => 'expense',
                'category' => 'Entertainment',
                'account' => 'Cash',
                'date' => Carbon::now()->subDays(4)->toDateString(),
                'notes' => 'Cinema visit',
            ],
            [
                'description' => 'Electricity bill',
                'amount' => 120.00,
                'type' => 'expense',
                'category' => 'Bills & Utilities',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(7)->toDateString(),
                'notes' => 'Monthly utilities',
            ],
            [
                'description' => 'Medical checkup',
                'amount' => 150.00,
                'type' => 'expense',
                'category' => 'Healthcare',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(8)->toDateString(),
                'notes' => 'Doctor visit',
            ],
            [
                'description' => 'Online courses',
                'amount' => 99.00,
                'type' => 'expense',
                'category' => 'Education',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(10)->toDateString(),
                'notes' => 'Programming course',
            ],
            [
                'description' => 'Insurance payment',
                'amount' => 200.00,
                'type' => 'expense',
                'category' => 'Insurance',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(12)->toDateString(),
                'notes' => 'Monthly insurance premium',
            ],
            [
                'description' => 'Home supplies',
                'amount' => 95.00,
                'type' => 'expense',
                'category' => 'Shopping',
                'account' => 'Cash',
                'date' => Carbon::now()->subDays(5)->toDateString(),
                'notes' => 'Kitchen items',
            ],
            [
                'description' => 'Freelance project payment',
                'amount' => 500.00,
                'type' => 'income',
                'category' => 'Freelance',
                'account' => 'Bank',
                'date' => Carbon::now()->subDays(9)->toDateString(),
                'notes' => 'Web design project',
            ],
            [
                'description' => 'Taxi ride',
                'amount' => 25.00,
                'type' => 'expense',
                'category' => 'Transportation',
                'account' => 'Cash',
                'date' => Carbon::now()->toDateString(),
                'notes' => 'Commute to office',
            ],
            [
                'description' => 'Coffee and snacks',
                'amount' => 15.50,
                'type' => 'expense',
                'category' => 'Food & Dining',
                'account' => 'Cash',
                'date' => Carbon::now()->subDays(1)->toDateString(),
                'notes' => 'Office break',
            ],
        ];

        foreach ($transactions as $transaction) {
            $record = Transaction::create([
                'user_id' => $user->id,
                'description' => $transaction['description'],
                'amount' => $transaction['amount'],
                'type' => $transaction['type'],
                'category_id' => $transaction['type'] === 'transfer' ? null : $categoryMap[$transaction['category']],
                'account_id' => $accountMap[$transaction['account']],
                'transfer_to_account_id' => null,
                'date' => $transaction['date'],
                'notes' => $transaction['notes'],
            ]);

            if ($transaction['type'] === 'income') {
                Account::where('id', $record->account_id)
                    ->increment('current_balance', $record->amount);
            } elseif ($transaction['type'] === 'expense') {
                Account::where('id', $record->account_id)
                    ->decrement('current_balance', $record->amount);
            }
        }

        $currentMonth = Carbon::now();
        $budgets = [
            ['Food & Dining', 600],
            ['Transportation', 300],
            ['Shopping', 450],
            ['Entertainment', 200],
            ['Bills & Utilities', 300],
            ['Healthcare', 250],
            ['Education', 150],
            ['Insurance', 250],
        ];

        foreach ($budgets as $budget) {
            $categoryName = $budget[0];
            if (! isset($categoryMap[$categoryName])) {
                continue;
            }

            Budget::create([
                'user_id' => $user->id,
                'category_id' => $categoryMap[$categoryName],
                'amount' => $budget[1],
                'start_date' => $currentMonth->startOfMonth()->toDateString(),
                'end_date' => $currentMonth->endOfMonth()->toDateString(),
                'is_active' => true,
                'notes' => 'Monthly budget for ' . $categoryName,
            ]);
        }
    }
}