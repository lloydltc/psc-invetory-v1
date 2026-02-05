<?php
/**
 * SystemConfigController
 * Manages system-wide configuration settings
 */
require_once __DIR__ . '/../models/SystemConfig.php';

class SystemConfigController
{
    public function index()
    {
        Auth::requireAuth();
        // Only Admin Manager or General Admin Manager can access system settings
        if (!Auth::isAdminManager() && !Auth::isGeneralAdminManager()) {
            Session::flash('error', 'Access denied. Only Administration Managers can access system settings.');
            Response::redirect('/dashboard');
        }

        $configs = SystemConfig::getEditable();

        Response::view('settings/index', [
            'configs' => $configs
        ]);
    }

    public function update()
    {
        Auth::requireAuth();
        Security::checkCsrfToken();

        // Only Admin Manager or General Admin Manager can update system settings
        if (!Auth::isAdminManager() && !Auth::isGeneralAdminManager()) {
            Session::flash('error', 'Access denied. Only Administration Managers can modify system settings.');
            Response::redirect('/dashboard');
        }

        $configs = $_POST['config'] ?? [];

        try {
            foreach ($configs as $key => $value) {
                $config = SystemConfig::first(['config_key' => $key]);
                if ($config && $config['is_editable']) {
                    SystemConfig::set($key, $value);
                }
            }

            Session::flash('success', 'System settings updated successfully');
            Response::redirect('/settings');
        } catch (Exception $e) {
            Logger::error('Failed to update system config: ' . $e->getMessage());
            Session::flash('error', 'Failed to update settings: ' . $e->getMessage());
            Response::back();
        }
    }
}
