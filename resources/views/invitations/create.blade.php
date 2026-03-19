<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Form container matches the design style --}}
            <div class="bg-white border-2 border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-xl font-bold text-gray-900">
                        {{ auth()->user()->isSuperAdmin() ? 'Invite New Client' : 'Invite New Team Member' }}
                    </h3>
                </div>

                <div class="p-8">
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg font-medium text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('invitations.store') }}" class="space-y-6">
                        @csrf
                        
                        {{-- Field: Name (For Admin) or Client Name (For SuperAdmin) --}}
                        @if (auth()->user()->isSuperAdmin())
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Client Name</label>
                                <input type="text" name="company_name" :value="old('company_name')" required placeholder="Enter Company Name" class="block w-full border-2 border-gray-200 rounded-md p-3 focus:border-sky-500 focus:ring-0 transition-colors">
                                <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                            </div>
                        @else
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                                <input type="text" name="name" :value="old('name')" required placeholder="Team Member Name" class="block w-full border-2 border-gray-200 rounded-md p-3 focus:border-sky-500 focus:ring-0 transition-colors">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                        @endif

                        {{-- Field: Email --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" :value="old('email')" required placeholder="e.g. sample@example.com" class="block w-full border-2 border-gray-200 rounded-md p-3 focus:border-sky-500 focus:ring-0 transition-colors">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- Field: Role (For Admin only) --}}
                        @if (!auth()->user()->isSuperAdmin())
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Role</label>
                                <select id="role" name="role" class="block w-full border-2 border-gray-200 rounded-md p-3 bg-white focus:border-sky-500 focus:ring-0 transition-colors cursor-pointer" required>
                                    <option value="member">Member</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-6">
                            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">← Back to Dashboard</a>
                            <button type="submit" style="background-color: #0ea5e9; color: #ffffff !important;" class="px-8 py-3 bg-sky-500 text-white font-extrabold rounded shadow-lg hover:bg-sky-600 transform hover:-translate-y-0.5 active:translate-y-0 transition-all">
                                Send Invitation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
