<?php
/**
 * Workflow Management Page
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/WorkflowController.php';

try {
    $controller = new WorkflowController();

    $action = $_GET['action'] ?? 'index';
    $id = $_GET['id'] ?? null;

    switch ($action) {
        case 'configure':
            $controller->configure();
            break;
        case 'createTemplate':
            $controller->createTemplate();
            break;
        case 'deleteTemplate':
            $controller->deleteTemplate($id);
            break;
        case 'viewSteps':
            $controller->viewSteps($id);
            break;
        case 'addStep':
            $controller->addStep($id);
            break;
        case 'deleteStep':
            $controller->deleteStep($id);
            break;
        case 'apiGetSteps':
            $controller->apiGetSteps($id);
            break;
        default:
            $controller->configure();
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
