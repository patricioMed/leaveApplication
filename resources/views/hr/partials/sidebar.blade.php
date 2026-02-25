<aside class="hr-sidebar hidden min-h-[calc(100vh-4rem)] bg-gradient-to-b from-[#1c2a5c] to-[#17254f] p-4 text-white lg:block">
    <div class="text-center font-semibold text-white transition-all duration-200" :class="sidebarCollapsed ? 'mb-2 text-xs tracking-normal' : 'mb-3 text-lg tracking-wide'">Welcome</div>
    <div class="mb-4 flex items-center" :class="sidebarCollapsed ? 'justify-center' : 'justify-between'">
        <div x-show="!sidebarCollapsed" class="px-2 text-xs uppercase tracking-wider text-white/70">Menu</div>
        <button type="button" @click="sidebarCollapsed = !sidebarCollapsed" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-white/20 focus:outline-none focus:ring-0" aria-label="Toggle sidebar">
            <svg class="h-5 w-5 transition-transform duration-300" :class="sidebarCollapsed ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
            </svg>
        </button>
    </div>
    <nav class="space-y-2" aria-label="HR sidebar">
        <a href="{{ route('hr.index') }}" class="flex items-center rounded-xl py-3 text-lg transition @if(request()->routeIs('hr.index')) bg-white/10 shadow-inner @else hover:bg-white/10 @endif focus:outline-none focus:ring-0" :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'" @if(request()->routeIs('hr.index')) aria-current="page" @endif title="Dashboard">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M3 12l9-9 9 9v8a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8z"/></svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Dashboard</span>
        </a>
        <a href="{{ route('hr.leaves') }}" class="flex items-center rounded-xl py-3 text-lg transition @if(request()->routeIs('hr.leaves*')) bg-white/10 shadow-inner @else hover:bg-white/10 @endif focus:outline-none focus:ring-0" :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'" @if(request()->routeIs('hr.leaves*')) aria-current="page" @endif title="Leave Requests">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18v4H3V5zm0 6h10v8H3v-8zm12 0h6v8h-6v-8z"/></svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Leave Requests</span>
        </a>
        <a href="{{ route('categories.index') }}" class="flex items-center rounded-xl py-3 text-lg transition @if(request()->routeIs('categories.*')) bg-white/10 shadow-inner @else hover:bg-white/10 @endif focus:outline-none focus:ring-0" :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'" @if(request()->routeIs('categories.*')) aria-current="page" @endif title="Leave Categories">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h10v2H4v-2z"/></svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Leave Categories</span>
        </a>
        <a href="{{ route('hr.downloads') }}" class="flex items-center rounded-xl py-3 text-lg transition @if(request()->routeIs('hr.downloads')) bg-white/10 shadow-inner @else hover:bg-white/10 @endif focus:outline-none focus:ring-0" :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'" @if(request()->routeIs('hr.downloads')) aria-current="page" @endif title="Download">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M5 20h14v-2H5v2zm7-18l-5.5 5.5h3.5V15h4V7.5H17.5L12 2z"/></svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Download</span>
        </a>
        <a href="{{ route('hr.settings') }}" class="flex items-center rounded-xl py-3 text-lg transition @if(request()->routeIs('hr.settings')) bg-white/10 shadow-inner @else hover:bg-white/10 @endif focus:outline-none focus:ring-0" :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'" @if(request()->routeIs('hr.settings')) aria-current="page" @endif title="Settings">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M19.14 12.94a7.49 7.49 0 000-1.88l2.03-1.58a.5.5 0 00.12-.65l-1.92-3.32a.5.5 0 00-.6-.22l-2.39.96a7.25 7.25 0 00-1.63-.94l-.36-2.54a.5.5 0 00-.5-.42h-3.84a.5.5 0 00-.5.42L8.2 5.31a7.25 7.25 0 00-1.63.94l-2.39-.96a.5.5 0 00-.6.22L1.66 8.83a.5.5 0 00.12.65l2.03 1.58a7.49 7.49 0 000 1.88L1.78 14.52a.5.5 0 00-.12.65l1.92 3.32a.5.5 0 00.6.22l2.39-.96c.5.39 1.05.71 1.63.94l.36 2.54a.5.5 0 00.5.42h3.84a.5.5 0 00.5-.42l.36-2.54c.58-.23 1.13-.55 1.63-.94l2.39.96a.5.5 0 00.6-.22l1.92-3.32a.5.5 0 00-.12-.65l-2.03-1.58zM12 15.5A3.5 3.5 0 1112 8a3.5 3.5 0 010 7.5z"/></svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Settings</span>
        </a>
        <a href="{{ route('hr.help') }}" class="flex items-center rounded-xl py-3 text-lg transition @if(request()->routeIs('hr.help')) bg-white/10 shadow-inner @else hover:bg-white/10 @endif focus:outline-none focus:ring-0" :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'" @if(request()->routeIs('hr.help')) aria-current="page" @endif title="Help & Support">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 100 20 10 10 0 0 0 0-20zm1 15h-2v-2h2v2zm1.07-7.75l-.9.92A2 2 0 0 0 12 12h-1v-1c0-.55.22-1.05.59-1.41l1.2-1.2a1.5 1.5 0 1 0-2.56-1.06H8.5a3.5 3.5 0 1 1 6.57 1.72z"/></svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Help &amp; Support</span>
        </a>
    </nav>
</aside>
