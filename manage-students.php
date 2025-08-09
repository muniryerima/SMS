<?php
/**
 * Manage Students
 *
 * @since      1.0.0
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Get pagination parameters
$paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$per_page = 20;
$offset = ($paged - 1) * $per_page;

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
$intake_filter = isset($_GET['intake_filter']) ? sanitize_text_field($_GET['intake_filter']) : '';
$program_filter = isset($_GET['program_filter']) ? sanitize_text_field($_GET['program_filter']) : '';
$department_filter = isset($_GET['department_filter']) ? sanitize_text_field($_GET['department_filter']) : '';

// Get students
$students = Student_Management_System_DB::get_students(array(
    'limit' => $per_page,
    'offset' => $offset,
    'search' => $search,
    'intake' => $intake_filter,
    'program' => $program_filter,
    'department' => $department_filter
));

// Get total students for pagination
$total_students = Student_Management_System_DB::count_students(array(
    'search' => $search,
    'intake' => $intake_filter,
    'program' => $program_filter,
    'department' => $department_filter
));

$total_pages = ceil($total_students / $per_page);

// Get unique intakes, programs, and departments for filters
global $wpdb;
$table_name = $wpdb->prefix . 'sms_students';
$intakes = $wpdb->get_col("SELECT DISTINCT intake FROM $table_name ORDER BY intake");
$programs = $wpdb->get_col("SELECT DISTINCT program FROM $table_name ORDER BY program");
$departments = $wpdb->get_col("SELECT DISTINCT department FROM $table_name ORDER BY department");

// Get school information
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');
$school_name = Student_Management_System_DB::get_setting('school_name', 'Our School');
?>

<div class="wrap">
    <div class="sms-admin-container">
        <div class="sms-admin-header d-flex justify-content-between align-items-center">
            <div>
                <h1>Manage Students</h1>
                <p class="text-muted">View, edit or delete student records</p>
            </div>
            <div>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px;">
            </div>
        </div>

        <div class="d-flex justify-content-between mb-4">
            <div>
                <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-add-student'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
            </div>
            <div>
                <span class="badge bg-primary fs-6 me-2">Total: <?php echo esc_html($total_students); ?> students</span>
            </div>
        </div>

        <!-- Search and Filter Form -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title h5 mb-0">Search & Filter Students</h3>
            </div>
            <div class="card-body">
                <form method="get" action="">
                    <input type="hidden" name="page" value="<?php echo esc_attr($this->plugin_name . '-manage-students'); ?>">
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" placeholder="Name, Email, Portlet Code" value="<?php echo esc_attr($search); ?>">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="intake_filter" class="form-label">Intake</label>
                            <select class="form-select" id="intake_filter" name="intake_filter">
                                <option value="">All Intakes</option>
                                <?php foreach ($intakes as $intake): ?>
                                    <option value="<?php echo esc_attr($intake); ?>" <?php selected($intake_filter, $intake); ?>>
                                        <?php echo esc_html($intake); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="program_filter" class="form-label">Program</label>
                            <select class="form-select" id="program_filter" name="program_filter">
                                <option value="">All Programs</option>
                                <?php foreach ($programs as $program): ?>
                                    <option value="<?php echo esc_attr($program); ?>" <?php selected($program_filter, $program); ?>>
                                        <?php echo esc_html($program); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="department_filter" class="form-label">Department</label>
                            <select class="form-select" id="department_filter" name="department_filter">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $department): ?>
                                    <option value="<?php echo esc_attr($department); ?>" <?php selected($department_filter, $department); ?>>
                                        <?php echo esc_html($department); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-manage-students'); ?>" class="btn btn-secondary me-2">Reset</a>
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Students Table -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title h5 mb-0">
                    Student Records
                    <?php if (!empty($search) || !empty($intake_filter) || !empty($program_filter) || !empty($department_filter)): ?>
                        <span class="badge bg-info ms-2">Filtered</span>
                    <?php endif; ?>
                </h3>
            </div>
            <div class="card-body">
                <?php if (empty($students)): ?>
                    <div class="alert alert-info">
                        No students found. <?php echo !empty($search) || !empty($intake_filter) || !empty($program_filter) || !empty($department_filter) ? 'Try different search criteria.' : ''; ?>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Portlet Code</th>
                                    <th>Full Name</th>
                                    <th>Program</th>
                                    <th>Intake</th>
                                    <th>Department</th>
                                    <th>Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo esc_html($student->portlet_code); ?></td>
                                        <td>
                                            <?php echo esc_html($student->full_name); ?>
                                            <?php if (!empty($student->passport)): ?>
                                                <i class="fas fa-id-card text-success ms-1" title="Has passport photo"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo esc_html($student->program); ?></td>
                                        <td><?php echo esc_html($student->intake); ?></td>
                                        <td><?php echo esc_html($student->department); ?></td>
                                        <td>
                                            <small>
                                                <i class="fas fa-phone-alt me-1"></i> <?php echo esc_html($student->phone_number); ?><br>
                                                <i class="fas fa-envelope me-1"></i> <?php echo esc_html($student->email); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-add-student&student_id=' . $student->id); ?>" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-info view-student" data-id="<?php echo esc_attr($student->id); ?>" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger delete-student" data-id="<?php echo esc_attr($student->id); ?>" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($paged > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo add_query_arg('paged', $paged - 1); ?>" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i === $paged ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?php echo add_query_arg('paged', $i); ?>">
                                            <?php echo esc_html($i); ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($paged < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo add_query_arg('paged', $paged + 1); ?>" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Student Details Modal -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-labelledby="studentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="studentDetailsModalLabel">Student Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="student_details_content">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading student details...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="print_student_details">Print Details</button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // View Student Details
    $('.view-student').on('click', function() {
        var studentId = $(this).data('id');
        var modal = $('#studentDetailsModal');
        
        // Reset content
        $('#student_details_content').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading student details...</p>
            </div>
        `);
        
        // Show modal
        modal.modal('show');
        
        // Fetch student details
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'sms_get_student_details',
                student_id: studentId,
                nonce: sms_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Format the student details
                    var student = response.data.student;
                    var courses = response.data.courses;
                    
                    var coursesList = '';
                    if (courses.length > 0) {
                        coursesList = '<ul class="list-group">';
                        courses.forEach(function(course) {
                            coursesList += `<li class="list-group-item d-flex justify-content-between align-items-center">
                                ${course.course_code} - ${course.course_title}
                                <span class="badge bg-primary rounded-pill">${course.credit_unit} units</span>
                            </li>`;
                        });
                        coursesList += '</ul>';
                    } else {
                        coursesList = '<p class="text-muted">No courses registered</p>';
                    }
                    
                    var html = `
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <h4>${student.full_name}</h4>
                                <p class="text-muted mb-1">Portlet Code: <strong>${student.portlet_code}</strong></p>
                                <p class="text-muted mb-1">Program: ${student.program}</p>
                                <p class="text-muted mb-1">Intake: ${student.intake}</p>
                                <p class="text-muted mb-1">Department: ${student.department}</p>
                            </div>
                            <div class="col-md-4 text-center">
                                ${student.passport ? `<img src="${student.passport}" alt="Student Passport" class="img-thumbnail" style="max-width: 150px;">` : 
                                '<div class="border p-4 text-center text-muted"><i class="fas fa-user fa-3x mb-2"></i><br>No passport</div>'}
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="border-bottom pb-2">Personal Information</h5>
                                <p class="mb-1"><strong>Sex:</strong> ${student.sex}</p>
                                <p class="mb-1"><strong>Date of Birth:</strong> ${student.date_of_birth}</p>
                                <p class="mb-1"><strong>Place of Birth:</strong> ${student.place_of_birth}</p>
                                <p class="mb-1"><strong>Nationality:</strong> ${student.nationality}</p>
                                <p class="mb-1"><strong>State of Origin:</strong> ${student.state_of_origin}</p>
                                <p class="mb-1"><strong>City:</strong> ${student.city}</p>
                                <p class="mb-1"><strong>Address:</strong> ${student.address}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="border-bottom pb-2">Contact & Other Details</h5>
                                <p class="mb-1"><strong>Phone Number:</strong> ${student.phone_number}</p>
                                <p class="mb-1"><strong>Email:</strong> ${student.email}</p>
                                <p class="mb-1"><strong>WhatsApp:</strong> ${student.whatsapp_contact}</p>
                                <p class="mb-1"><strong>Occupation:</strong> ${student.occupation}</p>
                                <p class="mb-1"><strong>Marital Status:</strong> ${student.marital_status}</p>
                                <p class="mb-1"><strong>Sponsor Type:</strong> ${student.sponsor_type}</p>
                                <p class="mb-1"><strong>NRC/Passport:</strong> ${student.nrc_passport}</p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2">Registered Courses</h5>
                                ${coursesList}
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button class="btn btn-success view-registration-form" data-id="${student.id}">
                                <i class="fas fa-file-alt"></i> View Registration Form
                            </button>
                        </div>
                    `;
                    
                    $('#student_details_content').html(html);
                } else {
                    $('#student_details_content').html(`
                        <div class="alert alert-danger">
                            Error: ${response.data}
                        </div>
                    `);
                }
            },
            error: function() {
                $('#student_details_content').html(`
                    <div class="alert alert-danger">
                        Error: Failed to load student details. Please try again.
                    </div>
                `);
            }
        });
    });
    
    // Print Student Details
    $('#print_student_details').on('click', function() {
        var printContent = $('#student_details_content').html();
        var printWindow = window.open('', '_blank');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Student Details</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body {
                        font-size: 12pt;
                        padding: 20px;
                    }
                    @media print {
                        @page {
                            size: A4;
                            margin: 1cm;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="container py-4">
                    <h1 class="text-center mb-4">Student Details</h1>
                    ${printContent}
                </div>
            </body>
            </html>
        `);
        
        printWindow.document.close();
        
        setTimeout(function() {
            printWindow.print();
        }, 500);
    });
    
    // View Registration Form
    $(document).on('click', '.view-registration-form', function() {
        var studentId = $(this).data('id');
        var url = ajaxurl + '?action=sms_view_registration_form&student_id=' + studentId;
        var win = window.open(url, '_blank');
        win.focus();
    });
});
</script>

<?php
// Create AJAX function to get student details
add_action('wp_ajax_sms_get_student_details', function() {
    // Verify nonce
    check_ajax_referer('sms_nonce', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Permission denied');
    }
    
    $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
    
    if ($student_id <= 0) {
        wp_send_json_error('Invalid student ID');
    }
    
    $student = Student_Management_System_DB::get_student($student_id);
    
    if (!$student) {
        wp_send_json_error('Student not found');
    }
    
    $courses = Student_Management_System_DB::get_student_courses($student_id);
    
    wp_send_json_success(array(
        'student' => $student,
        'courses' => $courses
    ));
});

// AJAX handler for viewing registration form
add_action('wp_ajax_sms_view_registration_form', function() {
    $student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
    
    if ($student_id <= 0) {
        die('Invalid student ID');
    }
    
    $student = Student_Management_System_DB::get_student($student_id);
    if (!$student) {
        die('Student not found');
    }

    $school_name = Student_Management_System_DB::get_setting('school_name', 'Our School');
    $school_logo = Student_Management_System_DB::get_setting('school_logo');
    $school_address = Student_Management_System_DB::get_setting('school_address', '');
    $school_contact = Student_Management_System_DB::get_setting('school_contact', '');
    $registration_date = date('F j, Y', strtotime($student->date_created));
    
    header('Content-Type: text/html');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Student Registration Form - <?php echo esc_html($student->full_name); ?></title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }
            .header {
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 2px solid #0066cc;
                padding-bottom: 20px;
            }
            .school-name {
                font-size: 24px;
                font-weight: bold;
                color: #0066cc;
                margin-bottom: 5px;
            }
            .school-details {
                font-size: 14px;
                color: #666;
                margin-bottom: 20px;
            }
            .form-title {
                text-align: center;
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 30px;
                color: #0066cc;
            }
            .student-info {
                margin-bottom: 30px;
            }
            .section-title {
                font-weight: bold;
                background-color: #f0f0f0;
                padding: 5px 10px;
                margin: 15px 0 10px 0;
                border-left: 4px solid #0066cc;
            }
            .info-row {
                display: flex;
                margin-bottom: 8px;
            }
            .info-label {
                font-weight: bold;
                width: 200px;
            }
            .info-value {
                flex: 1;
            }
            .passport-photo {
                float: right;
                margin-left: 20px;
                margin-bottom: 20px;
                border: 1px solid #ddd;
                padding: 5px;
                max-width: 150px;
                max-height: 180px;
            }
            .footer {
                margin-top: 40px;
                text-align: right;
                font-size: 12px;
                color: #666;
                border-top: 1px solid #ddd;
                padding-top: 10px;
            }
            .signature-area {
                margin-top: 50px;
                display: flex;
                justify-content: space-between;
            }
            .signature-box {
                width: 250px;
                border-top: 1px solid #333;
                text-align: center;
                padding-top: 5px;
                font-size: 12px;
            }
            @media print {
                body {
                    padding: 0;
                }
                .no-print {
                    display: none;
                }
            }
        </style>
    </head>
    <body>
        <div class="header">
            <?php if ($school_logo): ?>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px; margin-bottom: 10px;">
            <?php endif; ?>
            <div class="school-name"><?php echo esc_html($school_name); ?></div>
            <?php if ($school_address): ?>
                <div class="school-details"><?php echo esc_html($school_address); ?></div>
            <?php endif; ?>
            <?php if ($school_contact): ?>
                <div class="school-details"><?php echo esc_html($school_contact); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-title">STUDENT REGISTRATION FORM</div>

        <div class="student-info">
            <?php if ($student->passport): ?>
                <img src="<?php echo esc_url($student->passport); ?>" alt="Passport Photo" class="passport-photo">
            <?php endif; ?>

            <div class="section-title">PERSONAL INFORMATION</div>
            <div class="info-row">
                <div class="info-label">Full Name:</div>
                <div class="info-value"><?php echo esc_html($student->full_name); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Portlet Code:</div>
                <div class="info-value"><?php echo esc_html($student->portlet_code); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Date of Birth:</div>
                <div class="info-value"><?php echo esc_html($student->date_of_birth); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Place of Birth:</div>
                <div class="info-value"><?php echo esc_html($student->place_of_birth); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Sex:</div>
                <div class="info-value"><?php echo esc_html($student->sex); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Nationality:</div>
                <div class="info-value"><?php echo esc_html($student->nationality); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">State of Origin:</div>
                <div class="info-value"><?php echo esc_html($student->state_of_origin); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Marital Status:</div>
                <div class="info-value"><?php echo esc_html($student->marital_status); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">NRC/Passport:</div>
                <div class="info-value"><?php echo esc_html($student->nrc_passport); ?></div>
            </div>

            <div class="section-title">CONTACT INFORMATION</div>
            <div class="info-row">
                <div class="info-label">Address:</div>
                <div class="info-value"><?php echo esc_html($student->address); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">City:</div>
                <div class="info-value"><?php echo esc_html($student->city); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone Number:</div>
                <div class="info-value"><?php echo esc_html($student->phone_number); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value"><?php echo esc_html($student->email); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">WhatsApp Contact:</div>
                <div class="info-value"><?php echo esc_html($student->whatsapp_contact); ?></div>
            </div>

            <div class="section-title">ACADEMIC INFORMATION</div>
            <div class="info-row">
                <div class="info-label">Program:</div>
                <div class="info-value"><?php echo esc_html($student->program); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Department:</div>
                <div class="info-value"><?php echo esc_html($student->department); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Intake:</div>
                <div class="info-value"><?php echo esc_html($student->intake); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Sponsor Type:</div>
                <div class="info-value"><?php echo esc_html($student->sponsor_type); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Occupation:</div>
                <div class="info-value"><?php echo esc_html($student->occupation); ?></div>
            </div>
        </div>

        <div class="signature-area">
            <div class="signature-box">Student's Signature</div>
            <div class="signature-box">Registration Officer</div>
        </div>

        <div class="footer">
            Registration Date: <?php echo $registration_date; ?> | Generated by <?php echo esc_html($school_name); ?> Student Management System
        </div>

        <div class="no-print" style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()" style="padding: 8px 15px; background: #0066cc; color: white; border: none; cursor: pointer;">Print Form</button>
            <button onclick="window.close()" style="padding: 8px 15px; background: #cc0000; color: white; border: none; cursor: pointer; margin-left: 10px;">Close</button>
        </div>
    </body>
    </html>
    <?php
    exit;
});