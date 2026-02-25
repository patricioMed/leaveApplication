<x-app-layout>
    <div class="hr-shell min-h-[calc(100vh-4rem)] bg-[#f4f5f9]" x-data="{ sidebarCollapsed: false }">
        <div class="grid min-h-[calc(100vh-4rem)] grid-cols-1 lg:grid-cols-[280px_minmax(0,1fr)] lg:transition-[grid-template-columns] lg:duration-200 lg:ease-out" :class="sidebarCollapsed ? 'lg:grid-cols-[88px_minmax(0,1fr)]' : 'lg:grid-cols-[280px_minmax(0,1fr)]'">
            @include('hr.partials.sidebar')

            <section class="space-y-6 p-4 sm:p-6 lg:p-8">
                @if (session('status'))
                    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif

                <div>
                    <h1 class="text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">HR Settings</h1>
                    <p class="mt-2 text-lg text-slate-700">Manage user credits and signatories for leave processing.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="#credit-management" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#7a4bff] to-[#2f80ed] px-5 py-3 text-lg font-semibold text-white shadow-md transition hover:brightness-95">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 6v5h4v2h-6V8h2z"/></svg>
                        Credit Management
                    </a>
                    <a href="#signatories" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-lg font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm-7 9a7 7 0 1114 0H5z"/></svg>
                        Signatories
                    </a>
                </div>

                <article id="credit-management" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-semibold text-slate-900">Credit Management</h2>
                            <p class="text-sm text-slate-600">Name, position, salary, division, and credits.</p>
                        </div>
                        <form method="GET" action="{{ route('hr.settings') }}" class="w-full sm:w-80">
                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Search name, email, position, division..."
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                            />
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50 text-slate-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Position</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Salary</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Division</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Credits</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($users as $user)
                                    @php
                                        $vl = (float)($user->credits->vl_total ?? 0);
                                        $sl = (float)($user->credits->sl_total ?? 0);
                                        $credits = (float)($user->credits->credits_total ?? ($vl + $sl));
                                    @endphp
                                    <tr class="hover:bg-slate-50" x-data="{ openEdit:false }">
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-slate-900">{{ $user->display_name }}</div>
                                            <div class="text-xs text-slate-500">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-slate-700">{{ $user->position ?: '-' }}</td>
                                        <td class="px-4 py-3 text-slate-700">{{ isset($user->salary) && $user->salary !== null ? 'P'.$user->salary : '-' }}</td>
                                        <td class="px-4 py-3 text-slate-700">{{ $user->province_office ?: '-' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                {{ number_format($credits, 3) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right align-top">
                                            <button type="button" @click="openEdit = !openEdit" class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-indigo-700">
                                                Edit
                                            </button>
                                            <form x-show="openEdit" x-cloak method="POST" action="{{ route('hr.settings.credits.update', $user) }}" class="mt-2 grid w-80 grid-cols-1 gap-2 rounded-lg border border-slate-200 bg-white p-3 text-left shadow-md">
                                                @csrf
                                                <input type="hidden" name="q" value="{{ request('q') }}">
                                                <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Name" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                                <input type="text" name="position" value="{{ old('position', $user->position) }}" placeholder="Position" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                                <input type="number" step="0.01" min="0" name="salary" value="{{ old('salary', $user->salary ?? '') }}" placeholder="Salary" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                                <input type="text" name="division" value="{{ old('division', $user->province_office) }}" placeholder="Division" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                                <input type="number" step="0.001" min="0" name="credits" value="{{ old('credits', $credits) }}" placeholder="Credits" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                                <div class="flex justify-end gap-2">
                                                    <button type="button" @click="openEdit=false" class="inline-flex items-center rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Cancel</button>
                                                    <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-emerald-700">Save</button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </article>

                <article id="signatories" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-2xl font-semibold text-slate-900">Signatories</h2>
                        <p class="text-sm text-slate-600">Current personnel used as signatories in the leave workflow.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @forelse($signatories as $person)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4" x-data="{ openEdit:false }">
                                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ strtoupper($person->role) }}</div>
                                <div class="mt-1 text-lg font-semibold text-slate-900">{{ $person->display_name }}</div>
                                <div class="text-sm text-slate-700">{{ $person->position ?: '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $person->email }}</div>
                                <div class="mt-3">
                                    <button type="button" @click="openEdit = !openEdit" class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-indigo-700">Edit</button>
                                </div>
                                <form x-show="openEdit" x-cloak method="POST" action="{{ route('hr.settings.signatory.update', $person) }}" class="mt-3 grid grid-cols-1 gap-2">
                                    @csrf
                                    <input type="text" name="name" value="{{ old('name', $person->name) }}" placeholder="Name" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                    <input type="text" name="position" value="{{ old('position', $person->position) }}" placeholder="Position" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                    <input type="text" name="division" value="{{ old('division', $person->province_office) }}" placeholder="Division" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                    <div>
                                        <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-emerald-700">Save</button>
                                    </div>
                                </form>
                            </div>
                        @empty
                            <div class="rounded-xl border border-slate-200 p-6 text-sm text-slate-500">No signatories configured.</div>
                        @endforelse
                    </div>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>
