<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Expense;
use App\Models\Colocation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request, $colocationId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        $payments = Payment::forColocation($colocationId)
            ->with(['payer', 'receiver', 'expense'])
            ->orderBy('date', 'desc')
            ->paginate(20);

        $balances = $this->calculateBalances($colocationId);

        return view('payments.index', compact('colocation', 'payments', 'balances'));
    }

    public function create($colocationId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        $members = $colocation->members;
        
        $expenses = Expense::forColocation($colocationId)
            ->where('paid', false)
            ->orderBy('date', 'desc')
            ->get();

        return view('payments.create', compact('colocation', 'members', 'expenses'));
    }

    public function store(Request $request, $colocationId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date|before_or_equal:today',
            'description' => 'nullable|string|max:255',
            'payer_id' => 'required|exists:users,id',
            'receiver_id' => 'required|exists:users,id|different:payer_id',
            'type' => 'required|in:payment,settlement',
            'expense_id' => 'nullable|exists:expenses,id',
        ]);

        Payment::create([
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'payer_id' => $request->payer_id,
            'receiver_id' => $request->receiver_id,
            'colocation_id' => $colocationId,
            'type' => $request->type,
            'expense_id' => $request->expense_id,
        ]);

        if ($request->expense_id) {
            Expense::find($request->expense_id)->update(['paid' => true]);
        }

        return redirect()->route('payments.index', $colocationId)
            ->with('success', 'Payment recorded successfully!');
    }

    public function settlements($colocationId)
    {
        $colocation = Colocation::findOrFail($colocationId);
        
        if (!Auth::user()->isMemberOf($colocation) && !Auth::user()->isOwnerOf($colocation)) {
            abort(403, 'You are not a member of this colocation.');
        }

        $balances = $this->calculateBalances($colocationId);
        $settlements = $this->generateSettlements($balances);

        return view('payments.settlements', compact('colocation', 'balances', 'settlements'));
    }

    public function processSettlement(Request $request, $colocationId)
    {
        $request->validate([
            'settlements' => 'required|array',
            'settlements.*.from_user' => 'required|exists:users,id',
            'settlements.*.to_user' => 'required|exists:users,id|different:settlements.*.from_user',
            'settlements.*.amount' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request, $colocationId) {
            foreach ($request->settlements as $settlement) {
                Payment::create([
                    'amount' => $settlement['amount'],
                    'date' => now(),
                    'description' => $settlement['description'] ?? 'Settlement payment',
                    'payer_id' => $settlement['from_user'],
                    'receiver_id' => $settlement['to_user'],
                    'colocation_id' => $colocationId,
                    'type' => 'settlement',
                ]);
            }
        });

        return redirect()->route('payments.settlements', $colocationId)
            ->with('success', 'Settlements processed successfully!');
    }

    private function calculateBalances($colocationId)
    {
        $coloc = Colocation::with('members')->findOrFail($colocationId);
        $members = $coloc->members;
        $memberCount = $members->count();
        
        $totalGlobalExpenses = Expense::where('colocation_id', $colocationId)->sum('amount');
        $sharePerPerson = $memberCount > 0 ? ($totalGlobalExpenses / $memberCount) : 0;

        $balances = [];

        foreach ($members as $member) {
            $amountPaidAsExpenses = Expense::where('colocation_id', $colocationId)
                ->where('payer_id', $member->id)
                ->sum('amount');

            $settlementsSent = Payment::where('colocation_id', $colocationId)
                ->where('payer_id', $member->id)
                ->where('type', 'settlement')
                ->sum('amount');

            $settlementsReceived = Payment::where('colocation_id', $colocationId)
                ->where('receiver_id', $member->id)
                ->where('type', 'settlement')
                ->sum('amount');

            $netBalance = ($amountPaidAsExpenses + $settlementsSent) - ($sharePerPerson + $settlementsReceived);

            $balances[$member->id] = [
                'user' => $member,
                'total_paid' => $amountPaidAsExpenses,
                'settlements_sent' => $settlementsSent,
                'settlements_received' => $settlementsReceived,
                'share' => $sharePerPerson,
                'net_balance' => $netBalance,
            ];
        }

        return collect($balances);
    }

    private function generateSettlements($balances)
    {
        $settlements = [];
        $debtors = $balances->filter(fn($balance) => $balance['net_balance'] < -0.01)->sortBy('net_balance');
        $creditors = $balances->filter(fn($balance) => $balance['net_balance'] > 0.01)->sortByDesc('net_balance');

        $debtorsArr = $debtors->values()->toArray();
        $creditorsArr = $creditors->values()->toArray();

        $i = 0; $j = 0;
        while ($i < count($debtorsArr) && $j < count($creditorsArr)) {
            $debtAmt = abs($debtorsArr[$i]['net_balance']);
            $credAmt = $creditorsArr[$j]['net_balance'];
            
            $settleAmt = min($debtAmt, $credAmt);
            
            $settlements[] = [
                'from_user' => $debtorsArr[$i]['user'],
                'to_user' => $creditorsArr[$j]['user'],
                'amount' => $settleAmt,
                'description' => "Settlement: {$debtorsArr[$i]['user']->name} pays {$creditorsArr[$j]['user']->name}",
            ];

            $debtorsArr[$i]['net_balance'] += $settleAmt;
            $creditorsArr[$j]['net_balance'] -= $settleAmt;

            if (abs($debtorsArr[$i]['net_balance']) < 0.01) $i++;
            if (abs($creditorsArr[$j]['net_balance']) < 0.01) $j++;
        }

        return collect($settlements);
    }
}