<?php
/**
 * Add/Edit Student Form
 *
 * @since      1.0.0
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Check if editing a student
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$student = null;
$is_edit = false;
$page_title = 'Add New Student';
$submit_button_text = 'Save Student';
$student_courses = array();

if ($student_id > 0) {
    $student = Student_Management_System_DB::get_student($student_id);
    if ($student) {
        $is_edit = true;
        $page_title = 'Edit Student';
        $submit_button_text = 'Update Student';
        $student_courses = Student_Management_System_DB::get_student_courses($student_id);
        $student_course_ids = array_map(function($course) {
            return $course->id;
        }, $student_courses);
    }
}

// Get all courses for the dropdown
$all_courses = Student_Management_System_DB::get_courses(array('limit' => 500));

// Get intake years
$intake_years = Student_Management_System_DB::get_intake_years();

// Get school logo
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');
?>

<div class="wrap">
    <div class="sms-admin-container">
        <div class="sms-admin-header d-flex justify-content-between align-items-center">
            <div>
                <h1><?php echo esc_html($page_title); ?></h1>
                <p class="text-muted">Enter student details below</p>
            </div>
            <div>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px;">
            </div>
        </div>
        
        <div class="colorful-header">
            <h2><?php echo $is_edit ? 'Update Student Information' : 'Register New Student'; ?></h2>
            <p><?php echo $is_edit ? 'Edit student information and assigned courses' : 'Complete the form to register a new student'; ?></p>
        </div>

        <!-- Student Type Selection Tabs -->
        <?php if (!$is_edit): ?>
        <ul class="nav nav-tabs mb-4" id="studentTypeTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="new-student-tab" data-bs-toggle="tab" data-bs-target="#new-student" type="button" role="tab" aria-controls="new-student" aria-selected="true">
                    <i class="fas fa-user-plus me-2"></i> New Student
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="returning-student-tab" data-bs-toggle="tab" data-bs-target="#returning-student" type="button" role="tab" aria-controls="returning-student" aria-selected="false">
                    <i class="fas fa-user-graduate me-2"></i> Returning Student
                </button>
            </li>
        </ul>
        <?php endif; ?>
        
        <div id="response_message"></div>

        <div class="tab-content" id="studentTypeContent">
            <div class="tab-pane fade show active" id="new-student" role="tabpanel" aria-labelledby="new-student-tab">
                <form id="<?php echo $is_edit ? 'update_student_form' : 'add_student_form'; ?>" class="sms-form-container">
                    <?php if ($is_edit): ?>
                    <input type="hidden" name="student_id" value="<?php echo esc_attr($student_id); ?>">
                    <?php endif; ?>

                    <input type="hidden" name="student_type" value="new" id="student_type">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required 
                                    value="<?php echo $is_edit ? esc_attr($student->full_name) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="passport" class="form-label">Student Passport</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="passport" name="passport" 
                                        value="<?php echo $is_edit ? esc_attr($student->passport) : ''; ?>">
                                    <button class="btn btn-secondary" type="button" id="passport_upload">Upload</button>
                                </div>
                                <div class="passport-preview-container mt-2">
                                    <img id="passport_preview" src="<?php echo $is_edit && !empty($student->passport) ? esc_url($student->passport) : ''; ?>" 
                                        class="passport-preview" style="<?php echo $is_edit && !empty($student->passport) ? '' : 'display: none;'; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="program" class="form-label">Program Enrolled <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="program" name="program" required 
                                    value="<?php echo $is_edit ? esc_attr($student->program) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="intake" class="form-label">Intake <span class="text-danger">*</span></label>
                                <select class="form-select" id="intake" name="intake" required>
                                    <option value="">Select Intake</option>
                                    <?php foreach ($intake_years as $year): ?>
                                        <option value="<?php echo esc_attr($year); ?>" <?php echo $is_edit && $student->intake === $year ? 'selected' : ''; ?>>
                                            <?php echo esc_html($year); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="department" name="department" required 
                                    value="<?php echo $is_edit ? esc_attr($student->department) : ''; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" required 
                                    value="<?php echo $is_edit ? esc_attr($student->phone_number) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="whatsapp_contact" class="form-label">WhatsApp Contact <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="whatsapp_contact" name="whatsapp_contact" required 
                                    value="<?php echo $is_edit ? esc_attr($student->whatsapp_contact) : ''; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sex" class="form-label">Sex <span class="text-danger">*</span></label>
                                <select class="form-select" id="sex" name="sex" required>
                                    <option value="">Select Sex</option>
                                    <option value="Male" <?php echo $is_edit && $student->sex === 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $is_edit && $student->sex === 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo $is_edit && $student->sex === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required 
                                    value="<?php echo $is_edit ? esc_attr($student->date_of_birth) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="place_of_birth" class="form-label">Place of Birth <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" required 
                                    value="<?php echo $is_edit ? esc_attr($student->place_of_birth) : ''; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo $is_edit ? esc_textarea($student->address) : ''; ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nationality" class="form-label">Nationality <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nationality" name="nationality" required 
                                            value="<?php echo $is_edit ? esc_attr($student->nationality) : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="city" name="city" required 
                                            value="<?php echo $is_edit ? esc_attr($student->city) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="state_of_origin" class="form-label">State of Origin <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="state_of_origin" name="state_of_origin" required 
                                    value="<?php echo $is_edit ? esc_attr($student->state_of_origin) : ''; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="occupation" class="form-label">Occupation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="occupation" name="occupation" required 
                                    value="<?php echo $is_edit ? esc_attr($student->occupation) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="marital_status" class="form-label">Marital Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="marital_status" name="marital_status" required>
                                    <option value="">Select Marital Status</option>
                                    <option value="Single" <?php echo $is_edit && $student->marital_status === 'Single' ? 'selected' : ''; ?>>Single</option>
                                    <option value="Married" <?php echo $is_edit && $student->marital_status === 'Married' ? 'selected' : ''; ?>>Married</option>
                                    <option value="Divorced" <?php echo $is_edit && $student->marital_status === 'Divorced' ? 'selected' : ''; ?>>Divorced</option>
                                    <option value="Widowed" <?php echo $is_edit && $student->marital_status === 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sponsor_type" class="form-label">Sponsor Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="sponsor_type" name="sponsor_type" required>
                                    <option value="">Select Sponsor Type</option>
                                    <option value="Self" <?php echo $is_edit && $student->sponsor_type === 'Self' ? 'selected' : ''; ?>>Self</option>
                                    <option value="Parent" <?php echo $is_edit && $student->sponsor_type === 'Parent' ? 'selected' : ''; ?>>Parent</option>
                                    <option value="Guardian" <?php echo $is_edit && $student->sponsor_type === 'Guardian' ? 'selected' : ''; ?>>Guardian</option>
                                    <option value="Organization" <?php echo $is_edit && $student->sponsor_type === 'Organization' ? 'selected' : ''; ?>>Organization</option>
                                    <option value="Scholarship" <?php echo $is_edit && $student->sponsor_type === 'Scholarship' ? 'selected' : ''; ?>>Scholarship</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Active Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required 
                                    value="<?php echo $is_edit ? esc_attr($student->email) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nrc_passport" class="form-label">NRC/Passport <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nrc_passport" name="nrc_passport" required 
                                    value="<?php echo $is_edit ? esc_attr($student->nrc_passport) : ''; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h4>Registered Courses</h4>
                        <p class="text-muted">Select courses for this student</p>
                        
                        <?php if (!empty($all_courses)): ?>
                            <div class="row">
                                <?php foreach ($all_courses as $course): ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="<?php echo esc_attr($course->id); ?>" 
                                                id="course_<?php echo esc_attr($course->id); ?>" name="courses[]"
                                                <?php echo $is_edit && in_array($course->id, $student_course_ids ?? array()) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="course_<?php echo esc_attr($course->id); ?>">
                                                <?php echo esc_html($course->course_code . ' - ' . $course->course_title); ?> (<?php echo esc_html($course->credit_unit); ?> units)
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No courses available. Please <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-manage-courses'); ?>">add courses</a> first.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="text-end">
                        <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-manage-students'); ?>" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary"><?php echo esc_html($submit_button_text); ?></button>
                    </div>
                </form>
            </div>
            
            <div class="tab-pane fade" id="returning-student" role="tabpanel" aria-labelledby="returning-student-tab">
                <!-- This is basically the same form, but with the student_type set to "returning" -->
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i> Use this form to register returning students. All required information is the same.
                </div>
                
                <form id="add_returning_student_form" class="sms-form-container">
                    <input type="hidden" name="student_type" value="returning">
                    
                    <!-- Same fields as new student form -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="returning_full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_full_name" name="full_name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_passport" class="form-label">Student Passport</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="returning_passport" name="passport">
                                    <button class="btn btn-secondary" type="button" id="returning_passport_upload">Upload</button>
                                </div>
                                <div class="passport-preview-container mt-2">
                                    <img id="returning_passport_preview" src="" class="passport-preview" style="display: none;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_program" class="form-label">Program Enrolled <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_program" name="program" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_intake" class="form-label">Intake <span class="text-danger">*</span></label>
                                <select class="form-select" id="returning_intake" name="intake" required>
                                    <option value="">Select Intake</option>
                                    <?php foreach ($intake_years as $year): ?>
                                        <option value="<?php echo esc_attr($year); ?>"><?php echo esc_html($year); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_department" class="form-label">Department <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_department" name="department" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="returning_phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_phone_number" name="phone_number" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="returning_whatsapp_contact" class="form-label">WhatsApp Contact <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_whatsapp_contact" name="whatsapp_contact" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_sex" class="form-label">Sex <span class="text-danger">*</span></label>
                                <select class="form-select" id="returning_sex" name="sex" required>
                                    <option value="">Select Sex</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="returning_date_of_birth" name="date_of_birth" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_place_of_birth" class="form-label">Place of Birth <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_place_of_birth" name="place_of_birth" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="returning_address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="returning_address" name="address" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="returning_nationality" class="form-label">Nationality <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="returning_nationality" name="nationality" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="returning_city" class="form-label">City <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="returning_city" name="city" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="returning_state_of_origin" class="form-label">State of Origin <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_state_of_origin" name="state_of_origin" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_occupation" class="form-label">Occupation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_occupation" name="occupation" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_marital_status" class="form-label">Marital Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="returning_marital_status" name="marital_status" required>
                                    <option value="">Select Marital Status</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Divorced">Divorced</option>
                                    <option value="Widowed">Widowed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="returning_sponsor_type" class="form-label">Sponsor Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="returning_sponsor_type" name="sponsor_type" required>
                                    <option value="">Select Sponsor Type</option>
                                    <option value="Self">Self</option>
                                    <option value="Parent">Parent</option>
                                    <option value="Guardian">Guardian</option>
                                    <option value="Organization">Organization</option>
                                    <option value="Scholarship">Scholarship</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="returning_email" class="form-label">Active Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="returning_email" name="email" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="returning_nrc_passport" class="form-label">NRC/Passport <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="returning_nrc_passport" name="nrc_passport" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h4>Registered Courses</h4>
                        <p class="text-muted">Select courses for this student</p>
                        
                        <?php if (!empty($all_courses)): ?>
                            <div class="row">
                                <?php foreach ($all_courses as $course): ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="<?php echo esc_attr($course->id); ?>" 
                                                id="returning_course_<?php echo esc_attr($course->id); ?>" name="courses[]">
                                            <label class="form-check-label" for="returning_course_<?php echo esc_attr($course->id); ?>">
                                                <?php echo esc_html($course->course_code . ' - ' . $course->course_title); ?> (<?php echo esc_html($course->credit_unit); ?> units)
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No courses available. Please <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-manage-courses'); ?>">add courses</a> first.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="text-end">
                        <button type="button" class="btn btn-secondary me-2" id="switch_to_new_student">Back to New Student</button>
                        <button type="submit" class="btn btn-primary">Save Student</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Print container for student registration form -->
        <div id="print_container" class="mt-4"></div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Switch to New Student tab when button is clicked
    $('#switch_to_new_student').on('click', function() {
        $('#new-student-tab').tab('show');
    });
    
    // Returning student form submission
    $('#add_returning_student_form').on('submit', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        var formData = $form.serialize();
        
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
        
        $.ajax({
            url: sms_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=sms_add_student&nonce=' + sms_ajax.nonce,
            success: function(response) {
                if (response.success) {
                    // Show success message
                    $('#response_message').html(`
                        <div class="alert alert-success">
                            Student added successfully with Portlet Code: <strong>${response.data.portlet_code}</strong>
                        </div>
                    `);
                    
                    // Generate print view
                    generatePrintView(response.data);
                    
                    // Reset form
                    $form[0].reset();
                    $('#returning_passport_preview').attr('src', '').hide();
                    
                    // Switch to new student tab to show the message
                    $('#new-student-tab').tab('show');
                } else {
                    $('#response_message').html(`
                        <div class="alert alert-danger">
                            Error: ${response.data}
                        </div>
                    `);
                    // Switch to new student tab to show the message
                    $('#new-student-tab').tab('show');
                }
            },
            error: function() {
                $('#response_message').html(`
                    <div class="alert alert-danger">
                        Error: Server error occurred.
                    </div>
                `);
                // Switch to new student tab to show the message
                $('#new-student-tab').tab('show');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html('Save Student');
                $('html, body').animate({
                    scrollTop: $("#response_message").offset().top - 50
                }, 500);
            }
        });
    });
    
    // File upload for returning student passport
    $('#returning_passport_upload').on('click', function(e) {
        e.preventDefault();
        
        var mediaUploader = wp.media({
            title: 'Select Student Passport',
            button: {
                text: 'Use this image'
            },
            multiple: false
        });
        
        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#returning_passport').val(attachment.url);
            $('#returning_passport_preview').attr('src', attachment.url).show();
        });
        
        mediaUploader.open();
    });
});
</script>
