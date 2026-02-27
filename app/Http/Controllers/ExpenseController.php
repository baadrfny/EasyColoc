<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request, $colocationId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        
        // Check if user is member of this colocation
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        $query = Expense::forColocation($colocationId)->with(['payer', 'category']);

        // Filter by month if specified
        if ($request->filled('month') && $request->filled('year')) {
            $query->byMonth($request->year, $request->month);
        }

        $expenses = $query->orderBy('date', 'desc')->paginate(20);
        $categories = Category::all();

        // Get statistics
        $stats = $this->getStatistics($colocationId, $request->month, $request->year);

        return view('expenses.index', compact('colocation', 'expenses', 'categories', 'stats'));
    }

    public function create($colocationId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        
        // Check if user is member of this colocation
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        $categories = Category::all();
        $members = $colocation->members;

        return view('expenses.create', compact('colocation', 'categories', 'members'));
    }

    public function store(Request $request, $colocationId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        
        // Check if user is member of this colocation
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date|before_or_equal:today',
            'category_id' => 'required|exists:categories,id',
            'payer_id' => 'required|exists:users,id',
        ]);

        Expense::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'payer_id' => $request->payer_id,
            'colocation_id' => $colocationId,
        ]);

        return redirect()->route('expenses.index', $colocationId)
            ->with('success', 'Expense created successfully!');
    }

    public function edit($colocationId, $expenseId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        $expense = Expense::findOrFail($expenseId);
        
        // Check if user is member of this colocation
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        // Check if expense belongs to this colocation
        if ($expense->colocation_id != $colocationId) {
            abort(404, 'Expense not found in this colocation.');
        }

        $categories = Category::all();
        $members = $colocation->members;

        return view('expenses.edit', compact('colocation', 'expense', 'categories', 'members'));
    }

    public function update(Request $request, $colocationId, $expenseId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        $expense = Expense::findOrFail($expenseId);
        
        // Check if user is member of this colocation
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        // Check if expense belongs to this colocation
        if ($expense->colocation_id != $colocationId) {
            abort(404, 'Expense not found in this colocation.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date|before_or_equal:today',
            'category_id' => 'required|exists:categories,id',
            'payer_id' => 'required|exists:users,id',
        ]);

        $expense->update([
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'payer_id' => $request->payer_id,
        ]);

        return redirect()->route('expenses.index', $colocationId)
            ->with('success', 'Expense updated successfully!');
    }

    public function destroy($colocationId, $expenseId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        $expense = Expense::findOrFail($expenseId);
        
        // Check if user is member of this colocation
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        // Check if expense belongs to this colocation
        if ($expense->colocation_id != $colocationId) {
            abort(404, 'Expense not found in this colocation.');
        }

        $expense->delete();

        return redirect()->route('expenses.index', $colocationId)
            ->with('success', 'Expense deleted successfully!');
    }

    private function getStatistics($colocationId, $month = null, $year = null)
    {
        $query = Expense::forColocation($colocationId);

        if ($month && $year) {
            $query->byMonth($year, $month);
        }

        $expenses = $query->get();

        // Statistics per category
        $categoryStats = $expenses->groupBy('category.name')
            ->map(function ($group) {
                return [
                    'total' => $group->sum('amount'),
                    'count' => $group->count(),
                    'average' => $group->avg('amount'),
                ];
            })
            ->sortByDesc('total');

        // Statistics per month
        $monthlyStats = $expenses->groupBy(function ($expense) {
            return $expense->date->format('Y-m');
        })
        ->map(function ($group) {
            return [
                'total' => $group->sum('amount'),
                'count' => $group->count(),
                'average' => $group->avg('amount'),
            ];
        })
        ->sortByDesc('total');

        // Overall statistics
        $totalStats = [
            'total_amount' => $expenses->sum('amount'),
            'total_count' => $expenses->count(),
            'average_amount' => $expenses->avg('amount'),
            'highest_expense' => $expenses->max('amount'),
            'lowest_expense' => $expenses->min('amount'),
        ];

        return [
            'categories' => $categoryStats,
            'months' => $monthlyStats,
            'overall' => $totalStats,
        ];
    }
}
