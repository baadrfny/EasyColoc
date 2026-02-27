<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white leading-tight tracking-tight">
                💰 {{ $colocation->name }} Expenses
            </h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('expenses.create', $colocation->id) }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-xl font-bold transition-all shadow-xl shadow-emerald-500/20 active:scale-95 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Expense
                </a>
                <a href="{{ route('dashboard') }}" class="bg-slate-600 hover:bg-slate-500 text-white px-6 py-2 rounded-xl font-bold transition-all">
                    ← Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0f172a] min-h-screen text-slate-200">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center shadow-2xl shadow-emerald-500/5">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @endif

            <!-- Statistics Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Total Spent</p>
                            <p class="text-2xl font-bold text-white">${{ number_format($stats['overall']['total_amount'], 2) }}</p>
                        </div>
                        <div class="bg-emerald-500/10 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Average Expense</p>
                            <p class="text-2xl font-bold text-white">${{ number_format($stats['overall']['average_amount'], 2) }}</p>
                        </div>
                        <div class="bg-blue-500/10 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Number of Expenses</p>
                            <p class="text-2xl font-bold text-white">{{ $stats['overall']['total_count'] }}</p>
                        </div>
                        <div class="bg-purple-500/10 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Highest Expense</p>
                            <p class="text-2xl font-bold text-white">${{ number_format($stats['overall']['highest_expense'], 2) }}</p>
                        </div>
                        <div class="bg-rose-500/10 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6 mb-8">
                <form method="GET" class="flex flex-wrap gap-4 items-end">
                    <input type="hidden" name="colocation" value="{{ $colocation->id }}">
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Month</label>
                        <select name="month" class="bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-2 focus:ring-emerald-500">
                            <option value="">All Months</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Year</label>
                        <select name="year" class="bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-2 focus:ring-emerald-500">
                            <option value="">All Years</option>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-xl font-bold transition-all">
                        Filter
                    </button>

                    @if(request('month') || request('year'))
                        <a href="{{ route('expenses.index', $colocation->id) }}" class="bg-slate-600 hover:bg-slate-500 text-white px-6 py-2 rounded-xl font-bold transition-all">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <!-- Category Statistics -->
            @if($stats['categories']->count() > 0)
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl p-6 mb-8">
                <h3 class="text-xl font-bold text-white mb-4">📊 Expenses by Category</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($stats['categories'] as $category => $data)
                    <div class="bg-slate-800/50 rounded-xl p-4 border border-slate-700/50">
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="font-semibold text-white">{{ $category }}</h4>
                            <span class="text-emerald-400 font-bold">${{ number_format($data['total'], 2) }}</span>
                        </div>
                        <div class="text-sm text-slate-400">
                            <span>{{ $data['count'] }} expense{{ $data['count'] > 1 ? 's' : '' }}</span> • 
                            <span>Avg: ${{ number_format($data['average'], 2) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Expenses List -->
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-700/50">
                    <h3 class="text-xl font-bold text-white">💸 Recent Expenses</h3>
                </div>

                @if($expenses->count() > 0)
                <div class="divide-y divide-slate-700/50">
                    @foreach($expenses as $expense)
                    <div class="p-6 hover:bg-slate-800/30 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-4 mb-2">
                                    <h4 class="text-lg font-semibold text-white">{{ $expense->title }}</h4>
                                    <span class="px-3 py-1 bg-{{ $expense->category->color ?? 'blue' }}-500/10 text-{{ $expense->category->color ?? 'blue' }}-400 border border-{{ $expense->category->color ?? 'blue' }}-500/20 rounded-full text-xs font-bold">
                                        {{ $expense->category->name }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-slate-400">
                                    <span>📅 {{ $expense->date->format('M j, Y') }}</span>
                                    <span>👤 {{ $expense->payer->name }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-2xl font-bold text-white">${{ number_format($expense->amount, 2) }}</span>
                                <div class="flex gap-2">
                                    <a href="{{ route('expenses.edit', [$colocation->id, $expense->id]) }}" class="text-blue-400 hover:text-blue-300 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('expenses.destroy', [$colocation->id, $expense->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="p-6 border-t border-slate-700/50">
                    {{ $expenses->links() }}
                </div>
                @else
                <div class="p-12 text-center">
                    <div class="w-20 h-20 bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">No expenses yet</h3>
                    <p class="text-slate-400 mb-6">Start tracking your shared expenses by adding your first expense.</p>
                    <a href="{{ route('expenses.create', $colocation->id) }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold transition-all inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Your First Expense
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
