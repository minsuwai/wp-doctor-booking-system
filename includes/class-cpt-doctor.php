<?php
if (! defined('ABSPATH')) exit;

class DBS_CPT_Doctor
{

    public function __construct()
    {
        add_action('init', array($this, 'register_doctor_cpt'));
    }

    public function register_doctor_cpt()
    {
        error_log('DBS_CPT_Doctor::register_doctor_cpt fired');


        $labels = array(
            'name'               => 'Doctors',
            'singular_name'      => 'Doctor',
            'add_new'            => 'Add New Doctor',
            'add_new_item'       => 'Add New Doctor',
            'edit_item'          => 'Edit Doctor',
            'new_item'           => 'New Doctor',
            'view_item'          => 'View Doctor',
            'search_items'       => 'Search Doctors',
            'not_found'          => 'No doctors found',
            'not_found_in_trash' => 'No doctors found in Trash',
            'all_items'          => 'All Doctors',
            'menu_name'          => 'Doctors',
        );

        $capabilities = array(
            'read'                   => 'read_doctor',
            'read_post'              => 'read_doctor',
            'read_private_posts'     => 'read_private_doctors',

            'edit_post'              => 'edit_doctor',
            'edit_posts'             => 'edit_doctors',
            'edit_others_posts'      => 'edit_others_doctors',
            'edit_private_posts'     => 'edit_private_doctors',
            'edit_published_posts'   => 'edit_published_doctors',

            'publish_posts'          => 'publish_doctors',

            'delete_post'            => 'delete_doctor',
            'delete_posts'           => 'delete_doctors',
            'delete_others_posts'    => 'delete_others_doctors',
            'delete_private_posts'   => 'delete_private_doctors',
            'delete_published_posts' => 'delete_published_doctors',
        );

        $args = array(
            'labels'            => $labels,
            'public'            => true,
            'show_in_menu'      => true,
            'supports'          => array('title', 'editor', 'thumbnail'),
            'capability_type'   => array('doctor', 'doctors'),
            'map_meta_cap'      => true,
            'capabilities'      => $capabilities,
            'hierarchical'      => false,
            'has_archive'       => true,
        );

        register_post_type('doctor', $args);
    }
}
