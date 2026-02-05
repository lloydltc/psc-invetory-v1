<?php $pageTitle = 'System Settings'; ?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">System Settings</h2>
    <p class="text-sm text-gray-600 mt-1">Configure system-wide settings and behaviors</p>
</div>

<form action="<?= Security::url('/settings/update') ?>" method="POST">
    <?= Security::csrfInput() ?>

    <div class="space-y-6">
        <!-- Fuel Coupon Selection Settings -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="border-b pb-3 mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Fuel Coupon Issuance</h3>
                <p class="text-xs text-gray-500 mt-1">Configure how fuel coupons are selected during issue voucher creation</p>
            </div>

            <?php
            $fuelCouponMode = null;
            foreach ($configs as $config) {
                if ($config['config_key'] === 'fuel_coupon_selection_mode') {
                    $fuelCouponMode = $config;
                    break;
                }
            }
            ?>

            <?php if ($fuelCouponMode): ?>
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">Coupon Selection Mode</label>

                    <div class="space-y-3">
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-gray-50 <?= $fuelCouponMode['config_value'] === 'auto' ? 'border-blue-500 bg-blue-50' : 'border-gray-300' ?>">
                            <input type="radio" name="config[fuel_coupon_selection_mode]" value="auto"
                                   <?= $fuelCouponMode['config_value'] === 'auto' ? 'checked' : '' ?>
                                   class="mt-1 h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-900">Automatic Selection</span>
                                <span class="block text-xs text-gray-600 mt-1">
                                    System automatically selects coupons based on the approved quantity. Officers cannot manually choose specific coupons.
                                </span>
                            </div>
                        </label>

                        <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-gray-50 <?= $fuelCouponMode['config_value'] === 'manual' ? 'border-blue-500 bg-blue-50' : 'border-gray-300' ?>">
                            <input type="radio" name="config[fuel_coupon_selection_mode]" value="manual"
                                   <?= $fuelCouponMode['config_value'] === 'manual' ? 'checked' : '' ?>
                                   class="mt-1 h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-900">Manual Selection (Current)</span>
                                <span class="block text-xs text-gray-600 mt-1">
                                    Officers can manually select individual coupons during issuance. Provides flexibility to choose specific coupon numbers.
                                </span>
                            </div>
                        </label>
                    </div>

                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="ml-2 text-xs text-blue-800">
                                <strong>Note:</strong> Automatic selection will select coupons in order by serial number until the required quantity is met. Manual selection allows officers to choose specific coupons (useful for tracking or preference).
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Other General Settings -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="border-b pb-3 mb-4">
                <h3 class="text-lg font-semibold text-gray-800">General Settings</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($configs as $config): ?>
                    <?php if ($config['config_key'] === 'fuel_coupon_selection_mode') continue; // Already displayed above ?>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <?= ucwords(str_replace('_', ' ', $config['config_key'])) ?>
                        </label>
                        <p class="text-xs text-gray-500 mb-2"><?= Security::e($config['description']) ?></p>

                        <?php if ($config['config_type'] === 'boolean'): ?>
                            <select name="config[<?= $config['config_key'] ?>]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <option value="true" <?= strtolower($config['config_value']) === 'true' ? 'selected' : '' ?>>Enabled</option>
                                <option value="false" <?= strtolower($config['config_value']) === 'false' ? 'selected' : '' ?>>Disabled</option>
                            </select>
                        <?php elseif ($config['config_type'] === 'number'): ?>
                            <input type="number" step="0.01" name="config[<?= $config['config_key'] ?>]"
                                   value="<?= Security::e($config['config_value']) ?>"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <?php else: ?>
                            <input type="text" name="config[<?= $config['config_key'] ?>]"
                                   value="<?= Security::e($config['config_value']) ?>"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end space-x-3">
            <a href="<?= Security::url('/dashboard') ?>" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow">
                Save Settings
            </button>
        </div>
    </div>
</form>
