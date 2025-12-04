<?php
/**
 * AJAX Handlers for calendar interactions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Load calendar (combined view)
add_action('wp_ajax_lvn_load_calendar', 'lvn_ajax_load_calendar');
add_action('wp_ajax_nopriv_lvn_load_calendar', 'lvn_ajax_load_calendar');

function lvn_ajax_load_calendar() {
    check_ajax_referer('wp_lvn_nonce', 'nonce');
    
    $day = isset($_POST['day']) ? intval($_POST['day']) : date('j');
    $month = isset($_POST['month']) ? intval($_POST['month']) : date('n');
    $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
    
    $generator = new WP_LVN_Calendar_Generator();
    $calendar_html = $generator->generate_calendar($month, $year, $day);
    
    wp_send_json_success(array(
        'html' => $calendar_html
    ));
}

// Get day details
add_action('wp_ajax_lvn_get_day_details', 'lvn_ajax_get_day_details');
add_action('wp_ajax_nopriv_lvn_get_day_details', 'lvn_ajax_get_day_details');

function lvn_ajax_get_day_details() {
    check_ajax_referer('wp_lvn_nonce', 'nonce');
    
    $day = isset($_POST['day']) ? intval($_POST['day']) : 1;
    $month = isset($_POST['month']) ? intval($_POST['month']) : date('n');
    $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
    
    // Get lunar date
    $lunar = WP_LVN_Lunar_Calendar::solar_to_lunar($day, $month, $year);
    
    // Get Can Chi for year
    $year_can_chi = WP_LVN_Lunar_Calendar::get_can_chi($lunar['year']);
    
    // Get Can Chi for day
    $jd = WP_LVN_Lunar_Calendar::jd_from_date($day, $month, $year);
    $day_can_chi = WP_LVN_Lunar_Calendar::get_day_can_chi($jd);
    
    // Get special day
    $special_day = WP_LVN_Lunar_Calendar::get_special_day($lunar['day'], $lunar['month']);
    
    // Get auspicious hours
    $auspicious_hours = WP_LVN_Lunar_Calendar::get_auspicious_hours($jd);
    $formatted_hours = WP_LVN_Lunar_Calendar::format_auspicious_hours($auspicious_hours);
    
    $response = array(
        'solar' => array(
            'day' => $day,
            'month' => $month,
            'year' => $year,
            'formatted' => sprintf('%02d/%02d/%04d', $day, $month, $year)
        ),
        'lunar' => array(
            'day' => $lunar['day'],
            'month' => $lunar['month'],
            'year' => $lunar['year'],
            'leap' => $lunar['leap'],
            'formatted' => sprintf('Ngày %d tháng %d năm %s', $lunar['day'], $lunar['month'], $year_can_chi)
        ),
        'can_chi' => array(
            'year' => $year_can_chi,
            'day' => $day_can_chi
        ),
        'special_day' => $special_day,
        'auspicious_hours' => $formatted_hours
    );
    
    wp_send_json_success($response);
}

// Load specific day view
add_action('wp_ajax_lvn_load_day', 'lvn_ajax_load_day');
add_action('wp_ajax_nopriv_lvn_load_day', 'lvn_ajax_load_day');

function lvn_ajax_load_day() {
    check_ajax_referer('wp_lvn_nonce', 'nonce');
    
    $day = isset($_POST['day']) ? intval($_POST['day']) : date('j');
    $month = isset($_POST['month']) ? intval($_POST['month']) : date('n');
    $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
    
    $generator = new WP_LVN_Calendar_Generator();
    $calendar_html = $generator->generate_calendar($month, $year, $day);
    
    wp_send_json_success(array(
        'html' => $calendar_html
    ));
}

// Load only month grid (for month navigation)
add_action('wp_ajax_lvn_load_month_grid', 'lvn_ajax_load_month_grid');
add_action('wp_ajax_nopriv_lvn_load_month_grid', 'lvn_ajax_load_month_grid');

function lvn_ajax_load_month_grid() {
    check_ajax_referer('wp_lvn_nonce', 'nonce');
    
    $month = isset($_POST['month']) ? intval($_POST['month']) : date('n');
    $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
    
    $generator = new WP_LVN_Calendar_Generator();
    $grid_html = $generator->generate_month_grid_only($month, $year);
    
    wp_send_json_success(array(
        'html' => $grid_html
    ));
}
