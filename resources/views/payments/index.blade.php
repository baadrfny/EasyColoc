<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white leading-tight tracking-tight">
                💳 {{ $colocation->name }} Payments
            </h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('payments.create', $colocation->id) }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-xl font-bold transition-all shadow-xl shadow-emerald-500/20 active:scale-95 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Record Payment
                </a>
                <a href="{{ route('payments.settlements', $colocation->id) }}" class="bg-purple-600 hover:bg-purple-500 text-white px-6 py-2 rounded-xl font-bold transition-all shadow-xl shadow-purple-500/20 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 0v9a2 2 0 002 2h2a2 2 0 012 2m0 0V5a2 2 0 012-2h2a2 2 0 01-2 1v4a1 1 0 01-2 1m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path></svg>
                    Settlements
                </a>
                <a href="{{ route('expenses.index', $colocation->id) }}" class="bg-slate-600 hover:bg-slate-500 text-white px-6 py-2 rounded-xl font-bold transition-all">
                    ← Back to Expenses
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0f172a] min-h-screen text-slate-200">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center shadow-2xl shadow-emerald-500/5">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($balances as $balance)
                    <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6 relative overflow-hidden group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-slate-700 rounded-full flex items-center justify-center border border-slate-600">
                                    <span class="text-lg font-bold text-white">{{ strtoupper(substr($balance['user']->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-white">{{ $balance['user']->name }}</h4>
                                    <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold italic">
                                        {{ $balance['net_balance'] >= 0 ? 'To be received' : 'To be paid' }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-black {{ $balance['net_balance'] >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $balance['net_balance'] >= 0 ? '+' : '' }}{{ number_format($balance['net_balance'], 2) }} DH
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-xs mt-4 pt-4 border-t border-slate-700/50">
                            <div>
                                <p class="text-slate-500 uppercase font-bold text-[10px]">Total Paid</p>
                                <p class="text-slate-200 font-semibold">{{ number_format($balance['total_paid'], 2) }} DH</p>
                            </div>
                            <div>
                                <p class="text-slate-500 uppercase font-bold text-[10px]">Your Share</p>
                                <p class="text-slate-200 font-semibold">{{ number_format($balance['share'], 2) }} DH</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-700/50"><h3 class="text-xl font-bold text-white">💳 Recent Payments</h3></div>
                @if($payments->count() > 0)
                    <div class="divide-y divide-slate-700/50">
                        @foreach($payments as $payment)
                            <div class="p-6 hover:bg-slate-800/30 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-4 mb-2">
                                            <h4 class="text-lg font-semibold text-white">{{ $payment->description ?? 'Payment' }}</h4>
                                            <span class="px-3 py-1 bg-{{ $payment->type == 'settlement' ? 'purple' : 'blue' }}-500/10 text-{{ $payment->type == 'settlement' ? 'purple' : 'blue' }}-400 border border-{{ $payment->type == 'settlement' ? 'purple' : 'blue' }}-500/20 rounded-full text-[10px] font-black uppercase">
                                                {{ $payment->type }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-slate-400">
                                            {{ $payment->date->format('M j, Y') }} • From <span class="text-slate-200">{{ $payment->payer->name }}</span> to <span class="text-slate-200">{{ $payment->receiver->name }}</span>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <span class="text-xl font-bold text-white">{{ number_format($payment->amount, 2) }} DH</span>
                                        </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>