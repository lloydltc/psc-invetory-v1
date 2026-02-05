<?php
/**
 * Login Page
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/AuthController.php';

try {
    $controller = new AuthController();

    // Handle POST request (login form submission)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->doLogin();
    } else {
        // Show login form
        $controller->login();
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
