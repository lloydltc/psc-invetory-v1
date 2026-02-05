<?php
/**
 * Issue Voucher Page
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/IssueController.php';

try {
    $controller = new IssueController();

    $action = $_GET['action'] ?? 'index';
    $id = $_GET['id'] ?? null;

    switch ($action) {
        case 'pending':
            $controller->pending();
            break;
        case 'create':
            $controller->create($id);
            break;
        case 'store':
            $controller->store();
            break;
        case 'view':
            $controller->view($id);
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
