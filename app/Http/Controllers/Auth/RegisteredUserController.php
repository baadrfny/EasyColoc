<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Invitation;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Check if user was invited and auto-accept invitation
        $invitationToken = session('invitation_token');
        if ($invitationToken) {
            $invitation = Invitation::where('token', $invitationToken)->first();
            
            if ($invitation && $invitation->email === $user->email && $invitation->isValid()) {
                // Accept the invitation
                $invitation->update(['accepted_at' => now()]);
                $invitation->colocation->members()->attach($user->id, ['role' => 'member']);
                
                // Clear invitation session
                session()->forget(['invitation_token', 'invitation_email']);
                
                return redirect(route('dashboard', absolute: false))->with('success', 'Welcome! You have joined ' . $invitation->colocation->name . '!');
            }
        }

        return redirect(route('dashboard', absolute: false));
    }
}
