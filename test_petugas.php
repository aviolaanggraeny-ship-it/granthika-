<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Testing Petugas Login Flow ===\n";

try {
    // Test apakah route petugas login ada
    $loginUrl = route('petugas.login');
    echo "✅ Petugas login route: $loginUrl\n";
    
    // Test apakah view petugas.auth.login ada
    if (view::exists('petugas.login')) {
        echo "✅ Petugas login view exists\n";
    } else {
        echo "❌ Petugas login view NOT found\n";
    }
    
    // Test apakah PetugasAuthController ada
    if (class_exists('App\Http\Controllers\PetugasAuthController')) {
        echo "✅ PetugasAuthController exists\n";
    } else {
        echo "❌ PetugasAuthController NOT found\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "=== Test Complete ===\n";
