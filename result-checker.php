<?php
/**
 * Result Checker Template
 *
 * @since      1.0.0
 */

// If this file is called directly, abort.
if (!defined('WPINC') && !isset($_GET['sms_result_checker_preview'])) {
    die;
}

// Get school information
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');
$school_name = Student_Management_System_DB::get_setting('school_name', 'Apax Campus');
$school_address = Student_Management_System_DB::get_setting('school_address', '123 Education Street');
$school_phone = Student_Management_System_DB::get_setting('school_phone', '+1234567890');
$school_email = Student_Management_System_DB::get_setting('school_email', 'info@apaxcampus.com');

// Get slider images
$slider_images_json = Student_Management_System_DB::get_setting('slider_images', '[]');
$slider_images = json_decode($slider_images_json, true);
if (!is_array($slider_images) || empty($slider_images)) {
    $slider_images = array(
        'https://pixabay.com/get/g7458c6ff21163016d699fee3405140bfe75b22efb9e7fec347670b242d9195c50ca6dcb102018799e6c864edfe09e4784c2175851bae1a18616c7c1a1a4e984d_1280.jpg',
        'https://pixabay.com/get/g9fa5d95aa099a41fa38e68f8ef05c0c745f2ff4da905b0ed1544cb00ff43373493932f4dc769a3c1f4f65975186a202b548381e4cbcceff72df861f51912b392_1280.jpg',
        'https://pixabay.com/get/g2144c9e9080092d77910d312397839e4eadc32c7b627c5d873bf6e1bbf84b7cf8400313ac10997af768944d33968ae89b276b310dbfb1ca16eedca932a037112_1280.jpg',
        'https://pixabay.com/get/g0055f022dc9b8c678980ac2d490ef3dde8d9a550b2485e766052e350bc5251c8d9ca0ff19917ed117fff6e467b13e52cd17ddcc49dc39dc63d07a86989faa1e4_1280.jpg'
    );
}

// Get intake years
$intake_years = Student_Management_System_DB::get_intake_years();
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <?php if (isset($_GET['sms_result_checker_preview'])): ?>
        <title><?php echo esc_html($school_name); ?> - Result Checker</title>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php else: ?>
        <?php wp_head(); ?>
    <?php endif; ?>

    <style>
    .result-checker-container {
        background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
        color: #fff;
        font-family: 'Segoe UI', sans-serif;
        padding: 40px 20px;
        min-height: 100vh;
    }
    .school-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .school-logo {
        max-height: 100px;
        border-radius: 50%;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    .school-name {
        font-size: 32px;
        font-weight: bold;
        margin-top: 10px;
    }
    .school-motto {
        font-style: italic;
        color: #ddd;
    }
    .result-checker-form {
        background-color: #ffffff15;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        color: #fff;
    }
    .result-checker-form h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }
    .result-checker-form .form-control,
    .result-checker-form .form-select {
        background-color: #fff;
        color: #000;
        border: 1px solid #ccc;
        border-radius: 8px;
    }
    .result-checker-form .btn-check-result {
        background-color: #f9a825;
        color: #000;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        transition: background 0.3s ease;
    }
    .result-checker-form .btn-check-result:hover {
        background-color: #fbc02d;
    }
    .result-checker-slider {
        margin-bottom: 30px;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .result-checker-slider .slide {
        height: 200px;
        background-size: cover;
        background-position: center;
        animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }
    .fade-in {
        animation: fadeIn ease 1s;
    }
    .school-info {
        background-color: #ffffff10;
        padding: 20px;
        border-radius: 10px;
        margin-top: 20px;
    }
    .school-info h3 {
        border-bottom: 1px solid #fff;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }
    .school-contact p {
        margin: 5px 0;
        color: #e0e0e0;
    }
    .social-icons {
        margin-top: 15px;
    }
    .social-icon {
        margin-right: 10px;
        font-size: 18px;
        color: #fff;
        transition: color 0.3s;
    }
    .social-icon:hover {
        color: #f9a825;
    }
    @media (max-width: 768px) {
        .result-checker-content {
            flex-direction: column;
        }
        .result-checker-left,
        .result-checker-right {
            width: 100%;
        }
    }
    </style>
</head>

<body <?php body_class(); ?>>

<div class="result-checker-container">
    <div class="result-checker-wrapper">
        <div class="school-header">
            <img src="<?php echo esc_url($school_logo); ?>" alt="<?php echo esc_attr($school_name); ?> Logo" class="school-logo" id="school_logo">
            <div class="school-name" id="school_name"><?php echo esc_html($school_name); ?></div>
            <div class="school-motto">Excellence in Education</div>
        </div>
        
        <div class="result-checker-content d-flex flex-wrap gap-4 justify-content-between">
            <div class="result-checker-left flex-fill">
                <div class="result-checker-slider">
                    <?php foreach ($slider_images as $index => $image): ?>
                        <div class="slide" style="background-image: url('<?php echo esc_url($image); ?>'); <?php echo $index === 0 ? 'display: block;' : 'display: none;'; ?>"></div>
                    <?php endforeach; ?>
                </div>
                
                <div class="result-checker-form fade-in">
                    <h2><i class="fas fa-search me-2"></i> SEARCH YOUR RESULT</h2>
                    <form id="result_checker_form">
                        <div class="form-group">
                            <label for="portlet_code" class="form-label">Portlet Code</label>
                            <input type="text" class="form-control" id="portlet_code" name="portlet_code" placeholder="Enter your portlet code" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="intake" class="form-label">Intake</label>
                                    <select class="form-select" id="intake" name="intake" required>
                                        <option value="">Select Intake</option>
                                        <?php foreach ($intake_years as $year): ?>
                                            <option value="<?php echo esc_attr($year); ?>"><?php echo esc_html($year); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="year_term" class="form-label">Year/Term</label>
                                    <input type="text" class="form-control" id="year_term" name="year_term" placeholder="e.g., 2023/2024" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-check-result">
                                Check Result <i class="fas fa-search ms-1"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div id="result_container"></div>
            </div>
            
            <div class="result-checker-right flex-fill">
                <div class="school-info">
                    <h3>Contact Us</h3>
                    <div class="school-contact">
                        <?php if (!empty($school_address)): ?>
                            <p><i class="fas fa-map-marker-alt me-2"></i> <?php echo esc_html($school_address); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($school_phone)): ?>
                            <p><i class="fas fa-phone-alt me-2"></i> <?php echo esc_html($school_phone); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($school_email)): ?>
                            <p><i class="fas fa-envelope me-2"></i> <?php echo esc_html($school_email); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-4 text-center">
        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($school_name); ?>. All rights reserved.</p>
    </div>
</div>

<?php if (isset($_GET['sms_result_checker_preview'])): ?>
    <?php wp_footer(); ?>
<?php endif; ?>

</body>
</html>
