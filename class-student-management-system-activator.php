<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 */
class Student_Management_System_Activator {

    /**
     * Create database tables and initial setup
     *
     * @since    1.0.0
     */
    public static function activate() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        // Students table
        $table_name = $wpdb->prefix . 'sms_students';
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            portlet_code varchar(20) NOT NULL,
            full_name varchar(100) NOT NULL,
            passport varchar(255) DEFAULT '',
            program varchar(100) NOT NULL,
            intake varchar(50) NOT NULL,
            department varchar(100) NOT NULL,
            phone_number varchar(20) NOT NULL,
            sex varchar(10) NOT NULL,
            address text NOT NULL,
            nationality varchar(50) NOT NULL,
            city varchar(50) NOT NULL,
            state_of_origin varchar(50) NOT NULL,
            place_of_birth varchar(50) NOT NULL,
            date_of_birth date NOT NULL,
            occupation varchar(100) NOT NULL,
            marital_status varchar(20) NOT NULL,
            sponsor_type varchar(50) NOT NULL,
            email varchar(100) NOT NULL,
            whatsapp_contact varchar(20) NOT NULL,
            nrc_passport varchar(50) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY portlet_code (portlet_code)
        ) $charset_collate;";
        
        // Courses table
        $table_courses = $wpdb->prefix . 'sms_courses';
        $sql .= "CREATE TABLE $table_courses (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            course_code varchar(20) NOT NULL,
            course_title varchar(100) NOT NULL,
            credit_unit int(2) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY course_code (course_code)
        ) $charset_collate;";
        
        // Student Courses table
        $table_student_courses = $wpdb->prefix . 'sms_student_courses';
        $sql .= "CREATE TABLE $table_student_courses (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id mediumint(9) NOT NULL,
            course_id mediumint(9) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            KEY student_id (student_id),
            KEY course_id (course_id)
        ) $charset_collate;";
        
        // Results table
        $table_results = $wpdb->prefix . 'sms_results';
        $sql .= "CREATE TABLE $table_results (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id mediumint(9) NOT NULL,
            course_id mediumint(9) NOT NULL,
            score int(3) NOT NULL,
            grade varchar(5) NOT NULL,
            intake varchar(50) NOT NULL,
            year_term varchar(20) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY student_id (student_id),
            KEY course_id (course_id)
        ) $charset_collate;";
        
        // Settings table
        $table_settings = $wpdb->prefix . 'sms_settings';
        $sql .= "CREATE TABLE $table_settings (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            setting_name varchar(50) NOT NULL,
            setting_value text NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY setting_name (setting_name)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Initial settings
        $default_settings = array(
            array('setting_name' => 'school_logo', 'setting_value' => 'https://apaxcampus.com/wp-content/uploads/2024/03/guideon-robert-300x300.png'),
            array('setting_name' => 'school_name', 'setting_value' => 'Apax Campus'),
            array('setting_name' => 'school_address', 'setting_value' => '123 Education Street'),
            array('setting_name' => 'school_phone', 'setting_value' => '+1234567890'),
            array('setting_name' => 'school_email', 'setting_value' => 'info@apaxcampus.com'),
            array('setting_name' => 'slider_images', 'setting_value' => json_encode([
                'https://pixabay.com/get/g7458c6ff21163016d699fee3405140bfe75b22efb9e7fec347670b242d9195c50ca6dcb102018799e6c864edfe09e4784c2175851bae1a18616c7c1a1a4e984d_1280.jpg',
                'https://pixabay.com/get/g9fa5d95aa099a41fa38e68f8ef05c0c745f2ff4da905b0ed1544cb00ff43373493932f4dc769a3c1f4f65975186a202b548381e4cbcceff72df861f51912b392_1280.jpg',
                'https://pixabay.com/get/g2144c9e9080092d77910d312397839e4eadc32c7b627c5d873bf6e1bbf84b7cf8400313ac10997af768944d33968ae89b276b310dbfb1ca16eedca932a037112_1280.jpg',
                'https://pixabay.com/get/g0055f022dc9b8c678980ac2d490ef3dde8d9a550b2485e766052e350bc5251c8d9ca0ff19917ed117fff6e467b13e52cd17ddcc49dc39dc63d07a86989faa1e4_1280.jpg'
            ])),
            array('setting_name' => 'background_images', 'setting_value' => json_encode([
                'https://pixabay.com/get/g2ebb873549a7cdd16c1ab4dbda4298e6ad4469e16c7a19979151cc1bf53f7eaf3998fd8c6f06ef468e16a73a82fe2897668fe3c870b6ea6e11d6adba1525b738_1280.jpg',
                'https://pixabay.com/get/gb8efec03dd33d365a6e483a8d6281ed90cee90ad31c55e1036d3538064c14bc3d65970e30893cb2b01443074452cef6c5fc0f4d09b632290e7c58b2ab1762323_1280.jpg',
                'https://pixabay.com/get/g248e6cd7f99e909b44da2e209bfec41a7913e53a970837b62460b6a597255e0fda799dbe52f49c0b37c8977349e19585e12f8dfec095b62fab82e450deecb2c1_1280.jpg'
            ])),
            array('setting_name' => 'graduation_images', 'setting_value' => json_encode([
                'https://pixabay.com/get/g186a49044e5139ef2c4830570d821b459bdef482cbc07e21af490d4027af79313cf760f58fb6eaa0a00147f4eadeb0a0f63cd19834e48a1ee459e4924420fe49_1280.jpg',
                'https://pixabay.com/get/gc7b9fca61f99e40fdec64a14a2a497967dae2530460d8ab3e25de55157ee278913e63bda5c856ccf91e835a2dcff595f043f85ef9170c04d87ee94de72501e72_1280.jpg'
            ]))
        );
        
        foreach ($default_settings as $setting) {
            $wpdb->insert(
                $table_settings,
                array(
                    'setting_name' => $setting['setting_name'],
                    'setting_value' => $setting['setting_value']
                )
            );
        }
    }
}
