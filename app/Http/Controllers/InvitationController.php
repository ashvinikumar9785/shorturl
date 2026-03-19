<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InvitationController extends Controller
{
    /**
     * Display the invitation creation form.
     * Authorized for SuperAdmin and Admin roles.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        Gate::authorize('invite-users');

        return view('invitations.create');
    }

    /**
     * Process the invitation request and generate a unique invitation token.
     * Logic branches based on whether the inviter is a SuperAdmin or a standard Admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('invite-users');

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            // SuperAdmins are allowed to invite Admins to newly created companies.
            $request->validate([
                'email'        => 'required|email|max:255|unique:users,email',
                'company_name' => 'required|string|max:255',
            ]);

            $role = 'admin';
            $companyId = null;
            $companyName = $request->input('company_name');
            $name = null; // Admin name is separate or set later
        } else {
            // Admins can invite new Admins or Members, but strictly bounded to their existing company.
            $request->validate([
                'name'  => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email',
                'role'  => 'required|in:admin,member',
            ]);

            $role = $request->input('role');
            $companyId = $user->company_id;
            $companyName = null;
            $name = $request->input('name');
        }

        // Persist the invitation boundary with securely randomized tokens.
        $invitation = Invitation::create([
            'name'         => $name,
            'email'        => $request->input('email'),
            'role'         => $role,
            'company_name' => $companyName,
            'company_id'   => $companyId,
            'token'        => Str::random(32),
            'invited_by'   => $user->id,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Invitation successfully created! Registration link: ' . route('invitations.accept', $invitation->token));
    }

    /**
     * Verify the invitation token and display the registration form.
     *
     * @param  string  $token
     * @return \Illuminate\View\View
     */
    public function accept(string $token): View
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        return view('invitations.register', compact('invitation'));
    }

    /**
     * Finalize the registration process for an invited user.
     * Handles dynamic company creation if the user was invited by a SuperAdmin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $token
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        $request->validate([
            'name'     => 'required|string|max:255',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $companyId = $invitation->company_id;

        // If 'company_name' exists on the invitation, this user is establishing a new company.
        if ($invitation->company_name) {
            $company = Company::create(['name' => $invitation->company_name]);
            $companyId = $company->id;
        }

        // Provision the new user entity.
        $user = User::create([
            'name'       => $request->input('name'),
            'email'      => $invitation->email,
            'password'   => Hash::make($request->input('password')),
            'role'       => $invitation->role,
            'company_id' => $companyId,
        ]);

        // Mark the invitation as consumed to prevent replay attacks.
        $invitation->update(['accepted_at' => now()]);

        // Automatically authenticate the newly registered user.
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
