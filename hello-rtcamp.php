<?php
/**
 * Plugin Name: Hello rtCamp
 * Plugin URI: https://github.com/Tejasguntiwar
 * Description: A simple WordPress plugin created to understand plugin structure and hooks.
 * Version: 1.0
 * Author: Tejas Guntiwar
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct access
}

function hello_rtcamp_admin_notice() {
    echo '<div class="notice notice-success is-dismissible">
        <p>Hello rtCamp! This plugin is active and working.</p>
    </div>';
}

add_action( 'admin_notices', 'hello_rtcamp_admin_notice' );
