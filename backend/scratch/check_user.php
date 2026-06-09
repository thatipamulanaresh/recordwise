<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'amit.kumar@example.com';
$user = User::where('email', $email)->first();

if ($user) {
    echo "=== User Found ===" . PHP_EOL;
    echo "ID: " . $user->id . PHP_EOL;
    echo "Email: " . $user->email . PHP_EOL;
    echo "Role: " . $user->role . PHP_EOL;
    echo "Active: " . $user->is_active . PHP_EOL;
    echo "Password hash starts with: " . substr($user->password, 0, 10) . PHP_EOL;
    echo "Password 'password' matches: " . (Hash::check('password', $user->password) ? 'YES' : 'NO') . PHP_EOL;
    echo "Password 'Password' matches: " . (Hash::check('Password', $user->password) ? 'YES' : 'NO') . PHP_EOL;
    echo "Password 'password123' matches: " . (Hash::check('password123', $user->password) ? 'YES' : 'NO') . PHP_EOL;
    echo "Password 'Password123' matches: " . (Hash::check('Password123', $user->password) ? 'YES' : 'NO') . PHP_EOL;
    echo "Password '12345678' matches: " . (Hash::check('12345678', $user->password) ? 'YES' : 'NO') . PHP_EOL;
} else {
    echo "=== User NOT Found ===" . PHP_EOL;
    echo "No user with email: " . $email . PHP_EOL;
    echo PHP_EOL . "=== All Users ===" . PHP_EOL;
    $users = User::select('id', 'email', 'role', 'is_active')->get();
    foreach ($users as $u) {
        echo "  ID={$u->id}  Email={$u->email}  Role={$u->role}  Active={$u->is_active}" . PHP_EOL;
    }
}
