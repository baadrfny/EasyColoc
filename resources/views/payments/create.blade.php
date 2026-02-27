<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white leading-tight tracking-tight">
                💳 Record Payment
            </h2>
            <a href="{{ route('payments.index', $colocation->id) }}" class="bg-slate-600 hover:bg-slate-500 text-white px-6 py-2 rounded-xl font-bold transition-all">
                ← Back to Payments
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0f172a] min-h-screen text-slate-200">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl shadow-2xl">
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Record Payment for {{ $colocation->name }}</h3>
                    
                    <form action="{{ route('payments.store', $colocation->id) }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            <!-- Amount -->
                            <div>
                                <label for="amount" class="block text-sm font-medium text-slate-300 mb-2">
                                    Amount ($)
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400">$</span>
                                    <input 
                                        type="number" 
                                        id="amount" 
                                        name="amount" 
                                        value="{{ old('amount') }}"
                                        step="0.01"
                                        min="0.01"
                                        class="w-full bg-slate-800 border-slate-700 text-white rounded-xl pl-10 pr-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                        placeholder="0.00"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Date -->
                            <div>
                                <label for="date" class="block text-sm font-medium text-slate-300 mb-2">
                                    Date
                                </label>
                                <input 
                                    type="date" 
                                    id="date" 
                                    name="date" 
                                    value="{{ old('date', now()->format('Y-m-d')) }}"
                                    max="{{ now()->format('Y-m-d') }}"
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    required
                                >
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-slate-300 mb-2">
                                    Description (Optional)
                                </label>
                                <textarea 
                                    id="description" 
                                    name="description" 
                                    rows="3"
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    placeholder="e.g., Monthly rent contribution, Utility bill split..."
                                    >{{ old('description') }}</textarea>
                            </div>

                            <!-- Payer -->
                            <div>
                                <label for="payer_id" class="block text-sm font-medium text-slate-300 mb-2">
                                    Who Paid?
                                </label>
                                <select 
                                    id="payer_id" 
                                    name="payer_id" 
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    required
                                >
                                    <option value="">Select who paid</option>
                                    @foreach($members as $member)
                                        <option value="{{ $member->id }}" {{ old('payer_id') == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Receiver -->
                            <div>
                                <label for="receiver_id" class="block text-sm font-medium text-slate-300 mb-2">
                                    Who Received?
                                </label>
                                <select 
                                    id="receiver_id" 
                                    name="receiver_id" 
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    required
                                >
                                    <option value="">Select who received</option>
                                    @foreach($members as $member)
                                        <option value="{{ $member->id }}" {{ old('receiver_id') == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Type -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-slate-300 mb-2">
                                    Payment Type
                                </label>
                                <select 
                                    id="type" 
                                    name="type" 
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    onchange="toggleExpenseSelection(this.value)"
                                    required
                                >
                                    <option value="payment">💳 Regular Payment</option>
                                    <option value="settlement">⚖️ Settlement Payment</option>
                                </select>
                            </div>

                            <!-- Expense Selection (for regular payments) -->
                            <div id="expense-selection" class="space-y-6" style="display: none;">
                                <label for="expense_id" class="block text-sm font-medium text-slate-300 mb-2">
                                    Pay Off Expense (Optional)
                                </label>
                                <select 
                                    id="expense_id" 
                                    name="expense_id" 
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                >
                                    <option value="">No specific expense</option>
                                    @foreach($expenses as $expense)
                                        <option value="{{ $expense->id }}" {{ old('expense_id') == $expense->id ? 'selected' : '' }}>
                                            {{ $expense->title }} ({{ $expense->amount }}) - {{ $expense->date->format('M j, Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <script>
                                function toggleExpenseSelection(type) {
                                    const expenseSelection = document.getElementById('expense-selection');
                                    const expenseSelect = document.getElementById('expense_id');
                                    
                                    if (type === 'settlement') {
                                        expenseSelection.style.display = 'none';
                                        if (expenseSelect) {
                                            expenseSelect.required = false;
                                            expenseSelect.value = '';
                                        }
                                    } else {
                                        expenseSelection.style.display = 'block';
                                        if (expenseSelect) {
                                            expenseSelect.required = true;
                                        }
                                    }
                                }

                                // Auto-select expense when payment type changes
                                document.addEventListener('DOMContentLoaded', function() {
                                    const typeSelect = document.getElementById('type');
                                    if (typeSelect) {
                                        typeSelect.addEventListener('change', toggleExpenseSelection);
                                        // Trigger initial check
                                        toggleExpenseSelection(typeSelect.value);
                                    }
                                });
                            </script>

                            <!-- Submit -->
                            <div class="flex gap-4 pt-4">
                                <button 
                                    type="submit" 
                                    class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all shadow-xl shadow-emerald-500/20 active:scale-95"
                                >
                                    Record Payment
                                </button>
                                <a 
                                    href="{{ route('payments.index', $colocation->id) }}" 
                                    class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-3 rounded-xl font-bold transition-all text-center"
                                >
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
