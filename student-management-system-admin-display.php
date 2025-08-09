<?php
/**
 * Admin Dashboard Display
 * @since 1.0.0
 */

// Block direct access
if (!defined('WPINC')) {
    die;
}

// Fallback plugin slug if not within a class context
$plugin_slug = isset($this->plugin_name) ? $this->plugin_name : 'student-management-system';

// Fetch dashboard data
$total_students = Student_Management_System_DB::count_students();
$total_courses = Student_Management_System_DB::count_courses();
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');
$school_name = Student_Management_System_DB::get_setting('school_name', 'School Name');
?>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        background-color: #f4f7fa; /* Light Gray Background */
        color: #333; /* Dark Text */
        font-family: 'Segoe UI', sans-serif;
    }

    .sms-admin-container {
        padding: 30px;
        background-color: #ffffff; /* White Background */
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    .sms-admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #007bff; /* Teal Blue */
        padding-bottom: 20px;
    }

    .colorful-header {
        background: linear-gradient(90deg, #007bff, #6c757d); /* Teal Blue to Gray */
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
    }

    .sms-dashboard-cards {
        display: flex;
        gap: 20px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .sms-dashboard-card {
        flex: 1;
        min-width: 220px;
        padding: 20px;
        background-color: #e9ecef; /* Light Gray */
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .sms-dashboard-card:hover {
        transform: scale(1.05);
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
    }

    .card-icon {
        font-size: 40px;
        margin-bottom: 10px;
        color: #007bff; /* Teal Blue */
    }

    .sms-dashboard-card h3 {
        font-size: 20px;
        margin-bottom: 10px;
    }

    .card-value {
        font-size: 32px;
        font-weight: bold;
        color: #007bff; /* Teal Blue */
    }

    .dashboard-menu {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 40px;
    }

    .dashboard-menu a {
        flex: 1 1 180px;
        background-color: #007bff; /* Teal Blue */
        text-align: center;
        padding: 20px;
        border-radius: 12px;
        text-decoration: none;
        color: #ffffff;
        transition: background 0.3s ease, transform 0.3s ease;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
    }

    .dashboard-menu a:hover {
        background-color: #0056b3; /* Darker Teal Blue */
        transform: translateY(-2px);
    }

    .menu-icon {
        font-size: 28px;
        margin-bottom: 8px;
        color: #ffffff; /* White */
    }

    .sms-form-container {
        background-color: #ffffff; /* White */
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        margin-bottom: 30px;
    }

    .sms-form-container h3 {
        margin-bottom: 20px;
        color: #007bff; /* Teal Blue */
    }

    .colorful-alert {
        background-color: #e9ecef; /* Light Gray */
        padding: 20px;
        border-left: 5px solid #007bff; /* Teal Blue */
        border-radius: 12px;
    }

    .table thead {
        background-color: #007bff; /* Teal Blue */
        color: white; /* White Text */
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .col-md-6 {
        flex: 1 1 48%;
    }

    .text-end {
        text-align: right;
    }

    .btn {
        padding: 10px 15px;
        border: none;
        background-color: #007bff; /* Teal Blue */
        color: #ffffff; /* White */
        border-radius: 5px;
        text-decoration: none;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #0056b3; /* Darker Teal Blue */
    }

    .chart-container {
        margin-top: 30px;
        background-color: #ffffff; /* White */
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .search-container {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .search-input {
        padding: 10px;
        border: 1px solid #007bff; /* Teal Blue */
        border-radius: 5px;
        margin-right: 10px;
        width: 250px;
    }

    .search-button {
        padding: 10px 15px;
        border: none;
        background-color: #007bff; /* Teal Blue */
        color: #ffffff; /* White */
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .search-button:hover {
        background-color: #0056b3; /* Darker Teal Blue */
    }
</style>

<div class="wrap">
    <div class="sms-admin-container">
        <!-- Header -->
        <div class="sms-admin-header">
            <div>
                <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
                <p class="text-muted">Manage students, courses, and results</p>
            </div>
            <div>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px; border-radius: 50%;">
            </div>
        </div>

        <!-- Colorful Intro -->
        <div class="colorful-header">
            <h2><?php echo esc_html($school_name); ?> Student Management System</h2>
            <p>Version <?php echo esc_html(STUDENT_MANAGEMENT_SYSTEM_VERSION); ?></p>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" class="search-input" placeholder="Search Students or Courses..." />
            <button class="search-button">Search</button>
        </div>

        <!-- Stat Cards -->
        <div class="sms-dashboard-cards">
            <div class="sms-dashboard-card">
                <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                <h3>Total Students</h3>
                <div class="card-value"><?php echo esc_html($total_students); ?></div>
            </div>
            <div class="sms-dashboard-card">
                <div class="card-icon"><i class="fas fa-book"></i></div>
                <h3>Total Courses</h3>
                <div class="card-value"><?php echo esc_html($total_courses); ?></div>
            </div>
            <div class="sms-dashboard-card">
                <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Result Checker</h3>
                <div class="card-value">
                    <a href="<?php echo admin_url('admin.php?page=' . $plugin_slug . '-result-checker'); ?>" title="Go to Result Checker"><i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="dashboard-menu">
            <?php
            $menu_items = [
                ['Add Student', 'user-plus', 'add-student'],
                ['Manage Students', 'users', 'manage-students'],
                ['Manage Courses', 'book-open', 'manage-courses'],
                ['Upload Results', 'upload', 'upload-results'],
                ['Settings', 'cog', 'settings'],
                ['Result Checker', 'search', 'result-checker'],
            ];
            foreach ($menu_items as $item) {
                echo '<a href="' . admin_url('admin.php?page=' . $plugin_slug . '-' . $item[2]) . '">';
                echo '<div class="menu-icon"><i class="fas fa-' . $item[1] . '"></i></div>';
                echo '<div>' . $item[0] . '</div>';
                echo '</a>';
            }
            ?>
        </div>

        <!-- Recent Students and Courses -->
        <div class="row">
            <!-- Recent Students -->
            <div class="col-md-6">
                <div class="sms-form-container">
                    <h3><i class="fas fa-star me-2"></i> Recent Students</h3>
                    <?php
                    $recent_students = Student_Management_System_DB::get_students(['limit' => 5]);
                    if (!empty($recent_students)) {
                        echo '<div class="table-responsive"><table class="table table-hover">';
                        echo '<thead><tr><th>Portlet Code</th><th>Name</th><th>Program</th><th>Department</th></tr></thead><tbody>';
                        foreach ($recent_students as $student) {
                            echo '<tr>';
                            echo '<td>' . esc_html($student->portlet_code) . '</td>';
                            echo '<td>' . esc_html($student->full_name) . '</td>';
                            echo '<td>' . esc_html($student->program) . '</td>';
                            echo '<td>' . esc_html($student->department) . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table></div>';
                        echo '<div class="text-end mt-3"><a href="' . admin_url('admin.php?page=' . $plugin_slug . '-manage-students') . '" class="btn">View All Students</a></div>';
                    } else {
                        echo '<div class="alert alert-info">No students found. Start by adding a student.</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Recent Courses -->
            <div class="col-md-6">
                <div class="sms-form-container">
                    <h3><i class="fas fa-book me-2"></i> Recent Courses</h3>
                    <?php
                    $recent_courses = Student_Management_System_DB::get_courses(['limit' => 5]);
                    if (!empty($recent_courses)) {
                        echo '<div class="table-responsive"><table class="table table-hover">';
                        echo '<thead><tr><th>Course Code</th><th>Course Title</th><th>Credit Units</th></tr></thead><tbody>';
                        foreach ($recent_courses as $course) {
                            echo '<tr>';
                            echo '<td>' . esc_html($course->course_code) . '</td>';
                            echo '<td>' . esc_html($course->course_title) . '</td>';
                            echo '<td>' . esc_html($course->credit_unit) . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table></div>';
                        echo '<div class="text-end mt-3"><a href="' . admin_url('admin.php?page=' . $plugin_slug . '-manage-courses') . '" class="btn">View All Courses</a></div>';
                    } else {
                        echo '<div class="alert alert-info">No courses found. Start by adding courses.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Progression Charts -->
        <div class="chart-container">
            <h3><i class="fas fa-chart-bar me-2"></i> Student Grade Progression</h3>
            <canvas id="gradeChart"></canvas>
        </div>

        <script>
            const ctx = document.getElementById('gradeChart').getContext('2d');
            const gradeChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['January', 'February', 'March', 'April', 'May', 'June'], // Example months
                    datasets: [{
                        label: 'Student Grades',
                        data: [85, 90, 78, 92, 88, 95], // Example grades
                        backgroundColor: 'rgba(0, 123, 255, 0.2)', // Light Teal Blue
                        borderColor: '#007bff', // Teal Blue
                        borderWidth: 2,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Grades'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Months'
                            }
                        }
                    }
                }
            });
        </script>

        <!-- Quick Tips -->
        <div class="colorful-alert mt-4">
            <h4><i class="fas fa-info-circle me-2"></i> Quick Tips</h4>
            <ul>
                <li>Register new and returning students</li>
                <li>Manage courses and student enrollments</li>
                <li>Upload results individually or in bulk via CSV</li>
                <li>Configure school information and appearance settings</li>
                <li>Set up the result checker page for students</li>
            </ul>
            <p class="mb-0">Each student is assigned a unique Portlet Code used for result checking.</p>
        </div>
    </div>
</div>
