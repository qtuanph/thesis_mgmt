<?php
// Test script để debug ChangeRequest insertion

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../bootstrap/app.php';

use App\Models\ChangeRequest;
use App\Models\User;
use App\Models\Project;

try {
    echo "=== TESTING CHANGE REQUEST CREATION ===\n";
    
    // Test basic connection
    $users = User::count();
    echo "Users in database: $users\n";
    
    $projects = Project::count();
    echo "Projects in database: $projects\n";
    
    // Test ChangeRequest model
    $changeRequests = ChangeRequest::count();
    echo "Existing change requests: $changeRequests\n";
    
    // Test create a dummy change request
    $testData = [
        'student_id' => 4, // Assuming student ID 4 exists
        'project_id' => 1, // Assuming project ID 1 exists
        'supervisor_type' => 'supervisor1',
        'old_supervisor_id' => 2,
        'new_supervisor_id' => 3,
        'reason' => 'Test reason for supervisor change request - this is a test with more than 20 characters',
        'status' => 'pending'
    ];
    
    echo "\nAttempting to create test change request...\n";
    echo "Test data: " . json_encode($testData, JSON_PRETTY_PRINT) . "\n";
    
    $changeRequest = ChangeRequest::create($testData);
    
    echo "SUCCESS! Created change request with ID: " . $changeRequest->id . "\n";
    echo "Created at: " . $changeRequest->created_at . "\n";
    
    // Clean up test data
    $changeRequest->delete();
    echo "Test change request deleted successfully.\n";
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
