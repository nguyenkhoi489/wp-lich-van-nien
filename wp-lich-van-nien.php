<?php
/**
 * Plugin Name: WP Lịch Vạn Niên
 * Plugin URI: 
 * Description: Plugin lịch vạn niên tích hợp âm lịch Việt Nam với giao diện hiện đại
 * Version: 1.0.0
 * Author: Nguyên Khôi
 * Author URI: https://nguyenkhoi.dev
 * License: GPL v2 or later
 * Text Domain: wp-lich-van-nien
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WP_LVN_VERSION', '1.0.0');
define('WP_LVN_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WP_LVN_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once WP_LVN_PLUGIN_DIR . 'includes/lunar-calendar.php';
require_once WP_LVN_PLUGIN_DIR . 'includes/calendar-generator.php';
require_once WP_LVN_PLUGIN_DIR . 'includes/ajax-handlers.php';

/**
 * Main plugin class
 */
class WP_Lich_Van_Nien {
    
    private static $instance = null;
    
    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_shortcode('lich_van_nien', array($this, 'calendar_shortcode'));
    }
    
    /**
     * Initialize plugin
     */
    public function init() {
        load_plugin_textdomain('wp-lich-van-nien', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Lịch Vạn Niên', 'wp-lich-van-nien'),
            __('Lịch Vạn Niên', 'wp-lich-van-nien'),
            'manage_options',
            'wp-lich-van-nien',
            array($this, 'admin_settings_page'),
            'dashicons-calendar-alt',
            30
        );
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('wp_lvn_settings', 'wp_lvn_primary_color');
        register_setting('wp_lvn_settings', 'wp_lvn_accent_color');
        register_setting('wp_lvn_settings', 'wp_lvn_text_color');
        register_setting('wp_lvn_settings', 'wp_lvn_bg_color');
        register_setting('wp_lvn_settings', 'wp_lvn_show_lunar');
        register_setting('wp_lvn_settings', 'wp_lvn_show_special_days');
        register_setting('wp_lvn_settings', 'wp_lvn_show_lucky_hours');
        register_setting('wp_lvn_settings', 'wp_lvn_start_day');
    }
    
    /**
     * Admin settings page
     */
    public function admin_settings_page() {
        require_once WP_LVN_PLUGIN_DIR . 'admin-settings.php';
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_assets() {
        // CSS
        wp_enqueue_style(
            'wp-lvn-calendar-style',
            WP_LVN_PLUGIN_URL . 'assets/css/calendar-style.css',
            array(),
            WP_LVN_VERSION
        );
        
        // Add custom colors from settings
        $custom_css = $this->get_custom_css();
        wp_add_inline_style('wp-lvn-calendar-style', $custom_css);
        
        // JavaScript
        wp_enqueue_script(
            'wp-lvn-calendar-script',
            WP_LVN_PLUGIN_URL . 'assets/js/calendar-script.js',
            array('jquery'),
            WP_LVN_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('wp-lvn-calendar-script', 'wpLvnAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wp_lvn_nonce')
        ));
    }
    
    /**
     * Get custom CSS from settings
     */
    private function get_custom_css() {
        $primary_color = get_option('wp_lvn_primary_color', '#4F46E5');
        $accent_color = get_option('wp_lvn_accent_color', '#EC4899');
        $text_color = get_option('wp_lvn_text_color', '#1F2937');
        $bg_color = get_option('wp_lvn_bg_color', '#FFFFFF');
        
        return "
            :root {
                --lvn-primary-color: {$primary_color};
                --lvn-accent-color: {$accent_color};
                --lvn-text-color: {$text_color};
                --lvn-bg-color: {$bg_color};
            }
        ";
    }
    
    /**
     * Calendar shortcode handler
     */
    public function calendar_shortcode($atts) {
        $atts = shortcode_atts(array(
            'month' => date('n'),
            'year' => date('Y')
        ), $atts);
        
        $generator = new WP_LVN_Calendar_Generator();
        return $generator->generate_calendar($atts['month'], $atts['year']);
    }
}

// Initialize plugin
function wp_lvn_init() {
    return WP_Lich_Van_Nien::get_instance();
}
add_action('plugins_loaded', 'wp_lvn_init');

// Activation hook
register_activation_hook(__FILE__, 'wp_lvn_activate');
function wp_lvn_activate() {
    // Set default options
    add_option('wp_lvn_primary_color', '#4F46E5');
    add_option('wp_lvn_accent_color', '#EC4899');
    add_option('wp_lvn_text_color', '#1F2937');
    add_option('wp_lvn_bg_color', '#FFFFFF');
    add_option('wp_lvn_show_lunar', '1');
    add_option('wp_lvn_show_special_days', '1');
    add_option('wp_lvn_show_lucky_hours', '1');
    add_option('wp_lvn_start_day', '0'); // 0 = Monday, 1 = Sunday
}
