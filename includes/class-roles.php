<?php
if (! defined('ABSPATH')) exit;

class DBS_Roles
{

    public function __construct()
    {
        add_action('admin_init', array($this, 'add_caps'));
    }

    public function add_caps()
    {
        $roles = array('administrator');

        $caps = array(
            'read_doctor',
            'read_private_doctors',

            'edit_doctor',
            'edit_doctors',
            'edit_others_doctors',
            'edit_private_doctors',
            'edit_published_doctors',

            'publish_doctors',

            'delete_doctor',
            'delete_doctors',
            'delete_others_doctors',
            'delete_private_doctors',
            'delete_published_doctors',
        );

        foreach ($roles as $role_name) {
            $role = get_role($role_name);
            if (! $role) continue;

            foreach ($caps as $cap) {
                $role->add_cap($cap);
            }
        }
    }
}
