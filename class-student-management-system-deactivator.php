<?php
/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 */
class Student_Management_System_Deactivator {

    /**
     * Plugin deactivation functionality
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        // Don't delete tables on deactivation to preserve user data
        // We could add an option to delete data if needed
    }
}
