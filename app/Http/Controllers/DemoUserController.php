<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DemoPasswordHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DemoUserController extends Controller
{
    public function history()
    {
        $history = DemoPasswordHistory::with('user')->orderBy('id','ASC')->get();
        return view('demouser.history', compact('history'));
    }

    public function create()
    {
        return view('demouser.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        // Generate password
        $randomPassword = Str::random(10);

        // Create demo user
        $user = User::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'password'        => Hash::make($randomPassword),
            'is_demo'         => 1,
            'demo_expires_at' => now()->addDays(5),
        ]);

        // 🔥 Instead of creating a new row,
        // update existing or create only ONE row per demo user
        DemoPasswordHistory::updateOrCreate(
            ['user_id' => $user->id], // condition
            [
                'old_password' => null,
                'new_password' => $randomPassword,
                'changed_at'   => now(),
            ]
        );

        return back()->with('success', "Demo user created successfully with password: {$randomPassword}");
    }
    public function resetPassword(User $user)
{
    if (!$user->is_demo) {
        return back()->with('error', 'This is not a Admin user.');
    }

    $oldPass = $user->password;
    $newPassPlain = Str::random(10);
    $newPassHash  = Hash::make($newPassPlain);

    // Update user
    $user->update([
        'password' => $newPassHash,
        'demo_expires_at' => now()->addDays(5),
    ]);

    // Update or create password history
    $history = DemoPasswordHistory::where('user_id', $user->id)->first();

    DemoPasswordHistory::updateOrCreate(
        ['user_id' => $user->id],
        [
            'old_password'       => $oldPass,
            'old_password_plain' => $history->new_password ?? null,
            'new_password'       => $newPassPlain,
            'changed_at'         => now(),
        ]
    );

    return back()->with('success', "Password reset successfully. New password: {$newPassPlain}");
}

}
