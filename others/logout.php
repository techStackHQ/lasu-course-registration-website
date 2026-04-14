<?php
require_once 'config.php';

// Start the session before destroying it
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Return JSON response
echo json_encode([
    'success' => true,
    'message' => 'Logged out successfully'
]);
?>