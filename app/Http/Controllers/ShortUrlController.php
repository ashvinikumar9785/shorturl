<?php

namespace App\Http\Controllers;

use App\Models\ShortUrlClick;
use App\Models\ShortUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class ShortUrlController extends Controller
{
    /**
     * Persist a newly generated short URL in the storage.
     * This action enforces role-based constraints, automatically associating
     * the generated URL with the authenticated user and their company.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Enforce authorization leveraging Laravel Gates defined in AppServiceProvider
        Gate::authorize('create-short-urls');

        $request->validate([
            'original_url' => 'required|url|max:2048',
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Implement a robust generation loop to prevent short code collisions.
        // We utilize 6-character random alphanumeric strings, offering over 56 billion combinations.
        do {
            $shortCode = Str::random(6);
        } while (ShortUrl::where('short_code', $shortCode)->exists());

        ShortUrl::create([
            'original_url' => $request->input('original_url'),
            'short_code'   => $shortCode,
            'user_id'      => $user->id,
            'company_id'   => $user->company_id,
        ]);

        return redirect()->route('dashboard')->with('status', 'Short URL successfully provisioned!');
    }

    /**
     * Intercept and redirect a short code to its original destination.
     * Performs a highly optimized lookup for rapid resolution.
     *
     * @param  string  $shortCode
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirect(string $shortCode): RedirectResponse
    {
        $shortUrl = ShortUrl::where('short_code', $shortCode)->firstOrFail();
        
        // Record the click event for analytics
        ShortUrlClick::create([
            'short_url_id' => $shortUrl->id,
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
        ]);

        return redirect()->away($shortUrl->original_url);
    }
}
