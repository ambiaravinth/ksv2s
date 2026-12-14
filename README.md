# ksv2s
Kavin Kumar's Veetu Samayal 

## User roles and permissions

Public registrations are assigned the `normal` role. The built-in `superadmin`, `admin`, and `normal` roles have editable permissions; admins and superadmins can also create custom roles and permissions from the admin workspace. Permissions control access to the dashboard, user management, roles, permissions, products, orders, stock, and website sections. A custom permission only grants access to a feature when that feature checks its key.

Custom roles receive the admin dashboard as their workspace landing page; access to other admin sections still requires the corresponding permission. The built-in `normal` role remains public-only and cannot access admin permissions or purchase-management pages.

Users with the `stocks.manage` permission can add, edit, and remove raw-material stock records in **Admin → Stocks**. The **Update stock** dialog lets them search all materials, review the current quantity, and save a new one. Reorder status is calculated from each material's on-hand quantity and reorder level; quantities are maintained manually and are not automatically deducted when orders are placed.

Admins can edit and deactivate normal users and admins. Only superadmins can manage superadmin accounts or their permissions. User removal is reversible deactivation; built-in roles and permissions cannot be deleted, and the last superadmin's core access is protected.

Run `php artisan migrate` before creating accounts so the role column is available. To establish the initial superadmin, register and verify that account, set `SUPERADMIN_EMAIL` in `.env` to its email, then run:

```sh
php artisan config:clear
php artisan db:seed --class=PromoteConfiguredSuperadminSeeder
```

## Apache hosting

The recommended setup is to point the domain's document root to the project's `public` directory and keep the Laravel application files outside the web root. If the project is installed directly in the domain's web root and the document root cannot be changed, the root front controller and `.htaccess` keep URLs clean, serve uploaded images from Laravel's public storage, and block direct requests to application files. The host must allow `.htaccess` overrides and have `mod_rewrite` enabled. Set `APP_DEBUG=false` in production.

## Cashfree checkout

After migrations are applied, a superadmin can configure Cashfree from **Admin → Website management → Cashfree payments**. Set the environment to Sandbox while testing, enter the App ID and Secret Key, and enable checkout. Saved credentials are encrypted with Laravel's `APP_KEY`; leave the credential fields blank when changing the environment or enabled state to keep the current keys. Only superadmins can view or update this payment configuration.

For production, set `APP_URL` to the public HTTPS storefront URL, switch the Cashfree environment to Production, and configure the Cashfree payment webhook to send events to `https://your-store.example/payments/cashfree/webhook`. Keep `APP_DEBUG=false` and back up `APP_KEY`; changing it makes previously encrypted gateway credentials unreadable. Orders are recorded before payment, become confirmed only after Cashfree verification, and can be tracked by customers from **My orders**.
