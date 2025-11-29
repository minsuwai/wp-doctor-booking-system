=== Doctor Booking System ===
Contributors: (yourname)
Donate link: 
Tags: booking, doctor, appointments, medical, rest-api, cpt
Requires at least: 5.9
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Doctor Booking System — Custom plugin for doctor bookings.

== Description ==

Doctor Booking System provides a lightweight, extensible appointment system built as a WordPress plugin. It registers two custom post types (Doctor and Booking), stores doctor meta, introduces simple role capabilities, and exposes REST endpoints for front-end booking workflows.

Key features:
- Custom Post Type: `doctor` — store doctors and their metadata (working hours, specialties, etc.)
- Custom Post Type: `booking` — store bookings and link them to doctors and users
- Doctor meta management — meta boxes and admin UI for doctor information
- Booking manager class for handling booking logic and validation
- REST endpoints for booking operations (mobile/app integration)
- Role and capability setup for staff/admins

This plugin is intended as a small, developer-friendly starting point — extend and adapt as needed.

== Installation ==

1. Upload the `doctor-booking-system` folder to the `/wp-content/plugins/` directory, or install via the WordPress admin plugin uploader.
2. Activate the plugin through the 'Plugins' screen in WordPress admin.
3. The plugin registers the `Doctor` and `Booking` post types on activation. Create doctors from the admin sidebar under `Doctors`.
4. (Optional) Configure any doctor meta within the doctor edit screen.
5. Use the REST endpoints or custom templates to create bookings from the front-end.

If you are a developer:

- See `README.md` in the plugin folder for developer notes, file structure, and code examples.

== Frequently Asked Questions ==

= How do I create a booking from the front-end? =
Use the REST endpoints provided by the plugin (see `class-rest-endpoints.php`). Example request path (replace site URL):

    POST /wp-json/dbs/v1/bookings

Include required fields in the POST body: doctor ID, date/time, and user information.

= Where are doctor fields stored? =
Doctor-specific fields are stored as post meta for the `doctor` custom post type. See `class-meta-doctor.php` for the meta keys and sanitization.

= How do I change capability requirements? =
Role and capability logic lives in `includes/class-roles.php`. Adjust capabilities and capabilities assignment there.

== Screenshots ==

1. Admin: Doctor list
2. Admin: Doctor edit screen with meta boxes
3. Admin: Booking entries
4. Example front-end booking form (developer example)

== Changelog ==

= 1.0.0 =
* Initial release: registers CPTs `doctor` and `booking`, doctor meta, roles, and basic REST endpoints.

== Upgrade Notice ==

= 1.0.0 =
Initial release.

== A brief note about support ==

This plugin is provided as-is. If you need paid support or custom development, consider contracting a developer to extend the plugin. For small contributions or improvements, open a merge request in your development workflow and add tests where appropriate.
