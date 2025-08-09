<?php
/**
 * School Settings
 *
 * @since      1.0.0
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['school_settings_nonce']) && wp_verify_nonce($_POST['school_settings_nonce'], 'save_school_settings')) {
    Student_Management_System_DB::update_setting('school_logo', sanitize_text_field($_POST['school_logo']));
    Student_Management_System_DB::update_setting('school_name', sanitize_text_field($_POST['school_name']));
    Student_Management_System_DB::update_setting('school_address', sanitize_textarea_field($_POST['school_address']));
    Student_Management_System_DB::update_setting('school_phone', sanitize_text_field($_POST['school_phone']));
    Student_Management_System_DB::update_setting('school_email', sanitize_email($_POST['school_email']));

    if (isset($_POST['slider_images']) && is_array($_POST['slider_images'])) {
        $slider_images = array_map('esc_url_raw', $_POST['slider_images']);
        Student_Management_System_DB::update_setting('slider_images', wp_json_encode($slider_images));
    }

    echo '<div class="notice notice-success is-dismissible"><p>Settings saved successfully.</p></div>';
}

// Get saved settings
$school_logo = Student_Management_System_DB::get_setting('school_logo', 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png');
$school_name = Student_Management_System_DB::get_setting('school_name', 'Apax Campus');
$school_address = Student_Management_System_DB::get_setting('school_address', '');
$school_phone = Student_Management_System_DB::get_setting('school_phone', '');
$school_email = Student_Management_System_DB::get_setting('school_email', '');

// Get slider images
$slider_images_json = Student_Management_System_DB::get_setting('slider_images', '[]');
$slider_images = json_decode($slider_images_json, true);
if (!is_array($slider_images)) {
    $slider_images = array();
}
if (empty($slider_images)) {
    $slider_images = array(
        'https://pixabay.com/get/g7458c6ff21163016d699fee3405140bfe75b22efb9e7fec347670b242d9195c50ca6dcb102018799e6c864edfe09e4784c2175851bae1a18616c7c1a1a4e984d_1280.jpg',
        'https://pixabay.com/get/g9fa5d95aa099a41fa38e68f8ef05c0c745f2ff4da905b0ed1544cb00ff43373493932f4dc769a3c1f4f65975186a202b548381e4cbcceff72df861f51912b392_1280.jpg',
        'https://pixabay.com/get/g2144c9e9080092d77910d312397839e4eadc32c7b627c5d873bf6e1bbf84b7cf8400313ac10997af768944d33968ae89b276b310dbfb1ca16eedca932a037112_1280.jpg',
        'https://pixabay.com/get/g0055f022dc9b8c678980ac2d490ef3dde8d9a550b2485e766052e350bc5251c8d9ca0ff19917ed117fff6e467b13e52cd17ddcc49dc39dc63d07a86989faa1e4_1280.jpg'
    );
}
?>

<div class="wrap">
    <div class="sms-admin-container">
        <div class="sms-admin-header d-flex justify-content-between align-items-center">
            <div>
                <h1>School Settings</h1>
                <p class="text-muted">Configure school information and appearance settings</p>
            </div>
            <div>
                <img src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 80px;">
            </div>
        </div>

        <div class="colorful-header">
            <h2>School Configuration</h2>
            <p>Set up your school details and customize the appearance</p>
        </div>

        <div id="settings_response_message"></div>

        <form id="school_settings_form" class="sms-form-container" method="post" action="">
            <?php wp_nonce_field('save_school_settings', 'school_settings_nonce'); ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="settings-section">
                        <h3><i class="fas fa-school me-2"></i> School Information</h3>

                        <div class="mb-3">
                            <label for="school_logo" class="form-label">School Logo</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="school_logo" name="school_logo" value="<?php echo esc_attr($school_logo); ?>">
                                <button class="btn btn-secondary" type="button" id="school_logo_upload">Upload</button>
                            </div>
                            <div class="mt-2">
                                <img id="school_logo_preview" src="<?php echo esc_url($school_logo); ?>" alt="School Logo" style="max-height: 100px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="school_name" class="form-label">School Name</label>
                            <input type="text" class="form-control" id="school_name" name="school_name" value="<?php echo esc_attr($school_name); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="school_address" class="form-label">School Address</label>
                            <textarea class="form-control" id="school_address" name="school_address" rows="2"><?php echo esc_textarea($school_address); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="school_phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="school_phone" name="school_phone" value="<?php echo esc_attr($school_phone); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="school_email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="school_email" name="school_email" value="<?php echo esc_attr($school_email); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="settings-section">
                        <h3><i class="fas fa-palette me-2"></i> Result Checker Appearance</h3>

                        <div class="mb-3">
                            <label class="form-label">Slider Images</label>
                            <div class="d-grid mb-2">
                                <button type="button" class="btn btn-outline-primary" id="add_slider_image">
                                    <i class="fas fa-plus me-1"></i> Add Slider Image
                                </button>
                            </div>

                            <div id="slider_images_container" class="slider-image-container">
                                <?php foreach ($slider_images as $image): ?>
                                    <div class="slider-image-item mb-2">
                                        <img src="<?php echo esc_url($image); ?>" width="150" class="me-2">
                                        <input type="hidden" name="slider_images[]" value="<?php echo esc_attr($image); ?>">
                                        <button type="button" class="btn btn-sm btn-danger remove-slider-image">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle me-1"></i> The color scheme for the result checker page is set to 80% Dark Blue and 20% Dark Yellow as requested.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>

        <div class="settings-section mt-4">
            <h3><i class="fas fa-eye me-2"></i> Preview</h3>

            <div class="mb-4">
                <h4>Result Checker Page</h4>
                <p>See how your result checker page will look with the current settings.</p>
                <a href="<?php echo get_site_url() . '?sms_result_checker_preview=1'; ?>" class="btn btn-outline-primary" target="_blank">
                    <i class="fas fa-external-link-alt me-1"></i> Preview Result Checker
                </a>
            </div>

            <div class="alert alert-warning">
                <p><strong>Note:</strong> To display the result checker on your site, add this shortcode to any page:</p>
                <code>[sms_result_checker]</code>
            </div>
        </div>
    </div>
</div>
