<?php
/**
 * Debug Authentication
 */

require_once __DIR__ . '/bootstrap.php';

Auth::requireAuth();

$user = Auth::user();

echo "<h2>Authentication Debug</h2>";
echo "<pre>";
echo "User ID: " . Auth::id() . "\n";
echo "Username: " . $user['username'] . "\n";
echo "Role ID: " . $user['role_id'] . "\n";
echo "Role Key: " . $user['role_key'] . "\n";
echo "Role Name: " . $user['role_name'] . "\n\n";

echo "Role Constants:\n";
echo "ROLE_ADMIN_MGR = '" . ROLE_ADMIN_MGR . "'\n";
echo "ROLE_GENERAL_ADMIN_MGR = '" . ROLE_GENERAL_ADMIN_MGR . "'\n\n";

echo "Auth Checks:\n";
echo "Auth::isAdminManager() = " . (Auth::isAdminManager() ? 'TRUE' : 'FALSE') . "\n";
echo "Auth::isGeneralAdminManager() = " . (Auth::isGeneralAdminManager() ? 'TRUE' : 'FALSE') . "\n\n";

echo "Condition Check:\n";
echo "(Auth::isAdminManager() || Auth::isGeneralAdminManager()) = " . ((Auth::isAdminManager() || Auth::isGeneralAdminManager()) ? 'TRUE' : 'FALSE') . "\n";

echo "</pre>";
