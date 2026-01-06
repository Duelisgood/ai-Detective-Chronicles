@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen relative p-6" x-data="landingLogic()">
    
    <div class="z-10 text-center w-full max-w-lg relative">
        <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-64 h-64 bg-gradient-to-r from-purple-500 to-cyan-500 rounded-full blur-[80px] opacity-40"></div>

        <h1 class="relative text-6xl md:text-7xl font-black font-mono tracking-tighter text-transparent bg-clip-text bg-gradient-to-br from-white via-slate-200 to-slate-500 mb-2 drop-shadow-[0_0_15px_rgba(255,255,255,0.3)]">
            DETECTIVE<br>CHRONICLES
        </h1>
        <p class="text-cyan-400 font-mono text-sm tracking-[0.3em] uppercase mb-12">AI-Powered Murder Mystery</p>

        <div class="grid gap-6 mb-8" x-show="mode === ''" x-transition>
            <button @click="mode = 'host'" class="group relative bg-slate-900/50 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:border-purple-500 transition-all duration-300 hover:-translate-y-1 text-left overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <span class="block text-2xl font-bold text-white mb-1 group-hover:text-purple-400 transition">📺 CREATE CASE</span>
                <p class="text-xs text-slate-500 font-mono">Host game baru di Layar TV</p>
            </button>

            <button @click="mode = 'join'" class="group relative bg-slate-900/50 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:border-cyan-500 transition-all duration-300 hover:-translate-y-1 text-left overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <span class="block text-2xl font-bold text-white mb-1 group-hover:text-cyan-400 transition">📱 JOIN SQUAD</span>
                <p class="text-xs text-slate-500 font-mono">Masuk via Kode di HP</p>
            </button>
        </div>

        <div x-show="mode !== ''" class="bg-slate-900/80 backdrop-blur-xl p-8 rounded-3xl border border-white/10 shadow-2xl relative" x-transition>
            <button @click="mode = ''" class="absolute top-4 right-4 text-slate-500 hover:text-white transition">✕</button>
            
            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                <span class="w-2 h-6 bg-gradient-to-b from-yellow-400 to-orange-500 rounded-full"></span>
                <span x-text="mode === 'host' ? 'SETUP HOST' : 'JOIN GAME'"></span>
            </h3>

           <div class="space-y-5 text-left">
                <div>
                    <label class="block text-xs text-purple-300 font-bold uppercase tracking-widest mb-2 ml-1">
                        <span x-text="mode === 'host' ? 'Nama Tim Detektif' : 'Nama Agen'"></span>
                    </label>
                    <input 
                        x-model="nickname" 
                        type="text" 
                        :placeholder="mode === 'host' ? 'Contoh: Unit 7' : 'Contoh: Detektif Conan'" 
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl p-4 text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition"
                    >
                </div>
                
                <template x-if="mode === 'join'">
                    <div>
                        <label class="block text-xs text-purple-300 font-bold uppercase tracking-widest mb-2 ml-1">Room Code</label>
                        <input x-model="roomCode" type="text" placeholder="A1B2" class="w-full bg-slate-950 border border-slate-700 rounded-xl p-4 text-white font-mono uppercase text-lg tracking-widest focus:ring-2 focus:ring-cyan-500 outline-none transition">
                    </div>
                </template>

                <template x-if="mode === 'host'">
                    <div>
                        <label class="block text-xs text-purple-300 font-bold uppercase tracking-widest mb-2 ml-1">Tema Kasus</label>
                        <div class="relative">
                            <select x-model="theme" class="w-full appearance-none bg-slate-950 border border-slate-700 rounded-xl p-4 text-white focus:ring-2 focus:ring-purple-500 outline-none cursor-pointer">
                                <option value="Cyberpunk Tokyo">Cyberpunk Tokyo</option>
                                <option value="Victorian London">Victorian London</option>
                                <option value="Haunted Hotel">Haunted Hotel</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-white">▼</div>
                        </div>
                    </div>
                </template>

                <button @click="submit" class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-400 hover:to-orange-400 text-black font-black py-4 rounded-xl text-xl shadow-[0_0_20px_rgba(234,179,8,0.5)] transform active:scale-[0.98] transition mt-4">
                    START MISSION ▶
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function landingLogic() {
    return {
        mode: '', 
        nickname: '',
        roomCode: '',
        theme: 'Cyberpunk Tokyo',
        
        async submit() {
            if (!this.nickname) return alert('Nama wajib diisi!');
            
            let url = this.mode === 'host' ? '/api/game/create' : '/api/game/join';
            let payload = { nickname: this.nickname, theme: this.theme, code: this.roomCode };

            try {
                let res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                let data = await res.json();
                if (data.error) throw new Error(data.error);
                let target = this.mode === 'host' ? '/host' : '/player';
                window.location.href = `${target}/${data.room_code}/${data.player_id}`;
            } catch (e) {
                alert(e.message);
            }
        }
    }
}
</script>
@endsection