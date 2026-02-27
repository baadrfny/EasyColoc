<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white leading-tight tracking-tight">
                {{ __('🏠 EasyColoc Spaces') }}
            </h2>
            <div class="flex items-center space-x-3">
                
                <span class="bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-4 py-1.5 rounded-full text-sm font-bold backdrop-blur-md">
                    <span class="opacity-60 font-medium">User:</span> {{ auth()->user()->name }}
                </span>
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

            @if(session('error'))
            <div class="mb-8 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl flex items-center shadow-2xl shadow-rose-500/5">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            @endif

            @if(!$myColocation && !auth()->user()->joinedColocations()->exists())
            <div class="relative group mb-12">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                <div class="relative bg-[#1e293b] border border-slate-700/50 rounded-3xl p-8 shadow-2xl">
                    <div class="max-w-2xl">
                        <h3 class="text-3xl font-black text-white mb-2 tracking-tight">Ready to host?</h3>
                        <p class="text-slate-400 mb-8 text-lg">Launch your own community and find the perfect flatmates.</p>
                        <form action="{{ route('colocations.store') }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                            @csrf
                            <input type="text" name="name" placeholder="Name your sanctuary..."
                                class="flex-1 bg-slate-900/50 border-slate-700 text-white rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all placeholder:text-slate-600" required>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-10 py-4 rounded-2xl font-black transition-all shadow-xl shadow-indigo-500/20 active:scale-95">
                                Create Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($colocations as $colocation)
                @php
                $isOwner = auth()->user()->isOwnerOf($colocation);
                $isMember = auth()->user()->isMemberOf($colocation);
                $alreadyInAnyColoc = auth()->user()->joinedColocations()->exists();
                @endphp

                <div class="group relative flex flex-col bg-[#1e293b] border {{ $isOwner ? 'border-indigo-500/50 ring-1 ring-indigo-500/20' : 'border-slate-700/50' }} rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:shadow-3xl hover:shadow-indigo-500/10 hover:-translate-y-2">

                    <div class="p-8 flex-1">
                        <div class="flex justify-between items-start mb-6">
                            <div class="space-y-1">
                                <h3 class="text-2xl font-bold text-white tracking-tight">{{ $colocation->name }}</h3>
                                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                                    Role: <span class="{{ $isOwner ? 'text-indigo-400' : 'text-slate-300' }}">
                                        {{ $isOwner ? auth()->user()->global_role : $colocation->owner->global_role }}
                                    </span>
                                </p>
                                
                            </div>
                            <div class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-tighter {{ $colocation->status == 'active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400' }}">
                                ● {{ $colocation->status }}
                            </div>
                        </div>

                        @if($isOwner)
                        <div class="space-y-6 mt-8">
                            <div class="p-5 bg-slate-900/50 rounded-2xl border border-slate-700/50">
                                <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4">Quick Invite</h4>
                                <form action="{{ route('colocations.invite', $colocation->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <input type="email" name="email" placeholder="Email address..."
                                        class="flex-1 bg-slate-800 border-transparent text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 py-2.5 text-white" required>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white p-2.5 rounded-xl transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Residents</h4>
                                    <span class="text-[10px] text-indigo-400 font-bold bg-indigo-500/10 px-2 py-0.5 rounded-md">{{ $colocation->members->count() }} total</span>
                                </div>
                                <div class="space-y-2">
                                    @foreach($colocations->firstWhere('id', $colocation->id)->members as $member)
                                    <div class="flex justify-between items-center p-3 bg-slate-800/40 rounded-xl border border-transparent hover:border-slate-700/50 transition-all group/item">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center text-[10px] font-bold text-indigo-400 border border-slate-600">
                                                {{ substr($member->name, 0, 2) }}
                                            </div>
                                            <span class="text-sm font-semibold text-slate-300">{{ $member->name }}</span>
                                        </div>
                                        @if($isOwner && $member->id != auth()->id())
                                        <form action="{{ route('colocations.remove', [$colocation->id, $member->id]) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="p-1.5 text-slate-600 hover:text-rose-500 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="mt-12">
                            @if(!$alreadyInAnyColoc)
                            <form action="{{ route('colocations.join', $colocation->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white py-4 rounded-2xl font-black transition shadow-xl shadow-emerald-900/20 active:scale-95">
                                    Apply to Join
                                </button>
                            </form>
                            @else
                            <div class="bg-slate-900/50 border border-slate-800 p-4 rounded-2xl text-center">
                                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest italic">Space Occupied</p>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    @if($isOwner && $colocation->status !== 'cancelled')
                    <div class="p-6 bg-slate-900/30 border-t border-slate-700/50 flex gap-3">
                        <a href="{{ route('expenses.index', $colocation->id) }}" class="flex-1 text-center py-3 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-500 transition border border-emerald-500/20">
                            💰 Expenses
                        </a>
                        <a href="{{ route('payments.index', $colocation->id) }}" class="flex-1 text-center py-3 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-500 transition border border-blue-500/20">
                            💳 Payments
                        </a>
                        <a href="{{ route('payments.settlements', $colocation->id) }}" class="flex-1 text-center py-3 bg-purple-600 text-white rounded-xl text-xs font-bold hover:bg-purple-500 transition border border-purple-500/20">
                            ⚖️ Settlements
                        </a>
                        <a href="{{ route('colocations.edit', $colocation->id) }}" class="flex-1 text-center py-3 bg-slate-800 text-slate-300 rounded-xl text-xs font-bold hover:bg-slate-700 transition border border-slate-700">
                            Settings
                        </a>
                        <form action="{{ route('colocations.cancel', $colocation->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Archive this community?')">
                            @csrf
                            <button class="w-full py-3 bg-rose-500/5 text-rose-500 border border-rose-500/20 rounded-xl text-xs font-bold hover:bg-rose-500 hover:text-white transition">
                                Archive
                            </button>
                        </form>
                    </div>
                    @elseif($isMember && $colocation->status !== 'cancelled')
                    <div class="p-6 bg-slate-900/30 border-t border-slate-700/50 flex gap-3">
                        <a href="{{ route('expenses.index', $colocation->id) }}" class="flex-1 text-center py-3 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-500 transition border border-emerald-500/20">
                            💰 Expenses
                        </a>
                        <a href="{{ route('payments.index', $colocation->id) }}" class="flex-1 text-center py-3 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-500 transition border border-blue-500/20">
                            💳 Payments
                        </a>
                        <form action="{{ route('colocations.leave', $colocation->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to leave this colocation?')">
                            @csrf
                            <button class="w-full py-3 bg-amber-500/5 text-amber-500 border border-amber-500/20 rounded-xl text-xs font-bold hover:bg-amber-500 hover:text-white transition">
                                Leave Colocation
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                @empty
                <div class="col-span-full text-center py-32 bg-[#1e293b] rounded-[3rem] border-2 border-dashed border-slate-700">
                    <div class="w-20 h-20 bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">The horizon is empty</h3>
                    <p class="text-slate-500 max-w-xs mx-auto">No colocations found in your area. Be the first to build a home.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>