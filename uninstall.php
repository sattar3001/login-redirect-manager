<?php
// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('lrm_role_redirects');
delete_option('lrm_user_redirects');
delete_option('lrm_user_redirects_text'); // Raw textarea input
delete_option('lrm_logout_redirect');
