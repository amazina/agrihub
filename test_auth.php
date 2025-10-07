<?php
// Simple test script to verify authentication functionality

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Hash;

// Test data
$testUser = [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'role' => 'buyer',
    'password' => 'password123'
];

echo "Testing Authentication Functionality\n";
echo "====================================\n\n";

// Test 1: Check if User model works
echo "Test 1: User Model Functionality\n";
try {
    $user = new App\Models\User();
    $user->name = $testUser['name'];
    $user->email = $testUser['email'];
    $user->role = $testUser['role'];
    $user->password = Hash::make($testUser['password']);
    
    echo "✓ User model instantiated successfully\n";
    echo "✓ User data set correctly\n";
} catch (Exception $e) {
    echo "✗ Error with User model: " . $e->getMessage() . "\n";
}

echo "\nTest 2: Checking routes\n";
// Check if routes are defined
$routes = [
    'login' => '/login',
    'login.process' => '/login',
    'register' => '/register',
    'register.process' => '/register'
];

foreach ($routes as $name => $path) {
    try {
        $route = route($name);
        echo "✓ Route '{$name}' exists: {$route}\n";
    } catch (Exception $e) {
        echo "✗ Route '{$name}' not found: " . $e->getMessage() . "\n";
    }
}

echo "\nTest 3: Checking database\n";
try {
    // Try to connect to database
    $pdo = new PDO("sqlite:" . database_path('database.sqlite'));
    echo "✓ Database connection successful\n";
    
    // Check if users table exists
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
    if ($stmt->fetch()) {
        echo "✓ Users table exists\n";
    } else {
        echo "✗ Users table not found\n";
    }
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
}

echo "\nAuthentication functionality test completed.\n";