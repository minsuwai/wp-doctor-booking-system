<?php

/**
 * Plugin Name: Doctor Booking System
 * Description: Custom plugin for doctor bookings.
 */

if (! defined('ABSPATH')) exit;

// Debug test
error_log('DBS plugin loader executed');

// 1. LOAD ALL CLASS FILES
require_once __DIR__ . '/includes/class-cpt-doctor.php';
require_once __DIR__ . '/includes/class-cpt-booking.php';
require_once __DIR__ . '/includes/class-meta-doctor.php';
require_once __DIR__ . '/includes/class-booking-manager.php';
require_once __DIR__ . '/includes/class-rest-endpoints.php';
require_once __DIR__ . '/includes/class-hooks.php';
require_once __DIR__ . '/admin/class-admin-pages.php';
require_once __DIR__ . '/includes/class-roles.php';

// 2. INITIALIZE CLASSES
function dbs_init_plugin()
{

    // Debug
    error_log('DBS init action executed');

    new DBS_CPT_Doctor();
    new DBS_Roles();
    new DBS_CPT_Booking();
    new DBS_Meta_Doctor();
    // new DBS_Booking_Manager();
    // new DBS_REST_Endpoints();
    // new DBS_Hooks();
    // new DBS_Admin_Pages();
}
add_action('plugins_loaded', 'dbs_init_plugin');
