<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muhammad Ridwan - Antigravity Portfolio</title>
    <meta name="description" content="Portfolio of Muhammad Ridwan, Data Analyst & Full-Stack Developer.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-300 font-sans antialiased relative overflow-x-hidden">
    <!-- Subtle Background Glows for Antigravity Vibe -->
    <div class="fixed top-[-10%] left-[-10%] w-[40rem] h-[40rem] bg-cyan-500/10 rounded-full blur-[120px] -z-10 pointer-events-none animate-floating"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[40rem] h-[40rem] bg-purple-500/10 rounded-full blur-[120px] -z-10 pointer-events-none" style="animation: floating 6s ease-in-out infinite reverse;"></div>

    <main class="container mx-auto px-6 py-12 md:py-24 max-w-5xl relative z-10">
        {{ $slot }}
    </main>

    <footer class="text-center py-8 text-slate-500 text-sm border-t border-slate-800/50 mt-32 relative z-10">
        &copy; {{ date('Y') }} Muhammad Ridwan. Designed with an Antigravity Philosophy.
    </footer>
</body>
</html>
