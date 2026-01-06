@extends('layouts.app')

@section('content')
<div x-data="gamePlayer('{{ $roomCode }}', '{{ $playerId }}')" x-init="initPolling()" class="min-h-screen flex flex-col p-6 relative overflow-hidden">

    <div class="relative z-10 flex justify-between items-center mb-8 bg-slate-900/50 p-4 rounded-xl border border-white/10 backdrop-blur-md">
        <span class="text-slate-400 font-mono text-sm tracking-widest">ROOM CODE</span>
        <span class="text-2xl font-black font-mono text-white tracking-widest" x-text="code"></span>
        <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse shadow-[0_0_10px_#22c55e]"></div>
    </div>

    <div x-show="status === 'waiting'" class="flex-grow flex flex-col justify-center items-center text-center relative z-10">
        <div class="w-24 h-24 mb-6 relative">
             <div class="absolute inset-0 border-4 border-slate-700 rounded-full"></div>
             <div class="absolute inset-0 border-t-4 border-cyan-500 rounded-full animate-spin"></div>
        </div>
        <h2 class="text-2xl font-bold text-white mb-2">WAITING FOR HOST</h2>
        <p class="text-slate-500 font-mono text-xs uppercase tracking-widest">Stand by for mission briefing...</p>
    </div>

    <div x-show="status === 'playing'" class="flex-grow flex flex-col relative z-10">
        
        <div class="text-center mb-6 min-h-[40px]">
            <p x-show="!hasVoted" class="text-yellow-400 font-bold animate-pulse tracking-widest text-lg">⚠️ VOTE NOW!</p>
            <p x-show="hasVoted" class="text-green-400 font-bold tracking-widest text-lg flex items-center justify-center gap-2">
                <span>✓</span> DATA SENT
            </p>
        </div>

        <div class="grid grid-cols-2 gap-4 flex-grow content-center mb-8">
            <template x-for="opt in options">
                <button 
                    @click="vote(opt.id)"
                    :disabled="hasVoted"
                    class="relative rounded-2xl border-b-[6px] transition-all active:scale-95 disabled:opacity-40 disabled:scale-100 flex flex-col justify-center items-center p-6 h-full min-h-[140px] shadow-xl group overflow-hidden"
                    :class="{
                        'bg-red-500 border-red-800 hover:bg-red-400': opt.id === 'A',
                        'bg-blue-500 border-blue-800 hover:bg-blue-400': opt.id === 'B',
                        'bg-yellow-500 border-yellow-800 hover:bg-yellow-400': opt.id === 'C',
                        'bg-green-500 border-green-800 hover:bg-green-400': opt.id === 'D'
                    }"
                >
                    <div class="absolute top-0 left-0 w-full h-1/2 bg-white/10"></div>
                    
                    <span class="text-5xl font-black text-black/20 absolute top-2 right-4 group-hover:scale-110 transition" x-text="opt.id"></span>
                    <span class="text-sm md:text-base font-bold text-white text-center leading-tight uppercase z-10 drop-shadow-md" x-text="opt.text"></span>
                </button>
            </template>
        </div>

        <div class="text-center p-4 bg-slate-900/50 rounded-xl border border-white/5 backdrop-blur-sm">
            <p class="text-[10px] text-slate-500 font-mono uppercase tracking-[0.2em]">Connected to Headquarters</p>
        </div>
    </div>
</div>

<script>
function gamePlayer(code, playerId) {
    return {
        code: code,
        playerId: playerId,
        status: 'waiting',
        hasVoted: false,
        options: [],
        lastTurnId: null,

        initPolling() {
            setInterval(() => this.fetchState(), 2000);
        },

        async fetchState() {
            let res = await fetch(`/api/game/state/${this.code}/${this.playerId}`);
            let data = await res.json();
            
            this.status = data.status;
            this.hasVoted = data.has_voted;

            if (data.current_turn && data.current_turn.id !== this.lastTurnId) {
                this.lastTurnId = data.current_turn.id;
                this.options = data.current_turn.story_data.options; 
                this.hasVoted = false; 
            }
        },

        async vote(choice) {
            if (this.hasVoted) return;
            this.hasVoted = true;
            await fetch('/api/game/vote', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    player_id: this.playerId,
                    turn_id: this.lastTurnId,
                    choice: choice
                })
            });
        }
    }
}
</script>
@endsection