<?php
// Simple test script to check API responses
echo "Testing API endpoints:\n";

// Test posts endpoint
echo "\n1. Testing /api/posts endpoint:\n";
$response = file_get_contents('http://localhost:8000/api/posts?per_page=2');
$data = json_decode($response, true);

if (isset($data['data'][0])) {
    $post = $data['data'][0];
    echo "✓ Post ID: " . $post['id'] . "\n";
    echo "✓ Title: " . $post['title'] . "\n";
    echo "✓ Author: " . ($post['author'] ?? 'No author') . "\n";
    echo "✓ Views: " . $post['views'] . "\n";
} else {
    echo "✗ No posts found\n";
}

// Test trending endpoint
echo "\n2. Testing /api/trending endpoint:\n";
$response = file_get_contents('http://localhost:8000/api/trending');
$data = json_decode($response, true);

if (isset($data['data'][0])) {
    $post = $data['data'][0];
    echo "✓ Top trending post: " . $post['title'] . "\n";
    echo "✓ Author: " . ($post['author'] ?? 'No author') . "\n";
    echo "✓ Views: " . $post['views'] . "\n";
} else {
    echo "✗ No trending posts found\n";
}

echo "\nTest completed!\n";