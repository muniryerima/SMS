<?php
/**
 * Upload Results
 *
 * @since 1.0.0
 */

if (!defined('WPINC')) {
    die;
}

$all_courses = Student_Management_System_DB::get_courses(['limit' => 500]);
$intake_years = Student_Management_System_DB::get_intake_years();
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');

global $wpdb;
$results_table = $wpdb->prefix . 'sms_results';
$students_table = $wpdb->prefix . 'sms_students';
$courses_table = $wpdb->prefix . 'sms_courses';

$recent_results = $wpdb->get_results("
    SELECT r.*, s.full_name, s.portlet_code, c.course_code, c.course_title 
    FROM $results_table r
    JOIN $students_table s ON r.student_id = s.id
    JOIN $courses_table c ON r.course_id = c.id
    ORDER BY r.created_at DESC
    LIMIT 10
");
?>

<style>
    .sms-admin-container {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-top: 20px;
    }

    .sms-admin-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 0;
    }

    .colorful-header {
        background: linear-gradient(to right, #4facfe, #00f2fe);
        padding: 20px;
        color: #fff;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .colorful-header h2 {
        font-weight: 600;
        margin-bottom: 0;
    }

    .card {
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.04);
    }

    .nav-tabs .nav-link.active {
        background-color: #0d6efd;
        color: white;
        font-weight: 500;
    }

    .nav-tabs .nav-link {
        border-radius: 8px 8px 0 0;
        margin-right: 8px;
    }

    .table th, .table td {
        vertical-align: middle;
    }

    .badge {
        font-size: 90%;
    }

    #recent_results_table {
        font-size: 14px;
    }

    pre {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 10px;
        border-radius: 6px;
    }
</style>

<div class="wrap">
    <div class="sms-admin-container">
        <div class="sms-admin-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Upload Results</h1>
                <p class="text-muted">Upload student results individually or in bulk</p>
            </div>
            <div>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px; border-radius: 8px;">
            </div>
        </div>

        <div class="colorful-header">
            <h2>Student Result Management</h2>
            <p>Upload and manage student examination results</p>
        </div>

        <ul class="nav nav-tabs mb-4" id="resultUploadTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="single-upload-tab" data-bs-toggle="tab" data-bs-target="#single-upload" type="button" role="tab" aria-controls="single-upload" aria-selected="true">
                    <i class="fas fa-user me-2"></i> Single Upload
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="bulk-upload-tab" data-bs-toggle="tab" data-bs-target="#bulk-upload" type="button" role="tab" aria-controls="bulk-upload" aria-selected="false">
                    <i class="fas fa-users me-2"></i> Bulk Upload (CSV)
                </button>
            </li>
        </ul>

        <div class="tab-content" id="resultUploadContent">
            <!-- Single Upload -->
            <div class="tab-pane fade show active" id="single-upload" role="tabpanel" aria-labelledby="single-upload-tab">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h3 class="card-title h5 mb-0">Upload Individual Result</h3>
                            </div>
                            <div class="card-body">
                                <div id="result_response_message"></div>
                                <form id="upload_result_form">
                                    <!-- Portlet Code -->
                                    <div class="mb-3">
                                        <label for="portlet_code" class="form-label">Student Portlet Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="portlet_code" name="portlet_code" required>
                                        <small class="text-muted">Enter the student's unique portlet code</small>
                                    </div>

                                    <!-- Course -->
                                    <div class="mb-3">
                                        <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                                        <select class="form-select" id="course_id" name="course_id" required>
                                            <option value="">Select Course</option>
                                            <?php foreach ($all_courses as $course): ?>
                                                <option value="<?php echo esc_attr($course->id); ?>">
                                                    <?php echo esc_html($course->course_code . ' - ' . $course->course_title); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Score -->
                                    <div class="mb-3">
                                        <label for="score" class="form-label">Score <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="score" name="score" min="0" max="100" required>
                                        <small class="text-muted">Enter a score between 0 and 100</small>
                                    </div>

                                    <!-- Intake & Term -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="intake" class="form-label">Intake <span class="text-danger">*</span></label>
                                            <select class="form-select" id="intake" name="intake" required>
                                                <option value="">Select Intake</option>
                                                <?php foreach ($intake_years as $year): ?>
                                                    <option value="<?php echo esc_attr($year); ?>"><?php echo esc_html($year); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="year_term" class="form-label">Year/Term <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="year_term" name="year_term" required>
                                            <small class="text-muted">E.g., 2023/2024, Term 1</small>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Upload Result</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Results -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h3 class="card-title h5 mb-0">Recently Uploaded Results</h3>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_results)): ?>
                                    <div class="alert alert-info">No results uploaded yet.</div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="recent_results_table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Student</th>
                                                    <th>Course</th>
                                                    <th>Score</th>
                                                    <th>Grade</th>
                                                    <th>Intake/Year</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recent_results as $result): ?>
                                                    <tr>
                                                        <td><?php echo esc_html($result->full_name); ?></td>
                                                        <td><?php echo esc_html($result->course_code . ' - ' . $result->course_title); ?></td>
                                                        <td><?php echo esc_html($result->score); ?></td>
                                                        <td><span class="badge bg-<?php echo $result->grade === 'A' ? 'success' : ($result->grade === 'F' ? 'danger' : 'primary'); ?>"><?php echo esc_html($result->grade); ?></span></td>
                                                        <td><?php echo esc_html($result->intake . ' - ' . $result->year_term); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk Upload -->
            <div class="tab-pane fade" id="bulk-upload" role="tabpanel" aria-labelledby="bulk-upload-tab">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h3 class="card-title h5 mb-0">Bulk Upload Results (CSV)</h3>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-4">
                                    <h5><i class="fas fa-info-circle me-2"></i> CSV Format Instructions</h5>
                                    <p>Prepare your CSV like:</p>
                                    <ol>
                                        <li>Portlet Code</li>
                                        <li>Course Code</li>
                                        <li>Score (0-100)</li>
                                    </ol>
                                    <pre>Portlet Code,Course Code,Score
ABC12345,CS101,85
DEF67890,MTH202,72</pre>
                                    <p>
                                        <a href="#" id="download_csv_sample" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download me-1"></i> Download Sample CSV
                                        </a>
                                    </p>
                                </div>

                                <div id="bulk_result_response_message"></div>

                                <form id="upload_bulk_results_form">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="bulk_intake" class="form-label">Intake <span class="text-danger">*</span></label>
                                            <select class="form-select" id="bulk_intake" name="bulk_intake" required>
                                                <option value="">Select Intake</option>
                                                <?php foreach ($intake_years as $year): ?>
                                                    <option value="<?php echo esc_attr($year); ?>"><?php echo esc_html($year); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="bulk_year_term" class="form-label">Year/Term <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="bulk_year_term" name="bulk_year_term" required>
                                            <small class="text-muted">E.g., 2023/2024, Term 1</small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="csv_data" class="form-label">CSV Data <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="csv_data" name="csv_data" rows="10" required placeholder="Paste your CSV data here..."></textarea>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Upload Bulk Results</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
