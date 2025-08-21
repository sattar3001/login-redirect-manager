<?php
if (!defined('ABSPATH')) exit;

class LRM_Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    public function add_menu() {
        add_options_page(
            'Login Redirect Manager',
            'Login Redirects',
            'manage_options',
            'login-redirect-manager',
            [$this, 'render_settings_page']
        );
    }
    public function register_settings() {
        // Sanitize role redirects (ensure it's an array of URLs)
        register_setting('lrm_settings', 'lrm_role_redirects', [
            'sanitize_callback' => [$this, 'sanitize_role_redirects'],
        ]);
    
        // Sanitize user redirects (user_id|url per line, stored as plain text, parsed separately)
        register_setting('lrm_settings', 'lrm_user_redirects_text', [
            'type' => 'string',
            'sanitize_callback' => [$this, 'sanitize_user_redirects_text'], // renamed for clarity
            'default' => '',
        ]);
    
        // Sanitize logout redirect URL (ensure it's a valid URL)
        register_setting('lrm_settings', 'lrm_logout_redirect', [
            'sanitize_callback' => 'esc_url_raw',
        ]);
    }
    
    // Sanitize role redirects (role => URL)
    public function sanitize_role_redirects($input) {
        if (!is_array($input)) {
            return [];
        }
    
        $sanitized = [];
        foreach ($input as $role => $url) {
            $sanitized[sanitize_key($role)] = esc_url_raw($url);
        }
    
        return $sanitized;
    }
    
    // Pure sanitization: clean up the raw text input for storage
    public function sanitize_user_redirects_text($input) {
        $lines = explode("\n", $input);
        $cleaned = [];
    
        foreach ($lines as $line) {
            $line = trim($line);
            if (preg_match('/^(\d+)\|(https?:\/\/[^\s]+)$/', $line, $matches)) {
                $cleaned[] = (int)$matches[1] . '|' . esc_url_raw($matches[2]);
            }
        }
    
        return implode("\n", $cleaned);
    }
    
    // Parse sanitized raw text into associative array (user_id => url)
    public function get_parsed_user_redirects() {
        $raw = get_option('lrm_user_redirects_text', '');
        $lines = explode("\n", $raw);
        $parsed = [];
    
        foreach ($lines as $line) {
            if (preg_match('/^(\d+)\|(https?:\/\/[^\s]+)$/', trim($line), $matches)) {
                $parsed[(int)$matches[1]] = esc_url_raw($matches[2]);
            }
        }
    
        return $parsed;
    }
    

    public function render_settings_page() {
        $roles = wp_roles()->roles;
        $role_redirects = get_option('lrm_role_redirects', []);
        $user_redirects_text = get_option('lrm_user_redirects_text', '');
        $logout_redirect = get_option('lrm_logout_redirect', '');

        ?>
        <div class="wrap">
            <h1>Login Redirect Manager</h1>
            <form method="post" action="options.php">
                <?php settings_fields('lrm_settings'); ?>
                <h2>Redirect by Role</h2>
                <table class="form-table">
                    <?php foreach ($roles as $key => $role): ?>
                        <tr>
                            <th scope="row"><?php echo esc_html($role['name']); ?></th>
                            <td>
                                <input type="url" name="lrm_role_redirects[<?php echo esc_attr($key); ?>]"
                                       value="<?php echo esc_attr($role_redirects[$key] ?? ''); ?>"
                                       placeholder="https://example.com/dashboard" size="60" />
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>

                <h2>Redirect by User ID</h2>
                <p>One per line, format: <code>user_id|https://example.com/page</code></p>
                <textarea name="lrm_user_redirects_text" rows="5" cols="100"><?php
                    echo esc_textarea($user_redirects_text);
                ?></textarea>

                <h2>Logout Redirect</h2>
                <input type="url" name="lrm_logout_redirect"
                       value="<?php echo esc_attr($logout_redirect); ?>"
                       placeholder="https://example.com/logout" size="60" />

                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

new LRM_Admin();
