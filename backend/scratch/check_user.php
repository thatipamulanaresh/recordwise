<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\User;
$user = User::where('email', 'admin@example.com')->first();
if ($user) {
    echo "Found admin user: ID {$user->id}, role {$user->role}, password {$user->password}\n";
} else {
    echo "Admin user not found\n";
}
?>
