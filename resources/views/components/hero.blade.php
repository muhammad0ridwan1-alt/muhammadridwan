<section id="hero" class="min-h-[80vh] flex flex-col md:flex-row items-center justify-between gap-12 py-20 relative">
    <!-- Text Content -->
    <div class="flex-1 space-y-6 z-10">
        <h1 class="text-5xl md:text-7xl font-bold tracking-tight">
            Hi, I'm <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500 animate-floating inline-block mt-2">
                Muhammad Ridwan.
            </span>
        </h1>
        <p class="text-xl md:text-2xl text-slate-400 font-light leading-relaxed max-w-2xl">
            Data Analyst & Full-Stack Developer. <br class="hidden md:block"> 
            Crafting efficient data systems and building modern web applications.
        </p>
        <div class="flex flex-wrap gap-4 pt-4">
            <a href="#projects" class="px-8 py-3 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/50 hover:bg-cyan-500/20 glow-cyan transition-all duration-300 backdrop-blur-sm animate-floating">
                [ View My Projects ]
            </a>
            <a href="{{ asset('cv.pdf') }}" target="_blank" class="px-8 py-3 rounded-full bg-purple-500/10 text-purple-400 border border-purple-500/50 hover:bg-purple-500/20 glow-purple transition-all duration-300 backdrop-blur-sm animate-floating" style="animation-delay: 0.5s;">
                [ Download CV ]
            </a>
        </div>
    </div>

    <!-- Futuristic Visual / Antigravity Element -->
    <div class="flex-1 flex justify-center items-center relative h-64 md:h-auto z-10 w-full animate-floating" style="animation-delay: 1s;">
        <!-- Profile Image with Antigravity Glow -->
        <div class="w-56 h-56 md:w-80 md:h-80 rounded-full bg-gradient-to-tr from-cyan-500 to-purple-600 p-[3px] glow-cyan-hover transition-shadow duration-500 relative z-20">
            <div class="w-full h-full rounded-full overflow-hidden bg-slate-900">
                <img src="{{ asset('images/profile.jpg') }}" alt="Muhammad Ridwan" class="w-full h-full object-cover object-center opacity-90 hover:opacity-100 transition-opacity duration-300">
            </div>
        </div>
        <!-- Orbiting elements to enhance antigravity feel -->
        <div class="absolute w-72 h-72 md:w-[26rem] md:h-[26rem] border border-cyan-500/30 rounded-full animate-[spin_10s_linear_infinite] opacity-50 z-10"></div>
        <div class="absolute w-80 h-80 md:w-[30rem] md:h-[30rem] border border-purple-500/30 rounded-full animate-[spin_15s_linear_infinite_reverse] opacity-50 z-10"></div>
    </div>
</section>
