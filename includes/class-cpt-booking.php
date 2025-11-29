<?php
if (!defined('ABSPATH')) exit;

class DBS_CPT_Booking
{

    public function __construct()
    {
        add_action('init', array($this, 'register_booking_cpt'));
    }

    public function register_booking_cpt()
    {

        $labels = array(
            'name'               => 'Bookings',
            'singular_name'      => 'Booking',
            'add_new'            => 'Add New Booking',
            'add_new_item'       => 'Add New Booking',
            'edit_item'          => 'Edit Booking',
            'new_item'           => 'New Booking',
            'view_item'          => 'View Booking',
            'search_items'       => 'Search Bookings',
            'not_found'          => 'No bookings found',
            'not_found_in_trash' => 'No bookings found in Trash',
            'all_items'          => 'All Bookings',
            'menu_name'          => 'Bookings',
        );

        $args = array(
            'labels'            => $labels,
            'public'            => false,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'supports'          => array('title', 'editor'),
            'capability_type'   => 'post',
            'hierarchical'      => false,
            'has_archive'       => false,
            'menu_position'     => 20,
        );

        register_post_type('booking', $args);
    }
}
