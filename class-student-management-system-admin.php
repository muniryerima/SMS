<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 */
class Student_Management_System_Admin {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {
        wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css');
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/student-management-system-admin.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {
        wp_enqueue_media();
        wp_enqueue_script('jquery');
        wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js', array('jquery'), null, true);
        wp_enqueue_script('feather-icons', 'https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js', array(), null, true);
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/student-management-system-admin.js', array('jquery'), $this->version, true);
        
        wp_localize_script($this->plugin_name, 'sms_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('sms_nonce'),
            'intake_years' => Student_Management_System_DB::get_intake_years()
        ));
    }
    
    /**
     * Register admin menu for the plugin.
     *
     * @since    1.0.0
     */
    public function register_admin_menu() {
        add_menu_page(
            'Student Management System',
            'Student Management',
            'manage_options',
            $this->plugin_name,
            array($this, 'display_admin_dashboard'),
            'dashicons-welcome-learn-more',
            26
        );
        
        add_submenu_page(
            $this->plugin_name,
            'Dashboard',
            'Dashboard',
            'manage_options',
            $this->plugin_name,
            array($this, 'display_admin_dashboard')
        );
        
        add_submenu_page(
            $this->plugin_name,
            'Add Student',
            'Add Student',
            'manage_options',
            $this->plugin_name . '-add-student',
            array($this, 'display_add_student')
        );
        
        add_submenu_page(
            $this->plugin_name,
            'Manage Students',
            'Manage Students',
            'manage_options',
            $this->plugin_name . '-manage-students',
            array($this, 'display_manage_students')
        );
        
        add_submenu_page(
            $this->plugin_name,
            'Manage Courses',
            'Manage Courses',
            'manage_options',
            $this->plugin_name . '-manage-courses',
            array($this, 'display_manage_courses')
        );
        
        add_submenu_page(
            $this->plugin_name,
            'Upload Results',
            'Upload Results',
            'manage_options',
            $this->plugin_name . '-upload-results',
            array($this, 'display_upload_results')
        );
        
        add_submenu_page(
            $this->plugin_name,
            'School Settings',
            'School Settings',
            'manage_options',
            $this->plugin_name . '-settings',
            array($this, 'display_settings')
        );
        
        add_submenu_page(
            $this->plugin_name,
            'Result Checker',
            'Result Checker',
            'manage_options',
            $this->plugin_name . '-result-checker',
            array($this, 'display_result_checker')
        );
    }
    
    /**
     * Display admin dashboard.
     *
     * @since    1.0.0
     */
    public function display_admin_dashboard() {
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'admin/partials/student-management-system-admin-display.php';
    }
    
    /**
     * Display add student page.
     *
     * @since    1.0.0
     */
    public function display_add_student() {
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'admin/partials/add-student.php';
    }
    
    /**
     * Display manage students page.
     *
     * @since    1.0.0
     */
    public function display_manage_students() {
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'admin/partials/manage-students.php';
    }
    
    /**
     * Display manage courses page.
     *
     * @since    1.0.0
     */
    public function display_manage_courses() {
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'admin/partials/manage-courses.php';
    }
    
    /**
     * Display upload results page.
     *
     * @since    1.0.0
     */
    public function display_upload_results() {
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'admin/partials/upload-results.php';
    }
    
    /**
     * Display settings page.
     *
     * @since    1.0.0
     */
    public function display_settings() {
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'admin/partials/school-settings.php';
    }
    
    /**
     * Display result checker page.
     *
     * @since    1.0.0
     */
    public function display_result_checker() {
        echo '<div class="wrap"><h1>Result Checker</h1>';
        echo '<p>Use the shortcode <code>[sms_result_checker]</code> on any page to display the result checker.</p>';
        echo '<p><a href="' . get_site_url() . '?sms_result_checker_preview=1" class="button button-primary" target="_blank">Preview Result Checker</a></p>';
        echo '</div>';
    }

    /**
     * Add a new student
     */
    public function add_student() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $student_data = array(
            'full_name' => sanitize_text_field($_POST['full_name']),
            'passport' => sanitize_text_field($_POST['passport']),
            'program' => sanitize_text_field($_POST['program']),
            'intake' => sanitize_text_field($_POST['intake']),
            'department' => sanitize_text_field($_POST['department']),
            'phone_number' => sanitize_text_field($_POST['phone_number']),
            'sex' => sanitize_text_field($_POST['sex']),
            'address' => sanitize_textarea_field($_POST['address']),
            'nationality' => sanitize_text_field($_POST['nationality']),
            'city' => sanitize_text_field($_POST['city']),
            'state_of_origin' => sanitize_text_field($_POST['state_of_origin']),
            'place_of_birth' => sanitize_text_field($_POST['place_of_birth']),
            'date_of_birth' => sanitize_text_field($_POST['date_of_birth']),
            'occupation' => sanitize_text_field($_POST['occupation']),
            'marital_status' => sanitize_text_field($_POST['marital_status']),
            'sponsor_type' => sanitize_text_field($_POST['sponsor_type']),
            'email' => sanitize_email($_POST['email']),
            'whatsapp_contact' => sanitize_text_field($_POST['whatsapp_contact']),
            'nrc_passport' => sanitize_text_field($_POST['nrc_passport'])
        );
        
        $student_id = Student_Management_System_DB::add_student($student_data);
        
        if ($student_id) {
            // Add courses if selected
            if (isset($_POST['courses']) && is_array($_POST['courses'])) {
                foreach ($_POST['courses'] as $course_id) {
                    $course_id = intval($course_id);
                    if ($course_id > 0) {
                        Student_Management_System_DB::assign_course_to_student($student_id, $course_id);
                    }
                }
            }
            
            $student = Student_Management_System_DB::get_student($student_id);
            wp_send_json_success($student);
        } else {
            wp_send_json_error('Failed to add student');
        }
        
        wp_die();
    }
    
    /**
     * Delete a student
     */
    public function delete_student() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $student_id = intval($_POST['student_id']);
        
        if ($student_id > 0) {
            $deleted = Student_Management_System_DB::delete_student($student_id);
            
            if ($deleted) {
                wp_send_json_success('Student deleted successfully');
            } else {
                wp_send_json_error('Failed to delete student');
            }
        } else {
            wp_send_json_error('Invalid student ID');
        }
        
        wp_die();
    }
    
    /**
     * Update a student
     */
    public function update_student() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $student_id = intval($_POST['student_id']);
        
        if ($student_id <= 0) {
            wp_send_json_error('Invalid student ID');
        }
        
        $student_data = array(
            'full_name' => sanitize_text_field($_POST['full_name']),
            'passport' => sanitize_text_field($_POST['passport']),
            'program' => sanitize_text_field($_POST['program']),
            'intake' => sanitize_text_field($_POST['intake']),
            'department' => sanitize_text_field($_POST['department']),
            'phone_number' => sanitize_text_field($_POST['phone_number']),
            'sex' => sanitize_text_field($_POST['sex']),
            'address' => sanitize_textarea_field($_POST['address']),
            'nationality' => sanitize_text_field($_POST['nationality']),
            'city' => sanitize_text_field($_POST['city']),
            'state_of_origin' => sanitize_text_field($_POST['state_of_origin']),
            'place_of_birth' => sanitize_text_field($_POST['place_of_birth']),
            'date_of_birth' => sanitize_text_field($_POST['date_of_birth']),
            'occupation' => sanitize_text_field($_POST['occupation']),
            'marital_status' => sanitize_text_field($_POST['marital_status']),
            'sponsor_type' => sanitize_text_field($_POST['sponsor_type']),
            'email' => sanitize_email($_POST['email']),
            'whatsapp_contact' => sanitize_text_field($_POST['whatsapp_contact']),
            'nrc_passport' => sanitize_text_field($_POST['nrc_passport'])
        );
        
        $updated = Student_Management_System_DB::update_student($student_id, $student_data);
        
        if ($updated !== false) {
            // Update courses
            // First remove all current courses
            Student_Management_System_DB::delete_student_courses($student_id);
            
            // Then add new ones
            if (isset($_POST['courses']) && is_array($_POST['courses'])) {
                foreach ($_POST['courses'] as $course_id) {
                    $course_id = intval($course_id);
                    if ($course_id > 0) {
                        Student_Management_System_DB::assign_course_to_student($student_id, $course_id);
                    }
                }
            }
            
            $student = Student_Management_System_DB::get_student($student_id);
            wp_send_json_success($student);
        } else {
            wp_send_json_error('Failed to update student');
        }
        
        wp_die();
    }
    
    /**
     * Add a new course
     */
    public function add_course() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $course_data = array(
            'course_code' => sanitize_text_field($_POST['course_code']),
            'course_title' => sanitize_text_field($_POST['course_title']),
            'credit_unit' => intval($_POST['credit_unit'])
        );
        
        // Check for duplicate course code
        $existing_course = Student_Management_System_DB::get_course_by_code($course_data['course_code']);
        if ($existing_course) {
            wp_send_json_error('Course code already exists');
        }
        
        $course_id = Student_Management_System_DB::add_course($course_data);
        
        if ($course_id) {
            $course = Student_Management_System_DB::get_course($course_id);
            wp_send_json_success($course);
        } else {
            wp_send_json_error('Failed to add course');
        }
        
        wp_die();
    }
    
    /**
     * Delete a course
     */
    public function delete_course() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $course_id = intval($_POST['course_id']);
        
        if ($course_id > 0) {
            $deleted = Student_Management_System_DB::delete_course($course_id);
            
            if ($deleted) {
                wp_send_json_success('Course deleted successfully');
            } else {
                wp_send_json_error('Failed to delete course');
            }
        } else {
            wp_send_json_error('Invalid course ID');
        }
        
        wp_die();
    }
    
    /**
     * Update a course
     */
    public function update_course() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $course_id = intval($_POST['course_id']);
        
        if ($course_id <= 0) {
            wp_send_json_error('Invalid course ID');
        }
        
        $course_data = array(
            'course_code' => sanitize_text_field($_POST['course_code']),
            'course_title' => sanitize_text_field($_POST['course_title']),
            'credit_unit' => intval($_POST['credit_unit'])
        );
        
        // Check for duplicate course code (excluding current course)
        $existing_course = Student_Management_System_DB::get_course_by_code($course_data['course_code']);
        if ($existing_course && $existing_course->id != $course_id) {
            wp_send_json_error('Course code already exists');
        }
        
        $updated = Student_Management_System_DB::update_course($course_id, $course_data);
        
        if ($updated !== false) {
            $course = Student_Management_System_DB::get_course($course_id);
            wp_send_json_success($course);
        } else {
            wp_send_json_error('Failed to update course');
        }
        
        wp_die();
    }
    
    /**
     * Upload a single result
     */
    public function upload_result() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $portlet_code = sanitize_text_field($_POST['portlet_code']);
        $course_id = intval($_POST['course_id']);
        $score = intval($_POST['score']);
        $intake = sanitize_text_field($_POST['intake']);
        $year_term = sanitize_text_field($_POST['year_term']);
        
        // Validate score
        if ($score < 0 || $score > 100) {
            wp_send_json_error('Score must be between 0 and 100');
        }
        
        // Get student by portlet code
        $student = Student_Management_System_DB::get_student_by_portlet($portlet_code);
        if (!$student) {
            wp_send_json_error('Student not found with this Portlet Code');
        }
        
        // Check if course exists
        $course = Student_Management_System_DB::get_course($course_id);
        if (!$course) {
            wp_send_json_error('Course not found');
        }
        
        // Calculate grade
        $grade = Student_Management_System_DB::calculate_grade($score);
        
        $result_data = array(
            'student_id' => $student->id,
            'course_id' => $course_id,
            'score' => $score,
            'grade' => $grade,
            'intake' => $intake,
            'year_term' => $year_term
        );
        
        $result_id = Student_Management_System_DB::add_result($result_data);
        
        if ($result_id) {
            $result = Student_Management_System_DB::get_result($result_id);
            $result->student_name = $student->full_name;
            $result->course_code = $course->course_code;
            $result->course_title = $course->course_title;
            wp_send_json_success($result);
        } else {
            wp_send_json_error('Failed to add result');
        }
        
        wp_die();
    }
    
    /**
     * Upload bulk results from CSV
     */
    public function upload_bulk_results() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $intake = sanitize_text_field($_POST['intake']);
        $year_term = sanitize_text_field($_POST['year_term']);
        
        // Process CSV data
        $csv_data = stripslashes($_POST['csv_data']);
        $rows = array_map('str_getcsv', explode("\n", $csv_data));
        
        // Skip header row
        array_shift($rows);
        
        $results = array();
        $errors = array();
        
        foreach ($rows as $index => $row) {
            // Skip empty rows
            if (empty($row[0])) {
                continue;
            }
            
            if (count($row) < 3) {
                $errors[] = "Row " . ($index + 2) . ": Not enough columns";
                continue;
            }
            
            $portlet_code = trim($row[0]);
            $course_code = trim($row[1]);
            $score = intval(trim($row[2]));
            
            // Validate score
            if ($score < 0 || $score > 100) {
                $errors[] = "Row " . ($index + 2) . ": Score must be between 0 and 100";
                continue;
            }
            
            // Get student by portlet code
            $student = Student_Management_System_DB::get_student_by_portlet($portlet_code);
            if (!$student) {
                $errors[] = "Row " . ($index + 2) . ": Student not found with Portlet Code: " . $portlet_code;
                continue;
            }
            
            // Get course by code
            $course = Student_Management_System_DB::get_course_by_code($course_code);
            if (!$course) {
                $errors[] = "Row " . ($index + 2) . ": Course not found with Code: " . $course_code;
                continue;
            }
            
            // Calculate grade
            $grade = Student_Management_System_DB::calculate_grade($score);
            
            $result_data = array(
                'student_id' => $student->id,
                'course_id' => $course->id,
                'score' => $score,
                'grade' => $grade,
                'intake' => $intake,
                'year_term' => $year_term
            );
            
            $result_id = Student_Management_System_DB::add_result($result_data);
            
            if ($result_id) {
                $results[] = array(
                    'student_name' => $student->full_name,
                    'portlet_code' => $portlet_code,
                    'course_code' => $course_code,
                    'course_title' => $course->course_title,
                    'score' => $score,
                    'grade' => $grade
                );
            } else {
                $errors[] = "Row " . ($index + 2) . ": Failed to add result";
            }
        }
        
        wp_send_json(array(
            'success' => true,
            'results' => $results,
            'errors' => $errors
        ));
        
        wp_die();
    }
    
    /**
     * Save school settings
     */
    public function save_settings() {
        // Verify nonce
        check_ajax_referer('sms_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $school_logo = sanitize_text_field($_POST['school_logo']);
        $school_name = sanitize_text_field($_POST['school_name']);
        $school_address = sanitize_text_field($_POST['school_address']);
        $school_phone = sanitize_text_field($_POST['school_phone']);
        $school_email = sanitize_email($_POST['school_email']);
        
        // Save settings
        Student_Management_System_DB::update_setting('school_logo', $school_logo);
        Student_Management_System_DB::update_setting('school_name', $school_name);
        Student_Management_System_DB::update_setting('school_address', $school_address);
        Student_Management_System_DB::update_setting('school_phone', $school_phone);
        Student_Management_System_DB::update_setting('school_email', $school_email);
        
        // Handle slider images
        if (isset($_POST['slider_images']) && is_array($_POST['slider_images'])) {
            $slider_images = array_map('sanitize_text_field', $_POST['slider_images']);
            Student_Management_System_DB::update_setting('slider_images', json_encode($slider_images));
        }
        
        wp_send_json_success('Settings saved successfully');
        
        wp_die();
    }
}
