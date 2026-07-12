<section id="projects" class="py-20 relative z-10">
    <div class="mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-silver inline-block">Portofolio Proyek</h2>
        <div class="h-1 w-20 bg-gradient-to-r from-cyan-500 to-transparent mt-2 rounded-full"></div>
    </div>

    <!-- Project Card -->
    <div class="group relative bg-slate-800/40 rounded-3xl p-1 mt-8 max-w-4xl mx-auto animate-floating">
        <!-- Glowing Border Effect -->
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 to-purple-600 rounded-3xl opacity-20 group-hover:opacity-50 transition-opacity duration-500 blur-sm"></div>
        
        <div class="relative bg-slate-900 rounded-[1.4rem] p-8 md:p-10 h-full backdrop-blur-xl border border-slate-700/50">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                
                <!-- Placeholder Image for Project -->
                <div class="w-full md:w-1/3 aspect-video bg-slate-800 rounded-xl border border-slate-700 flex items-center justify-center overflow-hidden relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-cyan-900/40 to-purple-900/40 opacity-50"></div>
                    <svg class="w-12 h-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>

                <div class="flex-1 space-y-4">
                    <h3 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-silver to-white">
                        JadiBisa Corp — Digital Learning Management System (LMS)
                    </h3>
                    
                    <p class="text-slate-400 font-light leading-relaxed">
                        <span class="text-slate-300 font-medium">Deskripsi:</span> Platform LMS interaktif berskala produksi yang dirancang untuk efisiensi pembelajaran siswa.
                    </p>
                    
                    <p class="text-slate-400 font-light leading-relaxed">
                        <span class="text-cyan-400 font-medium">Fitur Utama:</span> Autentikasi pengguna yang dioptimalkan untuk akses langsung tanpa hambatan wajib, retensi data persisten, arsitektur database relasional, dan real-time student ranking system.
                    </p>

                    <div class="flex flex-wrap gap-2 pt-4">
                        @php
                            $tags = ['Next.js', 'Supabase', 'PHP', 'JavaScript'];
                        @endphp
                        @foreach($tags as $tag)
                            <span class="px-3 py-1 text-xs rounded-md bg-purple-500/10 text-purple-300 border border-purple-500/20">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
