<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white leading-tight tracking-tight">
                ✏️ Edit Expense
            </h2>
            <a href="{{ route('expenses.index', $colocation->id) }}" class="bg-slate-600 hover:bg-slate-500 text-white px-6 py-2 rounded-xl font-bold transition-all">
                ← Back to Expenses
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0f172a] min-h-screen text-slate-200">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-2xl shadow-2xl">
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Edit Expense for {{ $colocation->name }}</h3>
                    
                    <form action="{{ route('expenses.update', [$colocation->id, $expense->id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <!-- Title -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-slate-300 mb-2">
                                    Expense Title
                                </label>
                                <input 
                                    type="text" 
                                    id="title" 
                                    name="title" 
                                    value="{{ old('title', $expense->title) }}"
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    placeholder="e.g., Grocery shopping, Electricity bill, etc."
                                    required
                                >
                                @error('title')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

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
                                        value="{{ old('amount', $expense->amount) }}"
                                        step="0.01"
                                        min="0.01"
                                        class="w-full bg-slate-800 border-slate-700 text-white rounded-xl pl-10 pr-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                        placeholder="0.00"
                                        required
                                    >
                                </div>
                                @error('amount')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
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
                                    value="{{ old('date', $expense->date->format('Y-m-d')) }}"
                                    max="{{ now()->format('Y-m-d') }}"
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    required
                                >
                                @error('date')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-slate-300 mb-2">
                                    Category
                                </label>
                                <select 
                                    id="category_id" 
                                    name="category_id" 
                                    class="w-full bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                                    required
                                >
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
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
                                        <option value="{{ $member->id }}" {{ old('payer_id', $expense->payer_id) == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payer_id')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="flex gap-4 pt-4">
                                <button 
                                    type="submit" 
                                    class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all shadow-xl shadow-emerald-500/20 active:scale-95"
                                >
                                    Update Expense
                                </button>
                                <a 
                                    href="{{ route('expenses.index', $colocation->id) }}" 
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
