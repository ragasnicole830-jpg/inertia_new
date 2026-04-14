<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $filters = [
            'start_date' => $request->start_date ?? Carbon::now()->startOfMonth()->toDateString(),
            'end_date' => $request->end_date ?? Carbon::now()->toDateString(),
        ];

        $transactions = Transaction::where('user_id', Auth::id())
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']])
            ->orderBy('date', 'desc')
            ->get();

        return Inertia::render('Reports/Index', [
            'summary' => $this->buildSummary($transactions, $filters),
            'filters' => $filters,
            'transactions' => $transactions,
        ]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $filters = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];

        return redirect()->route('reports.index', $filters);
    }

    public function export(Request $request): StreamedResponse
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $filters = [
            'start_date' => $request->start_date ?? Carbon::now()->startOfMonth()->toDateString(),
            'end_date' => $request->end_date ?? Carbon::now()->toDateString(),
        ];

        $transactions = Transaction::where('user_id', Auth::id())
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']])
            ->orderBy('date', 'desc')
            ->get(['date', 'description', 'type', 'amount']);

        $filename = sprintf('report_%s_to_%s.csv', $filters['start_date'], $filters['end_date']);

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Description', 'Type', 'Amount']);

            foreach ($transactions as $transaction) {
                fputcsv($handle, [
                    $transaction->date,
                    $transaction->description,
                    $transaction->type,
                    $transaction->amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function buildSummary($transactions, array $filters): array
    {
        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');

        return [
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
            'total_income' => $income,
            'total_expense' => $expense,
            'net_savings' => $income - $expense,
            'transaction_count' => $transactions->count(),
        ];
    }
}
