<?php
/**
 * Requests Page
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/RequestController.php';

try {
    $controller = new RequestController();

    // Get action from query string, default to 'index'
    $action = $_GET['action'] ?? 'index';
    $id = $_GET['id'] ?? null;

    // Call appropriate method
    switch ($action) {
        case 'own':
            $controller->own();
            break;
        case 'pending':
            $controller->pending();
            break;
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
        case 'delete':
            $controller->delete($id);
            break;
        case 'submit':
            $controller->submit($id);
            break;
        case 'approve':
            $controller->approve($id);
            break;
        case 'reject':
            $controller->reject($id);
            break;
        case 'override':
            $controller->override($id);
            break;
        case 'updateItem':
            $controller->updateItem($id);
            break;
        case 'removeItem':
            $controller->removeItem($id);
            break;
        default:
            $controller->index();
            break;
    }
} catch (Exception $e) {
    Logger::error('Application error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());

    // Check if this is an AJAX/JSON request
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    $isJsonRequest = isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false;

    if ($isAjax || $isJsonRequest || in_array($action, ['updateItem', 'removeItem'])) {
        // Return JSON error for AJAX requests
        Response::json([
            'success' => false,
            'message' => ($_SERVER['SERVER_NAME'] === 'localhost' || getenv('APP_ENV') === 'development')
                ? $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine()
                : 'An error occurred. Please try again later.'
        ], 500);
    } elseif ($_SERVER['SERVER_NAME'] === 'localhost' || getenv('APP_ENV') === 'development') {
        echo '<h1>Error</h1>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        Response::serverError('An error occurred. Please try again later.');
    }
}
