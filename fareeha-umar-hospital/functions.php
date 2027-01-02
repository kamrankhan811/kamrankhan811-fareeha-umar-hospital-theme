<?php
/**
 * FUH theme bootstrap.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

define( 'FUH_VERSION', '1.5.4' );
define( 'FUH_DIR', get_template_directory() );
define( 'FUH_URI', get_template_directory_uri() );

require FUH_DIR . '/inc/helpers.php';
require FUH_DIR . '/inc/icons.php';
require FUH_DIR . '/inc/theme-setup.php';
require FUH_DIR . '/inc/post-types.php';
require FUH_DIR . '/inc/enqueue.php';
require FUH_DIR . '/inc/customizer.php';
require FUH_DIR . '/inc/appointments.php';
require FUH_DIR . '/inc/contact-form.php';
require FUH_DIR . '/inc/seo.php';
require FUH_DIR . '/inc/security.php';
require FUH_DIR . '/inc/starter-content.php';
