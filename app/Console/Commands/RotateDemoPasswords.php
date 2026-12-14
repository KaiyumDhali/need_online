<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\DemoPasswordHistory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RotateDemoPasswords extends Command
{
    protected $signature = 'app:rotate-demo-passwords';
    protected $description = 'Rotate demo user passwords';

    public function handle()
    {
        $demoUsers = User::where('is_demo', 1)->get();

        foreach ($demoUsers as $user) {

            // New password generate
            $newPassPlain = Str::random(10);
            $newPassHash  = Hash::make($newPassPlain);

            // Old password
            $oldPass = $user->password;

            // Update user table
            $user->update([
                'password' => $newPassHash,
                'demo_expires_at' => now()->addDays(5),
            ]);

         $history = DemoPasswordHistory::where('user_id', $user->id)->first();

DemoPasswordHistory::updateOrCreate(
    ['user_id' => $user->id],
    [
        'old_password'        => $oldPass,
        'old_password_plain'  => $history->new_password ?? null, // previous plain saved here
        'new_password'        => $newPassPlain,
        'changed_at'          => now(),
    ]
);

        }

        Log::info("Demo passwords rotated successfully.");
    }
}
