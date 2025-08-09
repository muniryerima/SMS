<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 */
class Student_Management_System_Public {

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
     * @param      string    $plugin_name       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        
        // Handle result checker preview
        add_action('init', array($this, 'handle_result_checker_preview'));
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {
        wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css');
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/student-management-system-public.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {
        wp_enqueue_script('jquery');
        wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js', array('jquery'), null, true);
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/student-management-system-public.js', array('jquery'), $this->version, true);

        // Add the ajax object for the result checker
        wp_localize_script($this->plugin_name, 'sms_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('sms_public_nonce'),
            'intake_years' => Student_Management_System_DB::get_intake_years()
        ));
    }
    
    /**
     * Register shortcode for result checker
     *
     * @since    1.0.0
     */
    public function result_checker_shortcode($atts) {
        // Enqueue styles and scripts
        $this->enqueue_styles();
        $this->enqueue_scripts();
        
        ob_start();
        include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'public/partials/result-checker.php';
        return ob_get_clean();
    }
    
    /**
     * Handle result checker preview
     *
     * @since    1.0.0
     */
    public function handle_result_checker_preview() {
        if (isset($_GET['sms_result_checker_preview']) && current_user_can('manage_options')) {
            // Enqueue styles and scripts
            $this->enqueue_styles();
            $this->enqueue_scripts();
            
            include_once STUDENT_MANAGEMENT_SYSTEM_PLUGIN_DIR . 'public/partials/result-checker.php';
            exit;
        }
    }
    
    /**
     * Handle AJAX request for checking results
     */
    public function check_result() {
        check_ajax_referer('sms_public_nonce', 'nonce');
        
        $portlet_code = isset($_POST['portlet_code']) ? sanitize_text_field($_POST['portlet_code']) : '';
        $intake = isset($_POST['intake']) ? sanitize_text_field($_POST['intake']) : '';
        $year_term = isset($_POST['year_term']) ? sanitize_text_field($_POST['year_term']) : '';
        
        if (empty($portlet_code)) {
            wp_send_json_error('Please enter your Portlet Code');
        }
        
        if (empty($intake)) {
            wp_send_json_error('Please select an Intake');
        }
        
        if (empty($year_term)) {
            wp_send_json_error('Please enter the Year/Term');
        }
        
        // Get student by portlet code
        $student = Student_Management_System_DB::get_student_by_portlet($portlet_code);
        
        if (!$student) {
            wp_send_json_error('Invalid Portlet Code. Please check and try again.');
        }
        
        // Get student results for the specified intake and year/term
        $results = Student_Management_System_DB::get_student_results($student->id, $intake, $year_term);
        
        if (empty($results)) {
            wp_send_json_error('No results found for the selected Intake and Year/Term.');
        }
        
        // Calculate GPA and total credit units
        $total_grade_points = 0;
        $total_credit_units = 0;
        
        foreach ($results as $result) {
            $grade_point = 0;
            
            switch ($result->grade) {
                case 'A':
                    $grade_point = 5.0;
                    break;
                case 'B':
                    $grade_point = 4.0;
                    break;
                case 'C':
                    $grade_point = 3.0;
                    break;
                case 'D':
                    $grade_point = 2.0;
                    break;
                case 'F':
                    $grade_point = 0.0;
                    break;
            }
            
            $total_grade_points += ($grade_point * $result->credit_unit);
            $total_credit_units += $result->credit_unit;
        }
        
        $gpa = $total_credit_units > 0 ? round($total_grade_points / $total_credit_units, 2) : 0;
        
        wp_send_json_success(array(
            'student' => $student,
            'results' => $results,
            'gpa' => $gpa,
            'total_credit_units' => $total_credit_units,
            'intake' => $intake,
            'year_term' => $year_term
        ));
    }
}
