<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BudgetController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $currentMonth = Carbon::now();
        
        $budgets = Budget::where('user_id', $user->id)
            ->with('category')
            ->whereYear('start_date', $currentMonth->year)
            ->whereMonth('start_date', $currentMonth->month)
            ->get()
            ->map(function ($budget) {
                return [
                    'id' => $budget->id,
                    'category_name' => $budget->category->name,
                    'category_icon' => $budget->category->icon,
                    'category_color' => $budget->category->color,
                    'amount' => $budget->amount,
                    'spent' => $budget->spent,
                    'remaining' => $budget->remaining,
                    'percentage' => $budget->percentageUsed,
                    'is_over_budget' => $budget->spent > $budget->amount,
                    'start_date' => $budget->start_date,
                    'end_date' => $budget->end_date
                ];
            });

        $categories = Category::where('user_id', $user->id)
            ->where('type', 'expense')
            ->get();

        $totalBudget = $budgets->sum('amount');
        $totalSpent = $budgets->sum('spent');
        $overallPercentage = $totalBudget > 0 ? ($totalSpent / $totalBudget) * 100 : 0;

        return Inertia::render('Budgets/Index', [
            'budgets' => $budgets,
            'categories' => $categories,
            'summary' => [
                'total_budget' => $totalBudget,
                'total_spent' => $totalSpent,
                'total_remaining' => $totalBudget - $totalSpent,
                'overall_percentage' => $overallPercentage,
                'month' => $currentMonth->format('F Y')
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ]);

        // Check if budget already exists for this category and period
        $existing = Budget::where('user_id', auth()->id())
            ->where('category_id', $request->category_id)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })
            ->exists();

        if ($existing) {
            return redirect()->back()->with('error', 'Budget already exists for this category and period!');
        }

        Budget::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Budget created successfully!');
    }

    public function update(Request $request, Budget $budget)
    {
        $this->authorize('update', $budget);

        $request->validate([
            'amount' => 'required|numeric|min:0'
        ]);

        $budget->update(['amount' => $request->amount]);

        return redirect()->back()->with('success', 'Budget updated successfully!');
    }

    public function destroy(Budget $budget)
    {
        $this->authorize('delete', $budget);
        $budget->delete();

        return redirect()->back()->with('success', 'Budget deleted successfully!');
    }
}