<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel app
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    echo "=== DEBUG AUTH SYSTEM ===\n\n";
    
    // 1. Tìm user
    $user = User::where('username', '2151060252')->first();
    
    if (!$user) {
        echo "❌ User không tồn tại\n";
        exit;
    }
    
    echo "✅ User found: {$user->username}\n";
    echo "Email: {$user->email}\n";
    echo "Password hash in DB: {$user->password}\n\n";
    
    // 2. Test password
    $inputPassword = '2151060252';
    $storedHash = $user->password;
    
    echo "Testing password: '{$inputPassword}'\n";
    echo "Against hash: {$storedHash}\n\n";
    
    // 3. Check hash format
    if (str_starts_with($storedHash, '$2a$')) {
        echo "✅ Hash format: Bcrypt ($2a$)\n";
    } elseif (str_starts_with($storedHash, '$2y$')) {
        echo "✅ Hash format: Bcrypt ($2y$)\n";
    } else {
        echo "❌ Hash format: Unknown\n";
    }
    
    // 4. Manual hash check
    try {
        $result = Hash::check($inputPassword, $storedHash);
        echo "Hash::check() result: " . ($result ? "✅ PASS" : "❌ FAIL") . "\n";
    } catch (Exception $e) {
        echo "❌ Hash::check() ERROR: " . $e->getMessage() . "\n";
    }
    
    // 5. Test với password_verify
    try {
        $phpResult = password_verify($inputPassword, $storedHash);
        echo "password_verify() result: " . ($phpResult ? "✅ PASS" : "❌ FAIL") . "\n";
    } catch (Exception $e) {
        echo "❌ password_verify() ERROR: " . $e->getMessage() . "\n";
    }
    
    // 6. Check roles
    echo "\n=== ROLES ===\n";
    $roles = $user->roles()->get();
    if ($roles->count() > 0) {
        foreach ($roles as $role) {
            echo "- {$role->name}: {$role->description}\n";
        }
    } else {
        echo "❌ No roles assigned\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
