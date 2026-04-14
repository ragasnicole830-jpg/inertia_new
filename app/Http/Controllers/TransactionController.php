<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class TransactionController extends Controller
{
    public function index()
    {
        $user = auth()->id();

        $this->ensureUserDefaults($user);
        
        $transactions = Transaction::with(['category', 'account'])
            ->where('user_id', $user)
            ->orderBy('date', 'desc')
            ->get();
        
        $categories = Category::where('user_id', $user)->get();
        
        $accounts = Account::where('user_id', $user)->get();
        
        return Inertia::render('Transactions/Index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'accounts' => $accounts,
            'filters' => (object)[],
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureUserDefaults(auth()->id());

        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:income,expense',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
            'account_id' => [
                'required',
                Rule::exists('accounts', 'id')->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        $validated['user_id'] = auth()->id();
        
        Transaction::create($validated);
        
        return redirect()->route('transactions.index');
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        $transaction->update($validated);
        
        return redirect()->route('transactions.index');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }
        
        $transaction->delete();
        
        return redirect()->route('transactions.index');
    }

    private function ensureUserDefaults(int $userId): void
    {
        if (! Category::where('user_id', $userId)->exists()) {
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
                    'user_id' => $userId,
                    'name' => $category[0],
                    'icon' => $category[1],
                    'color' => $category[2],
                    'type' => 'expense',
                    'is_default' => false,
                ]);
            }

            $incomeCategories = [
                ['Salary', '💰', '#10B981'],
                ['Freelance', '💻', '#3B82F6'],
                ['Investment', '📈', '#8B5CF6'],
                ['Gift', '🎁', '#EC4899'],
                ['Other Income', '✨', '#F59E0B'],
            ];

            foreach ($incomeCategories as $category) {
                Category::create([
                    'user_id' => $userId,
                    'name' => $category[0],
                    'icon' => $category[1],
                    'color' => $category[2],
                    'type' => 'income',
                    'is_default' => false,
                ]);
            }
        }

        if (! Account::where('user_id', $userId)->exists()) {
            Account::create([
                'user_id' => $userId,
                'name' => 'Cash',
                'type' => 'cash',
                'initial_balance' => 0,
                'current_balance' => 0,
                'currency' => 'USD',
            ]);
        }
    }
}
