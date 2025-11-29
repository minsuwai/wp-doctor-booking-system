<?php
if (! defined('ABSPATH')) exit;

class DBS_Meta_Doctor
{

    public function __construct()
    {
        // Quick debug so we can confirm the class is instantiated
        error_log('DBS_Meta_Doctor::__construct fired');

        // Register meta boxes (we'll implement the callback soon)
        add_action('add_meta_boxes', array($this, 'register_meta_boxes'));

        // Save post hook (we'll implement save logic later)
        add_action('save_post_doctor', array($this, 'save_doctor_meta'), 10, 2);

        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_styles'));

        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }

    public function enqueue_admin_styles($hook)
    {
        // Only enqueue on post.php or post-new.php for our CPT
        if (in_array($hook, array('post.php', 'post-new.php'))) {
            global $post;
            if ($post && $post->post_type === 'doctor') {
                wp_enqueue_style(
                    'dbs-admin-meta-box',
                    plugin_dir_url(__FILE__) . '../admin/css/admin-meta-box.css',
                    array(),
                    '1.0'
                );
            }
        }
    }

    public function enqueue_admin_scripts($hook)
    {
        global $post;
        if ($post && $post->post_type === 'doctor') {
            wp_enqueue_script(
                'dbs-admin-meta-box-js',
                plugin_dir_url(__FILE__) . '../admin/js/admin-meta-box.js',
                array('jquery'),
                '1.0',
                true
            );
        }
    }



    /**
     * Register meta boxes (callback will render the box)
     */
    public function register_meta_boxes()
    {
        add_meta_box(
            'dbs_doctor_profile',
            'Doctor Profile',
            array($this, 'render_doctor_profile_meta_box'),
            'doctor',
            'normal',
            'high'
        );
    }

    /**
     * Render callback (placeholder for now)
     */
    public function render_doctor_profile_meta_box($post)
    {
        // Use nonce for security
        wp_nonce_field('dbs_save_doctor_meta', 'dbs_doctor_meta_nonce');

        // Retrieve existing values if they exist
        $specialization   = get_post_meta($post->ID, '_dbs_specialization', true);
        $experience       = get_post_meta($post->ID, '_dbs_experience', true);
        $consultation_fee = get_post_meta($post->ID, '_dbs_consultation_fee', true);
        $phone   = get_post_meta($post->ID, '_dbs_phone', true);
        $email   = get_post_meta($post->ID, '_dbs_email', true);
        $clinic  = get_post_meta($post->ID, '_dbs_clinic', true);

        // Retrieve existing values
        $available_days = get_post_meta($post->ID, '_dbs_available_days', true);
        $time_start     = get_post_meta($post->ID, '_dbs_time_start', true);
        $time_end       = get_post_meta($post->ID, '_dbs_time_end', true);

        // Make sure $available_days is an array
        $available_days = is_array($available_days) ? $available_days : array();

        $days_of_week = array(
            'mon' => 'Monday',
            'tue' => 'Tuesday',
            'wed' => 'Wednesday',
            'thu' => 'Thursday',
            'fri' => 'Friday',
            'sat' => 'Saturday',
            'sun' => 'Sunday',
        );

        $bio = get_post_meta($post->ID, '_dbs_bio', true);
?>
        <div class="dbs-meta-box">

            <!-- Tabs navigation -->
            <ul class="dbs-tabs-nav">
                <li class="active" data-tab="tab-basic">Basic Info</li>
                <li data-tab="tab-contact">Contact Info</li>
                <li data-tab="tab-availability">Availability</li>
                <li data-tab="tab-bio">Short Bio</li>
            </ul>

            <!-- Tabs content -->
            <div class="dbs-tabs-content">

                <div id="tab-basic" class="dbs-tab active">
                    <div class="dbs-columns">
                        <div class="dbs-column">
                            <p>
                                <label for="dbs_specialization">Specialization:</label>
                                <input type="text" name="dbs_specialization" id="dbs_specialization" value="<?php echo esc_attr($specialization); ?>">
                            </p>
                        </div>
                        <div class="dbs-column">
                            <p>
                                <label for="dbs_experience">Years of Experience:</label>
                                <input type="number" name="dbs_experience" id="dbs_experience" value="<?php echo esc_attr($experience); ?>" min="0" max="100">
                            </p>
                            <p>
                                <label for="dbs_consultation_fee">Consultation Fee:</label>
                                <input type="number" name="dbs_consultation_fee" id="dbs_consultation_fee" value="<?php echo esc_attr($consultation_fee); ?>" min="0" step="0.01">
                            </p>
                        </div>
                    </div>
                </div>

                <div id="tab-contact" class="dbs-tab">
                    <div class="dbs-columns">
                        <div class="dbs-column">
                            <p>
                                <label for="dbs_phone">Phone:</label>
                                <input type="text" name="dbs_phone" id="dbs_phone" value="<?php echo esc_attr($phone); ?>">
                            </p>
                            <p>
                                <label for="dbs_email">Email:</label>
                                <input type="email" name="dbs_email" id="dbs_email" value="<?php echo esc_attr($email); ?>">
                            </p>
                        </div>
                        <div class="dbs-column">
                            <p>
                                <label for="dbs_clinic">Clinic / Location:</label>
                                <input type="text" name="dbs_clinic" id="dbs_clinic" value="<?php echo esc_attr($clinic); ?>">
                            </p>
                        </div>
                    </div>
                </div>

                <div id="tab-availability" class="dbs-tab">
                    <div class="dbs-columns">
                        <div class="dbs-column">
                            <p><strong>Available Days:</strong></p>
                            <?php foreach ($days_of_week as $key => $label) : ?>
                                <label>
                                    <input type="checkbox" name="dbs_available_days[]" value="<?php echo esc_attr($key); ?>" <?php checked(in_array($key, $available_days)); ?>>
                                    <?php echo esc_html($label); ?>
                                </label><br>
                            <?php endforeach; ?>
                        </div>
                        <div class="dbs-column">
                            <p>
                                <label for="dbs_time_start">Start Time:</label>
                                <input type="time" name="dbs_time_start" id="dbs_time_start" value="<?php echo esc_attr($time_start); ?>">
                            </p>

                            <p>
                                <label for="dbs_time_end">End Time:</label>
                                <input type="time" name="dbs_time_end" id="dbs_time_end" value="<?php echo esc_attr($time_end); ?>">
                            </p>
                        </div>
                    </div>
                </div>

                <div id="tab-bio" class="dbs-tab">
                    <?php
                    wp_editor(
                        $bio,
                        'dbs_bio', // ID and name
                        array(
                            'textarea_name' => 'dbs_bio',
                            'media_buttons' => false,
                            'textarea_rows' => 8,
                            'teeny'         => true,
                        )
                    );
                    ?>
                </div>


            </div> <!-- end tabs content -->

        </div> <!-- end dbs-meta-box -->

<?php
    }


    /**
     * Save meta callback (placeholder for now)
     */
    public function save_doctor_meta($post_id, $post)
    {
        // Check nonce
        if (! isset($_POST['dbs_doctor_meta_nonce']) || ! wp_verify_nonce($_POST['dbs_doctor_meta_nonce'], 'dbs_save_doctor_meta')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        // Check permissions
        if (! current_user_can('edit_post', $post_id)) return;

        // Sanitize and save each field
        if (isset($_POST['dbs_specialization'])) {
            update_post_meta($post_id, '_dbs_specialization', sanitize_text_field($_POST['dbs_specialization']));
        }

        if (isset($_POST['dbs_experience'])) {
            update_post_meta($post_id, '_dbs_experience', intval($_POST['dbs_experience']));
        }

        if (isset($_POST['dbs_consultation_fee'])) {
            update_post_meta($post_id, '_dbs_consultation_fee', floatval($_POST['dbs_consultation_fee']));
        }

        if (isset($_POST['dbs_phone'])) {
            update_post_meta($post_id, '_dbs_phone', sanitize_text_field($_POST['dbs_phone']));
        }

        if (isset($_POST['dbs_email'])) {
            update_post_meta($post_id, '_dbs_email', sanitize_email($_POST['dbs_email']));
        }

        if (isset($_POST['dbs_clinic'])) {
            update_post_meta($post_id, '_dbs_clinic', sanitize_text_field($_POST['dbs_clinic']));
        }

        // Available days (array)
        if (isset($_POST['dbs_available_days']) && is_array($_POST['dbs_available_days'])) {
            $days_sanitized = array_map('sanitize_text_field', $_POST['dbs_available_days']);
            update_post_meta($post_id, '_dbs_available_days', $days_sanitized);
        } else {
            delete_post_meta($post_id, '_dbs_available_days');
        }

        // Start time
        if (isset($_POST['dbs_time_start'])) {
            update_post_meta($post_id, '_dbs_time_start', sanitize_text_field($_POST['dbs_time_start']));
        }

        // End time
        if (isset($_POST['dbs_time_end'])) {
            update_post_meta($post_id, '_dbs_time_end', sanitize_text_field($_POST['dbs_time_end']));
        }

        if (isset($_POST['dbs_bio'])) {
            update_post_meta($post_id, '_dbs_bio', sanitize_textarea_field($_POST['dbs_bio']));
        }


        error_log("DBS_Meta_Doctor::save_doctor_meta fired for post_id: {$post_id}");
    }
}
