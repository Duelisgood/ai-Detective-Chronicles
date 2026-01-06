@extends('layouts.app')

@section('content')
<div x-data="gameHost('{{ $roomCode }}', '{{ $playerId }}')" x-init="initPolling()" class="min-h-screen p-8 flex flex-col items-center">

    <div class="w-full max-w-6xl mb-8 flex justify-between items-end border-b border-white/10 pb-6">
        <div>
            <p class="text-xs text-purple-400 uppercase tracking-[0.3em] font-bold mb-2">Operation Code</p>
            <h1 class="text-6xl md:text-7xl font-black font-mono tracking-widest text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-400 drop-shadow-[0_0_15px_rgba(255,255,255,0.3)]" x-text="code"></h1>
        </div>
        
        <div x-show="status === 'playing'" class="w-1/3 text-right">
            <div class="flex justify-end items-center gap-3 mb-2">
                <span class="text-xs text-slate-400 uppercase tracking-widest font-bold">Squad Integrity</span>
                <span class="font-mono text-xl font-bold" :class="health < 30 ? 'text-red-500 animate-pulse' : 'text-cyan-400'" x-text="health + '%'"></span>
            </div>
            <div class="w-full bg-slate-900 h-4 rounded-full overflow-hidden border border-slate-700 shadow-inner relative">
                <div class="h-full transition-all duration-1000 ease-out flex items-center justify-end pr-1 shadow-[0_0_10px_currentColor]"
                    :class="{
                        'bg-gradient-to-r from-green-600 to-green-400': health > 50,
                        'bg-gradient-to-r from-yellow-600 to-yellow-400': health <= 50 && health > 20,
                        'bg-gradient-to-r from-red-600 to-red-500 animate-pulse': health <= 20
                    }"
                    :style="`width: ${health}%`">
                </div>
            </div>
            <div x-show="lastDamage > 0" x-transition class="absolute mt-2 right-0 text-red-500 font-bold text-2xl font-mono animate-bounce drop-shadow-[0_0_5px_red]">
                -<span x-text="lastDamage"></span> DAMAGE
            </div>
        </div>
    </div>

    <div x-show="status === 'waiting'" class="w-full max-w-6xl">
        <div class="bg-slate-900/50 backdrop-blur-md rounded-3xl p-8 border border-white/5 shadow-2xl">
            <h3 class="text-center text-2xl font-bold mb-8 flex items-center justify-center gap-3 text-cyan-300">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-500"></span>
                </span>
                MENUNGGU AGEN (<span x-text="players.length"></span>)
            </h3>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-10 min-h-[200px]">
                <template x-for="p in players" :key="p.id">
                    <div class="bg-slate-800/80 p-4 rounded-xl text-center border-b-4 border-slate-700 hover:border-purple-500 hover:bg-slate-700 transition transform hover:-translate-y-1 group relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-purple-400 to-transparent -translate-x-full group-hover:animate-shimmer"></div>
                        <div class="text-4xl mb-2 filter drop-shadow-md">🕵️</div>
                        <div class="font-bold text-lg text-white truncate" x-text="p.name"></div>
                    </div>
                </template>
                <template x-if="players.length === 0">
                    <div class="col-span-full text-center text-slate-500 italic py-12">
                        Belum ada agen yang bergabung... Scan kode di HP!
                    </div>
                </template>
            </div>

            <div class="flex justify-center">
                <button @click="startGame" class="bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-400 hover:to-orange-400 text-black font-black py-4 px-12 rounded-xl text-2xl shadow-[0_0_20px_rgba(234,179,8,0.5)] transform active:scale-[0.98] transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="players.length < 1">
                    INITIATE MISSION ▶
                </button>
            </div>
        </div>
    </div>

    <div x-show="status === 'playing'" class="w-full max-w-6xl grid grid-cols-12 gap-6">
        
        <div class="col-span-12 md:col-span-8 bg-slate-900/60 backdrop-blur-xl p-8 rounded-3xl border border-cyan-500/20 shadow-2xl relative flex flex-col min-h-[60vh]">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 via-purple-500 to-cyan-500 opacity-50"></div>

            <div class="flex-grow">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    <h3 class="text-red-400 font-mono text-xs font-bold uppercase tracking-[0.2em]">Incoming Transmission</h3>
                </div>
                
                <div x-show="!currentTurn" class="animate-pulse space-y-4 opacity-50">
                    <div class="h-4 bg-slate-700 rounded w-3/4"></div>
                    <div class="h-4 bg-slate-700 rounded w-full"></div>
                    <div class="h-4 bg-slate-700 rounded w-5/6"></div>
                    <p class="text-xs text-cyan-500 mt-4 font-mono">Decrypting AI Narrative...</p>
                </div>

                <div x-show="currentTurn" x-transition.opacity>
                    <p class="text-xl md:text-2xl leading-relaxed text-slate-200 whitespace-pre-line mb-8 font-light" x-text="currentTurn?.story_data?.story_text"></p>
                    
                    <div class="flex gap-3 flex-wrap mb-8">
                        <template x-for="clue in currentTurn?.story_data?.clues">
                            <span class="px-4 py-2 bg-yellow-500/10 border border-yellow-500/30 text-yellow-400 text-sm font-mono rounded-lg flex items-center gap-2">
                                🔍 <span x-text="clue"></span>
                            </span>
                        </template>
                    </div>

                    <div class="grid grid-cols-1 gap-3 border-t border-slate-700/50 pt-6">
                        <template x-for="opt in currentTurn?.story_data?.options">
                            <div class="p-4 border border-slate-700/50 rounded-xl bg-slate-950/30 flex items-center gap-5">
                                <div class="w-10 h-10 flex items-center justify-center rounded-lg font-black text-xl shadow-lg"
                                     :class="{
                                        'bg-red-500 text-white': opt.id=='A', 
                                        'bg-blue-500 text-white': opt.id=='B', 
                                        'bg-yellow-500 text-black': opt.id=='C', 
                                        'bg-green-500 text-white': opt.id=='D'
                                     }" 
                                     x-text="opt.id"></div>
                                <span class="text-slate-300 text-lg" x-text="opt.text"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="mt-8 relative">
                 <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                    <div class="h-full bg-cyan-400 shadow-[0_0_10px_#22d3ee] transition-all duration-1000" :style="`width: ${timer}%`"></div>
                </div>
                <div class="flex justify-between items-center mt-3">
                    <p class="text-xs text-slate-500 font-mono uppercase">Syncing with Agents...</p>
                    <button @click="forceNextTurn" class="text-xs text-red-400 hover:text-red-300 border border-red-900/50 bg-red-900/20 px-4 py-2 rounded uppercase tracking-wider transition hover:bg-red-900/40">Force Next >></button>
                </div>
            </div>
        </div>

        <div class="col-span-12 md:col-span-4 bg-slate-900/60 backdrop-blur-xl p-6 rounded-3xl border border-white/5 shadow-xl h-fit">
             <h3 class="text-slate-400 uppercase text-xs font-bold tracking-widest mb-6 border-b border-white/5 pb-2">Squad Status</h3>
             <ul class="space-y-3">
                <template x-for="p in players" :key="p.id">
                    <li class="flex justify-between items-center bg-slate-950/30 p-3 rounded-lg border border-white/5">
                        <span class="font-bold text-slate-300" x-text="p.name"></span>
                        <span class="text-xs px-2 py-1 rounded bg-green-500/20 text-green-400 border border-green-500/30">ONLINE</span>
                    </li>
                </template>
             </ul>
        </div>
    </div>
</div>

<script>
function gameHost(code, playerId) {
    return {
        code: code,
        playerId: playerId,
        status: 'loading',
        players: [],
        currentTurn: null,
        timer: 100,
        health: 100,      
        lastDamage: 0,

        initPolling() {
            setInterval(() => {
                this.fetchState();
                if(this.status === 'playing' && this.timer > 0) this.timer -= 2; 
            }, 2000);
        },

      async fetchState() {
            let res = await fetch(`/api/game/state/${this.code}/${this.playerId}`);
            let data = await res.json();

            if (data.status === 'finished') {
                    window.location.href = `/gameover/${this.code}`;
                    return; 
                }
            
            this.status = data.status;
            this.players = data.players;
            
            if (this.health !== data.health) {
                if (data.health < this.health) {
                    this.lastDamage = this.health - data.health;
                    setTimeout(() => this.lastDamage = 0, 3000); 
                }
                this.health = data.health;
            }

            if (data.current_turn) {
                if (!this.currentTurn || this.currentTurn.id !== data.current_turn.id) {
                    this.currentTurn = data.current_turn;
                    this.timer = 100;
                }
            }
        },

        async startGame() {
            await fetch('/api/game/start', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ code: this.code })
            });
        },

        async forceNextTurn() {
            await fetch('/api/game/next-turn', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ code: this.code })
            });
        }
    }
}
</script>
@endsection