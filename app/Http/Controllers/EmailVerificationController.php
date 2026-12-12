<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;

class EmailVerificationController extends Controller
{
    public function __invoke(string $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if ($user->hasVerifiedEmail()) {
            return redirect()
                ->route('home', ['auth' => 'login'])
                ->with('status', 'Your email address is already verified.');
        }

        abort_unless($user->markEmailAsVerified(), 500, 'Unable to verify email address.');

        event(new Verified($user));

        return redirect()
            ->route('home', ['auth' => 'login'])
            ->with('status', 'Your email address has been verified.');
    }
}
