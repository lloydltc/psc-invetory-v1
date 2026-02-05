<?php
/**
 * Inventory/Item Management Page
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/ItemController.php';

try {
    $controller = new ItemController();

    $action = $_GET['action'] ?? 'index';
    $id = $_GET['id'] ?? null;

    switch ($action) {
        case 'create':
            $controller->create();
            break;
        case 'store':
            $controller->store();
            break;
        case 'view':
            $controller->view($id);
            break;
        case 'edit':
            $controller->edit($id);
            break;
        case 'update':
            $controller->update($id);
            break;
        case 'delete':
            $controller->delete($id);
            break;
        case 'stockLevels':
            $controller->stockLevels();
            break;
        case 'movements':
            $controller->movements();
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
