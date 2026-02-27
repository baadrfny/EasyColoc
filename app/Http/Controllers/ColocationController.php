<?php

namespace App\Http\Controllers;

use App\Models\Colocation;
use App\Models\User;
use App\Models\Invitation;
use App\Mail\ColocationInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ColocationController extends Controller
{
    public function index()
    {
        $colocations = Colocation::with('members')->get();
        $myColocation = auth()->user()->ownedColocations()->where('status', 'active')->first();

        return view('dashboard', compact('colocations', 'myColocation'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        // Check if user already owns an active colocation
        $existingActiveColocation = auth()->user()->ownedColocations()
            ->where('status', 'active')
            ->first();

        if ($existingActiveColocation) {
            return redirect()->route('dashboard')->with('error', 'You can only own one active colocation at a time.');
        }

        $colocation = Colocation::create([
            'name' => $request->name,
            'status' => 'active',
        ]);

        // Attach user as owner of the colocation
        $colocation->members()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('dashboard')->with('success', 'Colocation created and you are the first member!');
    }

    public function invite(Request $request, $id)
    {
        $colocation = Colocation::findOrFail($id);

        // Check if user is owner of this colocation
        if (!auth()->user()->isOwnerOf($colocation)) {
            abort(403, 'Only owners can send invitations.');
        }

        $request->validate([
            'email' => 'required|email'
        ]);

        // Check if user is already a member (only if they exist)
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser && $existingUser->isMemberOf($colocation)) {
            return redirect()->back()->with('error', 'This user is already a member of this colocation.');
        }

        // Create invitation token
        $token = Str::random(60);
        $invitation = Invitation::create([
            'email' => $request->email,
            'colocation_id' => $colocation->id,
            'token' => $token,
            'expires_at' => now()->addDays(7),
        ]);

        try {
            // Send email via Mailtrap with token link
            Mail::to($request->email)->send(new ColocationInvitation($colocation, $token));
            
            return redirect()->back()->with('success', 'Invitation sent successfully to ' . $request->email . '!');
        } catch (\Exception $e) {
            \Log::error('Failed to send invitation: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send invitation. Please try again.');
        }
    }

    public function join($id)
    {
        $user = auth()->user();
        $colocation = Colocation::findOrFail($id);

        if ($user->isOwnerOf($colocation)) {
            return redirect()->route('dashboard')->with('error', 'You are the owner of this colocation.');
        }

        
        if ($user->joinedColocations()->exists()) {
            return redirect()->route('dashboard')->with('error', 'You are already in a colocation!');
        }

        $colocation->members()->attach($user->id, ['role' => 'member']);

        return redirect()->route('dashboard')->with('success', 'You joined successfully!');
    }

    public function acceptInvitation($token)
    {
        try {
            $invitation = Invitation::where('token', $token)->firstOrFail();
            
            if (!$invitation->isValid()) {
                return redirect()->route('dashboard')->with('error', 'Invalid or expired invitation.');
            }

            // Check if user exists
            $user = User::where('email', $invitation->email)->first();
            
            if (!$user) {
                // User doesn't exist - redirect to registration with invitation info
                session(['invitation_token' => $token, 'invitation_email' => $invitation->email]);
                return redirect()->route('register')->with('info', 'Please register first to accept the invitation to ' . $invitation->colocation->name);
            }

            // Log in the user automatically if not logged in
            if (!auth()->check()) {
                auth()->login($user);
            }

            // Check if already in a colocation
            if ($user->joinedColocations()->exists()) {
                return redirect()->route('dashboard')->with('error', 'You are already in a colocation!');
            }

            // Mark invitation as accepted
            $invitation->update(['accepted_at' => now()]);
            
            // Add user to colocation as member
            $invitation->colocation->members()->attach($user->id, ['role' => 'member']);

            return redirect()->route('dashboard')->with('success', 'Welcome! You have joined ' . $invitation->colocation->name . '!');
            
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Error accepting invitation: ' . $e->getMessage());
        }
    }
    public function leave($id)
    {
        $user = auth()->user();
        $colocation = Colocation::findOrFail($id);

        // Check if user is a member (not owner)
        if (!$user->isMemberOf($colocation)) {
            return redirect()->route('dashboard')->with('error', 'You are not a member of this colocation.');
        }

        // Remove user from colocation
        $colocation->members()->detach($user->id);

        return redirect()->route('dashboard')->with('success', 'You have left ' . $colocation->name . '!');
    }

    public function removeMember($id, $userId)
    {
        $colocation = Colocation::findOrFail($id);

        if (!auth()->user()->isOwnerOf($colocation)) {
            abort(403);
        }

        $colocation->members()->detach($userId);

        return redirect()->back()->with('success', 'Member removed successfully.');
    }

    public function edit($id)
    {
        $colocation = Colocation::findOrFail($id);

        if (!auth()->user()->isOwnerOf($colocation)) {
            abort(403);
        }

        return view('colocations.edit', compact('colocation'));
    }

    public function update(Request $request, $id)
    {
        $colocation = Colocation::findOrFail($id);

        if (!auth()->user()->isOwnerOf($colocation)) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $colocation->update([
            'name' => $request->name,
        ]);

        return redirect()->route('dashboard')->with('success', 'Updated successfully!');
    }

    public function cancel($id)
    {
        $colocation = Colocation::findOrFail($id);

        if (!auth()->user()->isOwnerOf($colocation)) {
            abort(403);
        }

        $colocation->update(['status' => 'cancelled']);

        return redirect()->route('dashboard')->with('success', 'Colocation cancelled.');
    }
}
