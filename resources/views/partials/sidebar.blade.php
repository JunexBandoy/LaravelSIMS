<aside class="hidden md:flex flex-col w-64 min-h-[calc(100vh-4rem)] bg-slate-900 text-slate-300 shrink-0">

    {{-- Sidebar Branding --}}
    <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800">

        <div class="w-11 h-11 bg-indigo-600 rounded-xl flex items-center justify-center">
            <span class="text-white font-bold text-xl">S</span>
        </div>

        <div>
            <h1 class="text-white font-bold text-lg">
                SIMS
            </h1>

            <p class="text-xs text-slate-400">
                Administration
            </p>
        </div>

    </div>

    {{-- Navigation Menu --}}
    <div class="flex-1 px-4 py-6">

        <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold px-3 mb-4">
            Main Menu
        </p>

        <nav class="space-y-2">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
                {{ request()->routeIs('dashboard')
                    ? 'bg-indigo-600 text-white'
                    : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <span class="text-lg">▦</span>
                <span>Dashboard</span>

            </a>

            {{-- Students --}}
            <a href="{{ Route::has('students.index') ? route('students.index') : '#' }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
                {{ request()->routeIs('students.*')
                    ? 'bg-indigo-600 text-white'
                    : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <span class="text-lg">♙</span>
                <span>Students</span>

            </a>

            {{-- Subjects --}}
            <a href="{{ Route::has('subjects.index') ? route('subjects.index') : '#' }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
                {{ request()->routeIs('subjects.*')
                    ? 'bg-indigo-600 text-white'
                    : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <span class="text-lg">▤</span>
                <span>Subjects</span>

            </a>

        </nav>

    </div>

    {{-- Sidebar Footer --}}
    <div class="border-t border-slate-800 p-4">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-slate-400 hover:bg-red-500/10 hover:text-red-400 transition">

                <span class="text-lg">↪</span>
                <span>Sign Out</span>

            </button>

        </form>

    </div>

</aside>