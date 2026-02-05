<?php
/**
 * Reports Page
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/ReportController.php';

try {
    $controller = new ReportController();

    $action = $_GET['action'] ?? 'index';

    switch ($action) {
        case 'inventory':
            $controller->inventory();
            break;
        case 'stock':
            $controller->stock();
            break;
        case 'usage':
            $controller->usage();
            break;
        default:
            $controller->index();
            break;
    }
} catch (Exception $e) {
    Logger::error('Application error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());

    if ($_SERVER['SERVER_NAME'] === 'localhost' || getenv('APP_ENV') === 'development') {
        echo '<h1>Error</h1>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        Response::serverError('An error occurred. Please try again later.');
    }
}
