<aside class="hidden lg:flex flex-col w-64 min-h-screen bg-slate-900 text-slate-300 shrink-0">

    {{-- Branding --}}
    <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800">
        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
            <span class="text-white font-bold text-xl">S</span>
        </div>

        <div>
            <h1 class="text-white font-bold text-lg">SIMS</h1>
            <p class="text-xs text-slate-400">Student Management</p>
        </div>
    </div>

    {{-- Menu --}}
    <div class="flex-1 px-4 py-6">



        <div class="space-y-2">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                </svg>

                Dashboard
            </a>

            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3 py-3 mb-4">
                Academic Management
            </p>

            {{-- Students --}}
            <a href="{{ route('students.index') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
    {{ request()->routeIs('students.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M10 11a4 4 0 100-8 4 4 0 000 8zm7-7.87a4 4 0 010 7.75" />
                </svg>

                Students
            </a>

            {{-- Subjects --}}
            <a href="{{ route('subjects.index') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('subjects.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
                </svg>

                Subjects
            </a>

            <a href="{{ route('enrollments.index') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition
    {{ request()->routeIs('enrollments.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">

                {{-- Enrollment Icon --}}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12l2 2 4-4" />
                </svg>

                Enrollment
            </a>

        </div>

    </div>

    {{-- Account --}}
    <div class="border-t border-slate-800 p-4">

        <div class="flex items-center gap-3 px-2 mb-4">
            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-sm font-semibold text-white truncate">
                    {{ Auth::user()->name }}
                </p>
                <p class="text-xs text-slate-400">Administrator</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-3 rounded-lg text-sm hover:bg-red-500/10 hover:text-red-400 transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M15 12H3m0 0l4-4m-4 4l4 4m5-12h5a2 2 0 012 2v12a2 2 0 01-2 2h-5" />
                </svg>

                Sign Out
            </button>
        </form>

    </div>

</aside>
