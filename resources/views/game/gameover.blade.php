@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden font-mono">
    
    <div class="absolute inset-0 bg-slate-950 z-0">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] {{ $isSolved ? 'bg-green-600/20' : 'bg-red-600/20' }} rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-5xl w-full bg-slate-900/60 backdrop-blur-xl border-t-8 {{ $isSolved ? 'border-green-500' : 'border-red-500' }} p-10 rounded-3xl relative z-10 shadow-2xl ring-1 ring-white/10">
        
        <div class="flex flex-col md:flex-row justify-between items-start mb-10 border-b border-white/10 pb-8 gap-6">
            <div>
                <h1 class="text-5xl md:text-6xl font-black text-transparent bg-clip-text {{ $isSolved ? 'bg-gradient-to-r from-green-400 to-emerald-600' : 'bg-gradient-to-r from-red-400 to-rose-600' }} tracking-tighter uppercase mb-2">
                    {{ $isSolved ? 'MISSION ACCOMPLISHED' : 'MISSION FAILED' }}
                </h1>
                <p class="text-slate-400 text-sm tracking-[0.3em] uppercase">Case File #{{ $roomCode }} • Unit: {{ $teamName }}</p>
            </div>
            
            <div class="border-4 {{ $isSolved ? 'border-green-500 text-green-500' : 'border-red-500 text-red-500' }} p-3 px-6 font-black text-2xl uppercase transform -rotate-6 opacity-90 shadow-lg">
                {{ $isSolved ? 'CASE CLOSED' : 'COLD CASE' }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="col-span-1 space-y-4">
                <div class="bg-slate-950/50 p-6 rounded-2xl border border-white/5 text-center group hover:border-white/10 transition">
                    <p class="text-xs text-slate-500 uppercase tracking-widest mb-2">Squad Health</p>
                    <div class="text-4xl font-black {{ $stats['final_health'] > 50 ? 'text-green-400' : 'text-red-400' }}">
                        {{ $stats['final_health'] }}%
                    </div>
                </div>

                <div class="bg-slate-950/50 p-6 rounded-2xl border border-white/5 text-center group hover:border-white/10 transition">
                    <p class="text-xs text-slate-500 uppercase tracking-widest mb-2">Total Turns</p>
                    <div class="text-4xl font-black text-cyan-400">
                        {{ $stats['total_turns'] }}
                    </div>
                </div>

                <div class="bg-slate-950/50 p-6 rounded-2xl border border-white/5 text-center group hover:border-white/10 transition">
                    <p class="text-xs text-slate-500 uppercase tracking-widest mb-2">Performance Rank</p>
                    <div class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-yellow-300 to-yellow-600">
                        @if(!$isSolved) D
                        @elseif($stats['final_health'] > 80) S
                        @elseif($stats['final_health'] > 50) A
                        @else B
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-span-2">
                <h3 class="text-cyan-400 font-bold mb-4 uppercase text-xs tracking-[0.2em]">/// Final De-briefing Report ///</h3>
                <div class="bg-slate-950/40 p-8 rounded-2xl border border-white/5 h-full overflow-y-auto max-h-[400px]">
                    <p class="text-lg leading-relaxed text-slate-300 whitespace-pre-line font-light">
                        "{!! nl2br(e($finalStory)) !!}"
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-12 flex justify-center gap-4">
            <a href="/" class="px-10 py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1 border border-white/10">
                KEMBALI KE MARKAS
            </a>
        </div>
    </div>
</div>
@endsection