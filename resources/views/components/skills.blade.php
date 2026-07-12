<section id="skills" class="py-20 relative z-10">
    <div class="mb-12 text-right md:text-left">
        <h2 class="text-3xl md:text-4xl font-bold text-silver inline-block">Technical & Professional Skills</h2>
        <div class="h-1 w-20 bg-gradient-to-l md:bg-gradient-to-r from-purple-500 to-transparent mt-2 rounded-full ml-auto md:ml-0"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Web Development -->
        <div class="bg-slate-800/20 border border-cyan-900/50 p-8 rounded-3xl backdrop-blur-sm animate-floating hover:border-cyan-500/50 transition-colors duration-300">
            <h3 class="text-2xl font-semibold text-cyan-400 mb-6 flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                Web Development
            </h3>
            <div class="flex flex-wrap gap-3">
                @php
                    $webSkills = ['Next.js & Supabase', 'PHP', 'JavaScript', 'HTML', 'CSS', 'Replit Agent'];
                @endphp
                @foreach($webSkills as $index => $skill)
                    <span class="px-4 py-2 rounded-full bg-slate-900/80 border border-slate-700 text-slate-300 text-sm animate-floating" style="animation-delay: {{ $index * 0.2 }}s">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Data Analysis & Administration -->
        <div class="bg-slate-800/20 border border-purple-900/50 p-8 rounded-3xl backdrop-blur-sm animate-floating hover:border-purple-500/50 transition-colors duration-300" style="animation-delay: 1s;">
            <h3 class="text-2xl font-semibold text-purple-400 mb-6 flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Data Analysis & Admin
            </h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-slate-900/50 border border-slate-800">
                    <h4 class="text-silver font-medium mb-2">Advanced Spreadsheet</h4>
                    <p class="text-sm text-slate-400">Microsoft Excel: XLOOKUP, INDEX-MATCH, Logical Functions</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-900/50 border border-slate-800">
                    <h4 class="text-silver font-medium mb-2">Core Systems</h4>
                    <p class="text-sm text-slate-400">Data Processing, Office Administration</p>
                </div>
            </div>
        </div>

    </div>
</section
