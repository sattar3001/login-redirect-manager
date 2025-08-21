<?php
if (!defined('ABSPATH')) exit;

class LRM_Core {

    public static function init() {
        add_filter('login_redirect', [__CLASS__, 'redirect_after_login'], 10, 3);
        add_filter('logout_redirect', [__CLASS__, 'redirect_after_logout'], 10, 3);
    }

    public static function redirect_after_login($redirect_to, $request, $user) {
        if (!is_a($user, 'WP_User')) return $redirect_to;

        $user_id = $user->ID;
        $role = $user->roles[0] ?? '';

        // User-specific redirect
        $user_redirects = get_option('lrm_user_redirects', []);
        if (!empty($user_redirects[$user_id])) {
            return esc_url_raw($user_redirects[$user_id]);
        }

        // Role-specific redirect
        $role_redirects = get_option('lrm_role_redirects', []);
        if (!empty($role_redirects[$role])) {
            return esc_url_raw($role_redirects[$role]);
        }

        // Default
        return home_url();
    }

    public static function redirect_after_logout($redirect_to, $requested_redirect_to, $user) {
        $logout_redirect = get_option('lrm_logout_redirect', home_url());
        return esc_url_raw($logout_redirect);
    }
}
