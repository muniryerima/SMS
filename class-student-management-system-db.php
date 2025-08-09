<?php
/**
 * Database operations for the Student Management System.
 *
 * @since      1.0.0
 */
class Student_Management_System_DB {

    /**
     * Get a student by ID
     *
     * @param int $id Student ID
     * @return object|null Student object or null if not found
     */
    public static function get_student($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
    }
    
    /**
     * Get a student by portlet code
     *
     * @param string $portlet_code Student portlet code
     * @return object|null Student object or null if not found
     */
    public static function get_student_by_portlet($portlet_code) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE portlet_code = %s", $portlet_code));
    }
    
    /**
     * Add a new student
     *
     * @param array $data Student data
     * @return int|false The ID of the inserted student or false on failure
     */
    public static function add_student($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        $portlet_code = self::generate_portlet_code();
        $data['portlet_code'] = $portlet_code;
        
        $result = $wpdb->insert($table_name, $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update a student
     *
     * @param int $id Student ID
     * @param array $data Student data
     * @return bool True on success, false on failure
     */
    public static function update_student($id, $data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        return $wpdb->update($table_name, $data, array('id' => $id));
    }
    
    /**
     * Delete a student
     *
     * @param int $id Student ID
     * @return bool True on success, false on failure
     */
    public static function delete_student($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        // Delete associated data first
        self::delete_student_courses($id);
        self::delete_student_results($id);
        
        return $wpdb->delete($table_name, array('id' => $id));
    }
    
    /**
     * Get all students with optional filters
     *
     * @param array $args Filter arguments
     * @return array Array of student objects
     */
    public static function get_students($args = array()) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        $defaults = array(
            'limit' => 20,
            'offset' => 0,
            'orderby' => 'id',
            'order' => 'DESC',
            'search' => '',
            'intake' => '',
            'program' => '',
            'department' => ''
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = array('1=1');
        
        if (!empty($args['search'])) {
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $where[] = $wpdb->prepare("(full_name LIKE %s OR portlet_code LIKE %s OR email LIKE %s)", $search, $search, $search);
        }
        
        if (!empty($args['intake'])) {
            $where[] = $wpdb->prepare("intake = %s", $args['intake']);
        }
        
        if (!empty($args['program'])) {
            $where[] = $wpdb->prepare("program = %s", $args['program']);
        }
        
        if (!empty($args['department'])) {
            $where[] = $wpdb->prepare("department = %s", $args['department']);
        }
        
        $where_clause = implode(' AND ', $where);
        
        $orderby = sanitize_sql_orderby($args['orderby'] . ' ' . $args['order']);
        if (!$orderby) {
            $orderby = 'id DESC';
        }
        
        $limit = intval($args['limit']);
        $offset = intval($args['offset']);
        
        $query = "SELECT * FROM $table_name WHERE $where_clause ORDER BY $orderby LIMIT $limit OFFSET $offset";
        
        return $wpdb->get_results($query);
    }
    
    /**
     * Count all students with optional filters
     *
     * @param array $args Filter arguments
     * @return int Total number of students
     */
    public static function count_students($args = array()) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        $defaults = array(
            'search' => '',
            'intake' => '',
            'program' => '',
            'department' => ''
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = array('1=1');
        
        if (!empty($args['search'])) {
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $where[] = $wpdb->prepare("(full_name LIKE %s OR portlet_code LIKE %s OR email LIKE %s)", $search, $search, $search);
        }
        
        if (!empty($args['intake'])) {
            $where[] = $wpdb->prepare("intake = %s", $args['intake']);
        }
        
        if (!empty($args['program'])) {
            $where[] = $wpdb->prepare("program = %s", $args['program']);
        }
        
        if (!empty($args['department'])) {
            $where[] = $wpdb->prepare("department = %s", $args['department']);
        }
        
        $where_clause = implode(' AND ', $where);
        
        $query = "SELECT COUNT(*) FROM $table_name WHERE $where_clause";
        
        return $wpdb->get_var($query);
    }
    
    /**
     * Add a new course
     *
     * @param array $data Course data
     * @return int|false The ID of the inserted course or false on failure
     */
    public static function add_course($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        $result = $wpdb->insert($table_name, $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update a course
     *
     * @param int $id Course ID
     * @param array $data Course data
     * @return bool True on success, false on failure
     */
    public static function update_course($id, $data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        return $wpdb->update($table_name, $data, array('id' => $id));
    }
    
    /**
     * Delete a course
     *
     * @param int $id Course ID
     * @return bool True on success, false on failure
     */
    public static function delete_course($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        // Delete associated data first
        self::delete_course_students($id);
        self::delete_course_results($id);
        
        return $wpdb->delete($table_name, array('id' => $id));
    }
    
    /**
     * Get a course by ID
     *
     * @param int $id Course ID
     * @return object|null Course object or null if not found
     */
    public static function get_course($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
    }
    
    /**
     * Get a course by course code
     *
     * @param string $course_code Course code
     * @return object|null Course object or null if not found
     */
    public static function get_course_by_code($course_code) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE course_code = %s", $course_code));
    }
    
    /**
     * Get all courses with optional filters
     *
     * @param array $args Filter arguments
     * @return array Array of course objects
     */
    public static function get_courses($args = array()) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        $defaults = array(
            'limit' => 50,
            'offset' => 0,
            'orderby' => 'id',
            'order' => 'DESC',
            'search' => ''
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = array('1=1');
        
        if (!empty($args['search'])) {
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $where[] = $wpdb->prepare("(course_code LIKE %s OR course_title LIKE %s)", $search, $search);
        }
        
        $where_clause = implode(' AND ', $where);
        
        $orderby = sanitize_sql_orderby($args['orderby'] . ' ' . $args['order']);
        if (!$orderby) {
            $orderby = 'id DESC';
        }
        
        $limit = intval($args['limit']);
        $offset = intval($args['offset']);
        
        $query = "SELECT * FROM $table_name WHERE $where_clause ORDER BY $orderby LIMIT $limit OFFSET $offset";
        
        return $wpdb->get_results($query);
    }
    
    /**
     * Count all courses with optional filters
     *
     * @param array $args Filter arguments
     * @return int Total number of courses
     */
    public static function count_courses($args = array()) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_courses';
        
        $defaults = array(
            'search' => ''
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = array('1=1');
        
        if (!empty($args['search'])) {
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $where[] = $wpdb->prepare("(course_code LIKE %s OR course_title LIKE %s)", $search, $search);
        }
        
        $where_clause = implode(' AND ', $where);
        
        $query = "SELECT COUNT(*) FROM $table_name WHERE $where_clause";
        
        return $wpdb->get_var($query);
    }
    
    /**
     * Assign a course to a student
     *
     * @param int $student_id Student ID
     * @param int $course_id Course ID
     * @return int|false The ID of the inserted record or false on failure
     */
    public static function assign_course_to_student($student_id, $course_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_student_courses';
        
        // Check if already assigned
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE student_id = %d AND course_id = %d",
            $student_id, $course_id
        ));
        
        if ($exists) {
            return false;
        }
        
        $result = $wpdb->insert($table_name, array(
            'student_id' => $student_id,
            'course_id' => $course_id
        ));
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    /**
     * Remove a course from a student
     *
     * @param int $student_id Student ID
     * @param int $course_id Course ID
     * @return bool True on success, false on failure
     */
    public static function remove_course_from_student($student_id, $course_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_student_courses';
        
        return $wpdb->delete($table_name, array(
            'student_id' => $student_id,
            'course_id' => $course_id
        ));
    }
    
    /**
     * Get all courses assigned to a student
     *
     * @param int $student_id Student ID
     * @return array Array of course objects
     */
    public static function get_student_courses($student_id) {
        global $wpdb;
        $courses_table = $wpdb->prefix . 'sms_courses';
        $student_courses_table = $wpdb->prefix . 'sms_student_courses';
        
        $query = $wpdb->prepare(
            "SELECT c.* FROM $courses_table c
            JOIN $student_courses_table sc ON c.id = sc.course_id
            WHERE sc.student_id = %d
            ORDER BY c.course_code",
            $student_id
        );
        
        return $wpdb->get_results($query);
    }
    
    /**
     * Delete all courses assigned to a student
     *
     * @param int $student_id Student ID
     * @return bool True on success, false on failure
     */
    public static function delete_student_courses($student_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_student_courses';
        
        return $wpdb->delete($table_name, array('student_id' => $student_id));
    }
    
    /**
     * Delete all students assigned to a course
     *
     * @param int $course_id Course ID
     * @return bool True on success, false on failure
     */
    public static function delete_course_students($course_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_student_courses';
        
        return $wpdb->delete($table_name, array('course_id' => $course_id));
    }
    
    /**
     * Add a result for a student
     *
     * @param array $data Result data
     * @return int|false The ID of the inserted result or false on failure
     */
    public static function add_result($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_results';
        
        // Check if result already exists
        $exists = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $table_name 
            WHERE student_id = %d AND course_id = %d AND intake = %s AND year_term = %s",
            $data['student_id'], $data['course_id'], $data['intake'], $data['year_term']
        ));
        
        if ($exists) {
            // Update existing result
            $wpdb->update(
                $table_name,
                array(
                    'score' => $data['score'],
                    'grade' => $data['grade']
                ),
                array('id' => $exists->id)
            );
            return $exists->id;
        }
        
        $result = $wpdb->insert($table_name, $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update a result
     *
     * @param int $id Result ID
     * @param array $data Result data
     * @return bool True on success, false on failure
     */
    public static function update_result($id, $data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_results';
        
        return $wpdb->update($table_name, $data, array('id' => $id));
    }
    
    /**
     * Delete a result
     *
     * @param int $id Result ID
     * @return bool True on success, false on failure
     */
    public static function delete_result($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_results';
        
        return $wpdb->delete($table_name, array('id' => $id));
    }
    
    /**
     * Get a result by ID
     *
     * @param int $id Result ID
     * @return object|null Result object or null if not found
     */
    public static function get_result($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_results';
        
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
    }
    
    /**
     * Get all results for a student
     *
     * @param int $student_id Student ID
     * @param string $intake Intake/Semester
     * @param string $year_term Year/Term
     * @return array Array of result objects with course details
     */
    public static function get_student_results($student_id, $intake = '', $year_term = '') {
        global $wpdb;
        $results_table = $wpdb->prefix . 'sms_results';
        $courses_table = $wpdb->prefix . 'sms_courses';
        
        $query = "SELECT r.*, c.course_code, c.course_title, c.credit_unit 
                 FROM $results_table r
                 JOIN $courses_table c ON r.course_id = c.id
                 WHERE r.student_id = %d";
        
        $params = array($student_id);
        
        if (!empty($intake)) {
            $query .= " AND r.intake = %s";
            $params[] = $intake;
        }
        
        if (!empty($year_term)) {
            $query .= " AND r.year_term = %s";
            $params[] = $year_term;
        }
        
        $query .= " ORDER BY c.course_code";
        
        return $wpdb->get_results($wpdb->prepare($query, $params));
    }
    
    /**
     * Delete all results for a student
     *
     * @param int $student_id Student ID
     * @return bool True on success, false on failure
     */
    public static function delete_student_results($student_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_results';
        
        return $wpdb->delete($table_name, array('student_id' => $student_id));
    }
    
    /**
     * Delete all results for a course
     *
     * @param int $course_id Course ID
     * @return bool True on success, false on failure
     */
    public static function delete_course_results($course_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_results';
        
        return $wpdb->delete($table_name, array('course_id' => $course_id));
    }
    
    /**
     * Get all available intake years from Jan/2020 to Jan/2035
     *
     * @return array Array of intake years
     */
    public static function get_intake_years() {
        $years = array();
        
        for ($year = 2020; $year <= 2035; $year++) {
            $years[] = 'Jan/' . $year;
            $years[] = 'Jul/' . $year;
        }
        
        return $years;
    }
    
    /**
     * Get a setting value
     *
     * @param string $setting_name Setting name
     * @param mixed $default Default value
     * @return mixed Setting value or default
     */
    public static function get_setting($setting_name, $default = '') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_settings';
        
        $value = $wpdb->get_var($wpdb->prepare(
            "SELECT setting_value FROM $table_name WHERE setting_name = %s",
            $setting_name
        ));
        
        if ($value === null) {
            return $default;
        }
        
        return $value;
    }
    
    /**
     * Update a setting
     *
     * @param string $setting_name Setting name
     * @param mixed $setting_value Setting value
     * @return bool True on success, false on failure
     */
    public static function update_setting($setting_name, $setting_value) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_settings';
        
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE setting_name = %s",
            $setting_name
        ));
        
        if ($exists) {
            return $wpdb->update(
                $table_name,
                array('setting_value' => $setting_value),
                array('setting_name' => $setting_name)
            );
        } else {
            return $wpdb->insert(
                $table_name,
                array(
                    'setting_name' => $setting_name,
                    'setting_value' => $setting_value
                )
            );
        }
    }
    
    /**
     * Generate a unique portlet code
     *
     * @return string Unique portlet code
     */
    public static function generate_portlet_code() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sms_students';
        
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code_length = 8;
        
        do {
            $code = '';
            for ($i = 0; $i < $code_length; $i++) {
                $code .= $chars[rand(0, strlen($chars) - 1)];
            }
            
            // Check if code already exists
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_name WHERE portlet_code = %s",
                $code
            ));
        } while ($exists);
        
        return $code;
    }
    
    /**
     * Calculate grade based on score
     *
     * @param int $score Student score
     * @return string Grade (A+, A, B+, B, C+, C, D+, D F)
     */
    public static function calculate_grade($score) {
        if ($score >= 86) {
            return 'A+';
        } elseif ($score >= 76) {
            return 'A';
        } elseif ($score >= 70) {
            return 'B+';
        } elseif ($score >= 60) {
            return 'B';
        } elseif ($score >= 55) {
            return 'C+';
        } elseif ($score >= 50) {
            return 'C';
        } elseif ($score >= 45) {
            return 'D+';
        } else {
            return 'F';
        }
    }
}
