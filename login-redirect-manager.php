<?php
/**
 * Plugin Name: Login Redirect Manager
 * Description: Redirect users after login or logout based on role, user ID, or custom rules.
 * Version: 1.0.0
 * Author: Abdus Sattar
 * License: GPL2+
 * Text Domain: login-redirect-manager
 */

if (!defined('ABSPATH')) exit;

define('LRM_PLUGIN_DIR', plugin_dir_path(__FILE__));

require_once LRM_PLUGIN_DIR . 'includes/class-lrm-core.php';
require_once LRM_PLUGIN_DIR . 'admin/class-lrm-admin.php';

add_action('plugins_loaded', ['LRM_Core', 'init']);
