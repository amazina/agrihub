<?php
// Simple test script to verify API endpoints

echo "Testing AgriHub API endpoints...\n";

// Test 1: Home page
echo "Test 1: Home page\n";
$homepage = file_get_contents('http://127.0.0.1:8000');
if ($homepage !== false) {
    echo "✓ Home page accessible\n";
} else {
    echo "✗ Home page not accessible\n";
}

// Test 2: API endpoint for farmers
echo "\nTest 2: Farmers API endpoint\n";
$farmers = file_get_contents('http://127.0.0.1:8000/api/farmers');
if ($farmers !== false) {
    $data = json_decode($farmers, true);
    if (is_array($data)) {
        echo "✓ Farmers API endpoint working, found " . count($data) . " farmers\n";
    } else {
        echo "✗ Farmers API endpoint returned invalid data\n";
    }
} else {
    echo "✗ Farmers API endpoint not accessible\n";
}

echo "\nAll tests completed.\n";
?>