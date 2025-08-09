<?php
/**
 * Plugin Name: Student Management System
 * Plugin URI: https://example.com/student-management-system
 * Description: A colorful student management system for handling up to 10,000 students, with registration, course management, and result checking capabilities.
 * Version: 6.8.1
 * Author: AI Developer
 * Author URI: https://example.com
 * Text Domain: student-management-system
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Currently plugin version.
 */
define('STUDENT_MANAGEMENT_SYSTEM_VERSION', '6.8.1');
define('STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('STUDENT_MANAGEMENT_SYSTEM_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * The code that runs during plugin activation.
 */
function activate_student_management_system() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-student-management-system-activator.php';
    Student_Management_System_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_student_management_system() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-student-management-system-deactivator.php';
    Student_Management_System_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_student_management_system');
register_deactivation_hook(__FILE__, 'deactivate_student_management_system');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-student-management-system.php';

/**
 * Begins execution of the plugin.
 */
function run_student_management_system() {
    $plugin = new Student_Management_System();
    $plugin->run();
}

run_student_management_system();

/**
 * Enqueue custom admin dashboard styles
 */
function sms_enqueue_admin_styles() {
    wp_enqueue_style(
        'sms-admin-styles',
        plugin_dir_url(__FILE__) . 'admin-dashboard-styles.css',
        array(),
        '1.0.0'
    );
}
add_action('admin_enqueue_scripts', 'sms_enqueue_admin_styles');

// ================================
// Enqueue Admin Scripts & Styles
// ================================
function sms_enqueue_admin_assets($hook) {
    wp_enqueue_script(
        'sms-admin-js',
        plugin_dir_url(__FILE__) . 'assets/js/student-management-system-admin.js',
        ['jquery'],
        '1.0.0',
        true
    );

    wp_localize_script('sms-admin-js', 'sms_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('sms_nonce')
    ]);
}
add_action('admin_enqueue_scripts', 'sms_enqueue_admin_assets');

// ================================
// AJAX HANDLERS: COURSES
// ================================
add_action('wp_ajax_sms_add_course', 'sms_add_course_callback');
add_action('wp_ajax_sms_delete_course', 'sms_delete_course_callback');

function sms_add_course_callback() {
    check_ajax_referer('sms_nonce', 'nonce');

    $code = sanitize_text_field($_POST['course_code']);
    $title = sanitize_text_field($_POST['course_title']);
    $unit = intval($_POST['credit_unit']);

    if (!$code || !$title || !$unit) {
        wp_send_json_error('All fields are required.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sms_courses';
    $wpdb->insert($table, [
        'course_code' => $code,
        'course_title' => $title,
        'credit_unit' => $unit
    ]);

    $id = $wpdb->insert_id;
    if ($id) {
        wp_send_json_success([
            'id' => $id,
            'course_code' => $code,
            'course_title' => $title,
            'credit_unit' => $unit,
        ]);
    }

    wp_send_json_error('Failed to add course.');
}

function sms_delete_course_callback() {
    check_ajax_referer('sms_nonce', 'nonce');

    $id = intval($_POST['course_id']);
    if (!$id) wp_send_json_error('Invalid course ID.');

    global $wpdb;
    $table = $wpdb->prefix . 'sms_courses';
    $deleted = $wpdb->delete($table, ['id' => $id]);

    $deleted ? wp_send_json_success('Course deleted.') : wp_send_json_error('Delete failed.');
}

// ================================
// AJAX HANDLERS: STUDENTS
// ================================
add_action('wp_ajax_sms_add_student', 'sms_add_student_callback');
add_action('wp_ajax_sms_delete_student', 'sms_delete_student_callback');

function sms_add_student_callback() {
    check_ajax_referer('sms_nonce', 'nonce');

    $full_name = sanitize_text_field($_POST['full_name']);
    $portlet_code = strtoupper(uniqid('PC'));

    if (!$full_name) wp_send_json_error('Full name is required.');

    global $wpdb;
    $table = $wpdb->prefix . 'sms_students';

    $inserted = $wpdb->insert($table, [
        'full_name' => $full_name,
        'portlet_code' => $portlet_code,
        'created_at' => current_time('mysql')
    ]);

    if ($inserted) {
        wp_send_json_success([
            'id' => $wpdb->insert_id,
            'portlet_code' => $portlet_code,
            'full_name' => $full_name
        ]);
    }

    wp_send_json_error('Failed to add student.');
}

function sms_delete_student_callback() {
    check_ajax_referer('sms_nonce', 'nonce');

    $id = intval($_POST['student_id']);
    if (!$id) wp_send_json_error('Invalid student ID.');

    global $wpdb;
    $table = $wpdb->prefix . 'sms_students';
    $deleted = $wpdb->delete($table, ['id' => $id]);

    $deleted ? wp_send_json_success('Student deleted.') : wp_send_json_error('Delete failed.');
}

// ================================
// OPTIONAL: Create Tables on Activation
// ================================
register_activation_hook(__FILE__, 'sms_create_tables');
function sms_create_tables() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    $courses = "CREATE TABLE {$wpdb->prefix}sms_courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_code VARCHAR(50),
        course_title VARCHAR(255),
        credit_unit INT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    $students = "CREATE TABLE {$wpdb->prefix}sms_students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255),
        portlet_code VARCHAR(50),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($courses);
    dbDelta($students);
}
