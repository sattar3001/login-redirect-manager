=== Login Redirect Manager ===
Contributors: sattar3001
Tags: login redirect, user redirect, logout redirect, role-based redirect, admin redirect
Requires at least: 5.4
Tested up to: 6.8
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Redirect users after login or logout based on their role, user ID, or a global fallback rule. Clean, simple, and effective.

== Description ==

**Login Redirect Manager** lets you define where users are redirected after logging in or out. No more editing functions.php or installing bloated membership plugins — set smart, role-based or user-specific redirects directly from the admin dashboard.

**Features:**
- 🔁 Redirect by user role (e.g., editors to dashboard, subscribers to a welcome page).
- 👤 Redirect specific users by ID.
- 🚪 Set a logout redirect destination.
- ✅ Works with default WordPress login system.
- 🛡️ Lightweight, secure, and GDPR-safe — no tracking or cookies.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/login-redirect-manager` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the "Plugins" screen in WordPress.
3. Go to **Settings → Login Redirects** to configure your redirect rules.

== Frequently Asked Questions ==

= Does this work with WooCommerce? =
Yes, WooCommerce users are just WordPress users with a `customer` role. You can create redirects for that role.

= Can I redirect to external URLs? =
Yes, any valid absolute URL is allowed, including other domains.

= Does it support multisite? =
Not yet. Support for WordPress Multisite is planned for a future release.

= What happens if no redirect is set? =
The user will be redirected to the homepage by default.

== Screenshots ==

1. Role-based redirect settings.
2. User ID redirect management.
3. Logout redirect option.

== Changelog ==

= 1.0.0 =
* Initial release
* Redirect by user ID, role, and logout
* Admin settings page under Settings → Login Redirects

== Upgrade Notice ==

= 1.0.0 =
First release. Stable and tested with WordPress 6.8.

== Roadmap ==
- Export/import redirect rules (JSON)
- Conditional redirects (first login, referrer, etc.)
- WP-CLI integration
- Multisite support

== Credits ==

Developed by Your Name. Inspired by common login redirect needs across client projects.

== License ==

This plugin is licensed under the GPLv2 or later.
