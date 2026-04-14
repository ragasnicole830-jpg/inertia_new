<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Transaction;
use App\Models\Budget;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentMonth = Carbon::now()->startOfMonth();
        
        // Get totals for current month
        $totalIncome = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('date', [$currentMonth, Carbon::now()])
            ->sum('amount');
            
        $totalExpense = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('date', [$currentMonth, Carbon::now()])
            ->sum('amount');
            
        $balance = $totalIncome - $totalExpense;
        
        // Get recent transactions
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();
            
        // Get active budgets
        $budgets = Budget::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();
            
        // Return Inertia response (ITO ANG IMPORTANTE)
        return Inertia::render('Dashboard', [
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'recentTransactions' => $recentTransactions,
            'budgets' => $budgets,
        ]);
    }
}