<nav class="fixed top-0 inset-x-0 z-30 h-16 bg-slate-950/70 border-b border-slate-800/70 backdrop-blur-xl">
    <div class="max-w-6xl mx-auto h-full px-4 sm:px-6 flex items-center justify-between">
        <a href="{{ route('monitors.index') }}" class="flex items-center gap-2.5 text-slate-200 hover:text-white transition-colors">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 shadow-md shadow-indigo-500/20">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </span>
            <span class="font-semibold tracking-tight">Pulse</span>
        </a>

        <div class="flex items-center gap-1 sm:gap-2">
            <a href="{{ route('monitors.index') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-colors {{ request()->routeIs('monitors.*') ? 'text-white bg-slate-800/60' : '' }}">
                Monitors
            </a>

            <a href="{{ route('settings.index') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-colors {{ request()->routeIs('settings.*') ? 'text-white bg-slate-800/60' : '' }}">
                Settings
            </a>

            <span class="hidden sm:inline-block text-sm text-slate-500 mx-2">·</span>
            <span class="hidden sm:inline-block text-sm text-slate-400">{{ auth()->user()->email }}</span>

            <form id="signout-form" method="POST" action="{{ route('logout') }}" class="ml-2">
                @csrf
            </form>
            <button type="button"
                data-confirm-trigger
                data-form="signout-form"
                data-confirm-title="Sign out?"
                data-confirm-body="You can sign back in any time."
                data-confirm-ok="Sign out"
                class="px-3 py-1.5 rounded-md text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-colors">
                Sign out
            </button>
        </div>
    </div>
</nav>
