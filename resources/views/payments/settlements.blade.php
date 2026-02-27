<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white">⚖️ Settlement Center</h2>
            <a href="{{ route('payments.index', $colocation->id) }}" class="bg-slate-700 text-white px-5 py-2 rounded-xl text-sm font-bold">← Back</a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-4xl mx-auto px-4">
            
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-3xl overflow-hidden shadow-2xl">
                <div class="p-8 border-b border-slate-700/50">
                    <h3 class="text-xl font-bold text-white">🎯 Optimized Settlements</h3>
                    <p class="text-slate-400 text-sm mt-1">We calculated the minimum number of transactions to clear all debts.</p>
                </div>

                <div class="p-8">
                    @if($settlements->count() > 0)
                        <form action="{{ route('payments.processSettlement', $colocation->id) }}" method="POST" class="space-y-4">
                            @csrf
                            @foreach($settlements as $index => $settlement)
                                <div class="bg-slate-900/50 border border-slate-800 p-6 rounded-2xl flex flex-wrap md:flex-nowrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-4 flex-1">
                                        <div class="text-center min-w-[80px]">
                                            <p class="text-[10px] font-black text-rose-500 uppercase mb-1">Payer</p>
                                            <p class="font-bold text-white">{{ $settlement['from_user']->name }}</p>
                                        </div>

                                        <div class="flex-1 flex flex-col items-center">
                                            <div class="w-full h-px bg-slate-700 relative">
                                                <div class="absolute inset-0 bg-gradient-to-r from-rose-500 to-emerald-500"></div>
                                            </div>
                                            <span class="mt-2 bg-slate-800 px-4 py-1 rounded-full text-emerald-400 font-black text-sm border border-slate-700">
                                                {{ number_format($settlement['amount'], 2) }} DH
                                            </span>
                                        </div>

                                        <div class="text-center min-w-[80px]">
                                            <p class="text-[10px] font-black text-emerald-500 uppercase mb-1">Receiver</p>
                                            <p class="font-bold text-white">{{ $settlement['to_user']->name }}</p>
                                        </div>
                                    </div>

                                    <input type="hidden" name="settlements[{{ $index }}][from_user]" value="{{ $settlement['from_user']->id }}">
                                    <input type="hidden" name="settlements[{{ $index }}][to_user]" value="{{ $settlement['to_user']->id }}">
                                    <input type="hidden" name="settlements[{{ $index }}][amount]" value="{{ $settlement['amount'] }}">
                                    <input type="hidden" name="settlements[{{ $index }}][description]" value="Debt Settlement">
                                </div>
                            @endforeach

                            <div class="pt-6">
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white py-4 rounded-2xl font-black text-lg transition-all shadow-xl shadow-indigo-500/20 active:scale-[0.98]">
                                    Confirm and Record All Settlements
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-12">
                            <div class="text-5xl mb-4">✨</div>
                            <h3 class="text-xl font-bold text-white">Everyone is settled!</h3>
                            <p class="text-slate-500 mt-2">No pending debts found for this colocation.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>