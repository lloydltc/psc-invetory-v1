<?php
/**
 * Bootstrap File
 *
 * Common initialization for all route files
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration and constants
require_once __DIR__ . '/config/constants.php';

// Load core classes
require_once __DIR__ . '/core/Logger.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Security.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/RBAC.php';

// Load models
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Role.php';
require_once __DIR__ . '/models/Permission.php';
require_once __DIR__ . '/models/Department.php';
require_once __DIR__ . '/models/Item.php';
require_once __DIR__ . '/models/ItemCategory.php';
require_once __DIR__ . '/models/UnitOfMeasure.php';
require_once __DIR__ . '/models/Store.php';
require_once __DIR__ . '/models/Supplier.php';
require_once __DIR__ . '/models/StockLevel.php';
require_once __DIR__ . '/models/StockMovement.php';
require_once __DIR__ . '/models/GoodsReceivedVoucher.php';
require_once __DIR__ . '/models/GRVItem.php';
require_once __DIR__ . '/models/WorkflowTemplate.php';
require_once __DIR__ . '/models/WorkflowStep.php';
require_once __DIR__ . '/models/WorkflowInstance.php';
require_once __DIR__ . '/models/WorkflowStepInstance.php';
require_once __DIR__ . '/models/Request.php';
require_once __DIR__ . '/models/RequestItem.php';
require_once __DIR__ . '/models/IssueVoucher.php';
require_once __DIR__ . '/models/IssueVoucherItem.php';
require_once __DIR__ . '/models/Vehicle.php';
require_once __DIR__ . '/models/FuelCoupon.php';
require_once __DIR__ . '/models/SystemConfig.php';

// Start session
Session::start();
