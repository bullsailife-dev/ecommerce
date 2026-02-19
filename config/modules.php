<?php

declare(strict_types=1);

return [
    'Core' => ['Auth', 'Users', 'Roles', 'Permissions', 'Tenancy', 'Settings'],
    'Vendor' => ['VendorProfile', 'VendorStaff', 'VendorPlans', 'VendorKYC', 'VendorSettlement'],
    'Catalog' => ['Products', 'Categories', 'Brands', 'Attributes', 'Pricing'],
    'Inventory' => ['Stock', 'Warehouses', 'Batches', 'Sync'],
    'Orders' => ['OnlineOrders', 'POSOrders', 'Returns', 'Invoices', 'Fulfillment'],
    'Payments' => ['Gateways', 'Transactions', 'Refunds', 'Reconciliation'],
    'POS' => ['Terminals', 'Shifts', 'CashManagement', 'Receipts', 'OfflineQueue', 'POSReports'],
    'Shipping' => ['Zones', 'Rates', 'Shipments', 'Tracking'],
    'Customers' => ['Profiles', 'Addresses', 'Loyalty', 'Wallet'],
    'Marketing' => ['Coupons', 'Discounts', 'GiftCards', 'Campaigns'],
    'Reviews' => ['ProductReviews', 'VendorRatings', 'Moderation'],
    'Reports' => ['Sales', 'Inventory', 'Vendor', 'POS'],
    'Support' => ['Tickets', 'Disputes', 'Returns'],
    'System' => ['Notifications', 'AuditLogs', 'Jobs', 'Integrations', 'FeatureFlags'],
];
