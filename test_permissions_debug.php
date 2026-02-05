<?php
/**
 * Debug Permissions
 */

require_once __DIR__ . '/bootstrap.php';

Auth::requireAuth();

echo "<h2>Permissions Debug</h2>";
echo "<pre>";

// Check individual permissions
echo "Individual Permissions:\n";
echo "RBAC::can('user.view') = " . (RBAC::can('user.view') ? 'TRUE' : 'FALSE') . "\n";
echo "RBAC::can('user.create') = " . (RBAC::can('user.create') ? 'TRUE' : 'FALSE') . "\n";
echo "RBAC::can('user.edit') = " . (RBAC::can('user.edit') ? 'TRUE' : 'FALSE') . "\n\n";

// Check the combined condition
echo "Combined Permission Check:\n";
echo "RBAC::canAny(['user.view', 'user.create', 'user.edit']) = " . (RBAC::canAny(['user.view', 'user.create', 'user.edit']) ? 'TRUE' : 'FALSE') . "\n\n";

// Get all permissions for this user's role
$sql = "SELECT p.permission_key, p.permission_name
        FROM role_permissions rp
        JOIN permissions p ON rp.permission_id = p.permission_id
        WHERE rp.role_id = ?
        ORDER BY p.permission_key";
$permissions = Database::fetchAll($sql, [Auth::user()['role_id']]);

echo "All Permissions for General Administration Manager:\n";
foreach ($permissions as $perm) {
    echo "  - " . $perm['permission_key'] . " (" . $perm['permission_name'] . ")\n";
}

echo "</pre>";

echo "<h3>Conclusion:</h3>";
if (RBAC::canAny(['user.view', 'user.create', 'user.edit'])) {
    echo "<p style='color: green;'>✓ You should see the System Administration section in the sidebar.</p>";
} else {
    echo "<p style='color: red;'>✗ You cannot see the System Administration section because you don't have user.view, user.create, or user.edit permissions.</p>";
}
