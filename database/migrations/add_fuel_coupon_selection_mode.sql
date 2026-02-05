-- =================================================================
-- Add Fuel Coupon Selection Mode Configuration
-- =================================================================
-- This migration adds a new system configuration setting to control
-- whether fuel coupons are auto-selected or manually selected by officers
-- Date: 2026-02-03
-- =================================================================

USE inventory_system;

-- Add new configuration setting
INSERT INTO system_config (config_key, config_value, config_type, description, is_editable)
VALUES ('fuel_coupon_selection_mode', 'manual', 'string', 'Fuel coupon selection mode: auto or manual', TRUE)
ON DUPLICATE KEY UPDATE
    config_value = 'manual',
    config_type = 'string',
    description = 'Fuel coupon selection mode: auto or manual',
    is_editable = TRUE;

-- Verify the configuration was added
SELECT * FROM system_config WHERE config_key = 'fuel_coupon_selection_mode';
