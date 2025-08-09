<?php
/**
 * Manage Courses
 *
 * @since      1.0.0
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Get pagination parameters
$paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$per_page = 50;
$offset = ($paged - 1) * $per_page;

// Get search parameter
$search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';

// Get courses
$courses = Student_Management_System_DB::get_courses(array(
    'limit' => $per_page,
    'offset' => $offset,
    'search' => $search
));

// Get total courses for pagination
$total_courses = Student_Management_System_DB::count_courses(array(
    'search' => $search
));

$total_pages = ceil($total_courses / $per_page);

// Get school logo
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');
?>

<div class="wrap">
    <div class="sms-admin-container">
        <div class="sms-admin-header d-flex justify-content-between align-items-center">
            <div>
                <h1>Manage Courses</h1>
                <p class="text-muted">Add, edit or delete courses</p>
            </div>
            <div>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px;">
            </div>
        </div>

        <div class="colorful-header">
            <h2>Course Management</h2>
            <p>Manage all courses that students can be enrolled in</p>
        </div>

        <div class="row">
            <div class="col-md-4">
                <!-- Add Course Form -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title h5 mb-0">Add New Course</h3>
                    </div>
                    <div class="card-body">
                        <div id="course_response_message"></div>

                        <form id="add_course_form">
                            <div class="mb-3">
                                <label for="course_code" class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="course_code" name="course_code" required>
                                <small class="text-muted">E.g., CS101, MTH202</small>
                            </div>
                            <div class="mb-3">
                                <label for="course_title" class="form-label">Course Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="course_title" name="course_title" required>
                                <small class="text-muted">E.g., Introduction to Computer Science</small>
                            </div>
                            <div class="mb-3">
                                <label for="credit_unit" class="form-label">Credit Units <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="credit_unit" name="credit_unit" min="1" max="12" required>
                                <small class="text-muted">Number of credit units for this course</small>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Add Course</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <!-- Courses Table -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title h5 mb-0">Course List</h3>
                            <span class="badge bg-primary fs-6"><?php echo esc_html($total_courses); ?> courses</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Search Form -->
                        <form method="get" action="" class="mb-4">
                            <input type="hidden" name="page" value="<?php echo esc_attr($this->plugin_name . '-manage-courses'); ?>">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search courses by code or title" value="<?php echo esc_attr($search); ?>">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <?php if (!empty($search)): ?>
                                    <a href="<?php echo admin_url('admin.php?page=' . $this->plugin_name . '-manage-courses'); ?>" class="btn btn-outline-secondary">Clear</a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <?php if (empty($courses)): ?>
                            <div class="alert alert-info">
                                No courses found. <?php echo !empty($search) ? 'Try a different search term.' : 'Start by adding a course.'; ?>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped" id="courses_table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credit Units</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($courses as $course): ?>
                                            <tr id="course-<?php echo esc_attr($course->id); ?>">
                                                <td><?php echo esc_html($course->course_code); ?></td>
                                                <td><?php echo esc_html($course->course_title); ?></td>
                                                <td><?php echo esc_html($course->credit_unit); ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button class="btn btn-sm btn-primary edit-course" 
                                                                data-id="<?php echo esc_attr($course->id); ?>" 
                                                                data-code="<?php echo esc_attr($course->course_code); ?>" 
                                                                data-title="<?php echo esc_attr($course->course_title); ?>" 
                                                                data-unit="<?php echo esc_attr($course->credit_unit); ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger delete-course" data-id="<?php echo esc_attr($course->id); ?>">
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
    </div>
</div>

<!-- Edit Course Modal -->
<div class="modal fade" id="edit_course_modal" tabindex="-1" aria-labelledby="editCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editCourseModalLabel">Edit Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="edit_course_error"></div>
                <form id="edit_course_form">
                    <input type="hidden" id="edit_course_id" name="course_id">
                    <div class="mb-3">
                        <label for="edit_course_code" class="form-label">Course Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_course_code" name="course_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_course_title" class="form-label">Course Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_course_title" name="course_title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_credit_unit" class="form-label">Credit Units <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_credit_unit" name="credit_unit" min="1" max="12" required>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
