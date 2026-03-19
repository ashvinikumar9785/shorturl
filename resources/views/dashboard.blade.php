<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- 1. Feedback Alerts --}}
            @if (session('status'))
                <div class="p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- 2. Role-Specific Top Action Section (Invite New User/Client) --}}
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                {{-- Placeholder for role-specific modals --}}
            @endif

            {{-- 3. Super Admin Specific Section: CLIENTS --}}
            @if(auth()->user()->isSuperAdmin())
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">Clients</h3>
                        <a href="{{ route('invitations.create') }}" style="background-color: #0ea5e9; color: #ffffff !important; display: inline-block; padding: 0.5rem 1.5rem; text-decoration: none;" class="px-6 py-2 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded shadow-md transition-all">
                            Invite Client
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Client Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Users</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total Generated URLs</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total URL Hits</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($clients as $client)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 border-r border-gray-100">{{ $client->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center border-r border-gray-100">{{ $client->users_count }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center border-r border-gray-100">{{ $client->urls_count }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center">{{ $client->hits_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- 4. Client Admin Specific Section: TEAM MEMBERS --}}
            @if(auth()->user()->isAdmin())
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">Team Members</h3>
                        <a href="{{ route('invitations.create') }}" style="background-color: #0ea5e9; color: #ffffff !important; display: inline-block; padding: 0.5rem 1.5rem; text-decoration: none;" class="px-6 py-2 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded shadow-md transition-all">
                            Invite Team Member
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total Generated URLs</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total URL Hits</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($team as $member)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 border-r border-gray-100">{{ $member->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 border-r border-gray-100">{{ $member->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 border-r border-gray-100">
                                            <span class="px-2 py-1 bg-gray-100 rounded text-xs uppercase font-bold text-gray-500">{{ $member->role }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center border-r border-gray-100">{{ $member->urls_count }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center">{{ $member->hits_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- 5. All Roles: GENERATED SHORT URLs --}}
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between flex-wrap gap-4">
                    <h3 class="text-xl font-bold text-gray-900">Generated Short URLs</h3>
                    <div class="flex items-center gap-3">
                        @can('create-short-urls')
                            <button onclick="document.getElementById('create-url-modal').classList.remove('hidden')" style="background-color: #0ea5e9; color: #ffffff !important; display: inline-block; padding: 0.5rem 1.5rem;" class="px-6 py-2 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded shadow-md transition-all">
                                Generate URL
                            </button>
                        @endcan
                        
                        {{-- Professional Date Range Selector with Calendar Support --}}
                        <div class="flex items-center gap-4 bg-gray-50 border-2 border-gray-200 rounded-md px-4 py-2 shadow-inner">
                            <div class="flex flex-col">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Start Date</label>
                                <input type="date" class="border border-gray-300 rounded px-2 py-1 text-xs font-bold text-gray-700 focus:border-sky-500 focus:ring-0 cursor-pointer bg-white" value="{{ date('Y-m-01') }}">
                            </div>
                            <div class="flex flex-col">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">End Date</label>
                                <input type="date" class="border border-gray-300 rounded px-2 py-1 text-xs font-bold text-gray-700 focus:border-sky-500 focus:ring-0 cursor-pointer bg-white" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        {{-- Download Button Removed as per User Request --}}
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Short URL</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Long URL</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Hits</th>
                                @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        {{ auth()->user()->isSuperAdmin() ? 'Company' : 'Creator' }}
                                    </th>
                                @endif
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Created At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($urls as $url)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-sky-600 border-r border-gray-100">
                                        <a href="{{ url('/' . $url->short_code) }}" target="_blank" class="hover:underline italic">{{ url('/' . $url->short_code) }}</a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate border-r border-gray-100" title="{{ $url->original_url }}">
                                        {{ $url->original_url }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold text-center border-r border-gray-100">
                                        {{ $url->clicks_count }}
                                    </td>
                                    @if (auth()->user()->isSuperAdmin())
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 border-r border-gray-100">
                                            {{ $url->company->name ?? 'N/A' }}
                                        </td>
                                    @elseif (auth()->user()->isAdmin())
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 border-r border-gray-100">
                                            {{ $url->user->name ?? 'N/A' }}
                                        </td>
                                    @endif
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $url->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 font-semibold italic">No short URLs generated yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 6. Generate Short URL Modal --}}
            <div id="create-url-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                <div class="bg-white border-2 border-gray-300 rounded-lg shadow-2xl max-w-xl w-full">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-lg">
                        <h3 class="text-xl font-bold text-gray-900">Generate Short URL</h3>
                        <button onclick="document.getElementById('create-url-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('urls.store') }}" class="p-8">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Long URL</label>
                                <input type="url" name="original_url" required class="block w-full border-2 border-gray-200 rounded-md p-3 focus:border-sky-500 focus:ring-0 transition-colors" placeholder="e.g. https://long-example.com/very/long/path/here">
                                <p class="mt-2 text-xs text-gray-400 italic font-medium tracking-tight">Enter the full destination address to generate a secure short code.</p>
                            </div>
                            <div class="flex justify-end gap-3 pt-4">
                                <button type="button" onclick="document.getElementById('create-url-modal').classList.add('hidden')" class="px-6 py-2 bg-gray-100 text-gray-600 font-bold rounded hover:bg-gray-200 transition-all">Cancel</button>
                                <button type="submit" style="background-color: #0ea5e9; color: #ffffff !important;" class="px-8 py-2 bg-sky-500 text-white font-extrabold rounded shadow-lg hover:bg-sky-600 transform hover:-translate-y-0.5 active:translate-y-0 transition-all">Generate</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
