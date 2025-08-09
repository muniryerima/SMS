<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * @since      1.0.0
 */
class Student_Management_System {

    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        if (defined('STUDENT_MANAGEMENT_SYSTEM_VERSION')) {
            $this->version = STUDENT_MANAGEMENT_SYSTEM_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'student-management-system';

        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies() {
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-student-management-system-db.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-student-management-system-admin.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-student-management-system-public.php';
    }

    private function define_admin_hooks() {
        $plugin_admin = new Student_Management_System_Admin($this->get_plugin_name(), $this->get_version());

        add_action('admin_enqueue_scripts', array($plugin_admin, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($plugin_admin, 'enqueue_scripts'));
        add_action('admin_menu', array($plugin_admin, 'register_admin_menu'));

        add_action('wp_ajax_sms_add_student', array($plugin_admin, 'add_student'));
        add_action('wp_ajax_sms_delete_student', array($plugin_admin, 'delete_student'));
        add_action('wp_ajax_sms_update_student', array($plugin_admin, 'update_student'));
        add_action('wp_ajax_sms_add_course', array($plugin_admin, 'add_course'));
        add_action('wp_ajax_sms_delete_course', array($plugin_admin, 'delete_course'));
        add_action('wp_ajax_sms_update_course', array($plugin_admin, 'update_course'));
        add_action('wp_ajax_sms_upload_result', array($plugin_admin, 'upload_result'));
        add_action('wp_ajax_sms_upload_bulk_results', array($plugin_admin, 'upload_bulk_results'));
        add_action('wp_ajax_sms_save_settings', array($plugin_admin, 'save_settings'));
    }

    private function define_public_hooks() {
        $plugin_public = new Student_Management_System_Public($this->get_plugin_name(), $this->get_version());

        add_action('wp_enqueue_scripts', array($plugin_public, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($plugin_public, 'enqueue_scripts'));

        add_shortcode('sms_result_checker', array($plugin_public, 'result_checker_shortcode'));

        add_action('wp_ajax_nopriv_sms_check_result', array($plugin_public, 'check_result'));
        add_action('wp_ajax_sms_check_result', array($plugin_public, 'check_result'));
    }

    public function get_plugin_name() {
        return $this->plugin_name;
    }

    public function get_version() {
        return $this->version;
    }

    public function run() {
        // No duplicate hook registrations here
    }
}
