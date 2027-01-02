<?php
/**
 * Inline SVG icons (stroke style, 24px grid). Several paths adapted from Lucide (ISC licence).
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

function fuh_icon_paths() {
	return array(
		'message'        => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
		'send'           => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
		'pause'          => '<rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/>',
		'play'           => '<polygon points="6 3 20 12 6 21 6 3"/>',
		'phone'          => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'           => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'globe'          => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20M2 12h20"/>',
		'map-pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'clock'          => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'calendar-check' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18m-12 6 2 2 4-4"/>',
		'shield-check'   => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'hospital'       => '<path d="M12 6v4m2 4h-4m4 4h-4m4-10h-4m8 4h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2h2m12 13V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v18"/>',
		'bed'            => '<path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9"/>',
		'award'          => '<circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/>',
		'check'          => '<path d="M20 6 9 17l-5-5"/>',
		'check-circle'   => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
		'arrow-right'    => '<path d="M5 12h14m-7-7 7 7-7 7"/>',
		'chevron-right'  => '<path d="m9 18 6-6-6-6"/>',
		'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
		'menu'           => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close'          => '<path d="M18 6 6 18M6 6l12 12"/>',
		'user'           => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'alert'          => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4m0 4h.01"/>',
		// Medical services.
		'venus'          => '<circle cx="12" cy="9" r="6"/><path d="M12 15v7m-3-3h6"/>',
		'baby'           => '<path d="M9 12h.01M15 12h.01M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/>',
		'scalpel'        => '<path d="M20.5 3.5c.8 3-1.4 6.6-5.3 9.3L11.6 9.2z"/><path d="M11.6 9.2 3.3 17.5a2 2 0 0 0 2.8 2.8l7.9-7.9"/>',
		'kidney'         => '<path d="M8.5 3.5C5.4 3.5 3.5 6.6 3.5 10s1.8 6.5 4.6 6.5c2 0 2.9-1.7 2.2-3.4-.5-1.3-.3-2.5.7-3.1V6.6c0-1.8-1-3.1-2.5-3.1Zm7 0c3.1 0 5 3.1 5 6.5s-1.8 6.5-4.6 6.5c-2 0-2.9-1.7-2.2-3.4.5-1.3.3-2.5-.7-3.1V6.6c0-1.8 1-3.1 2.5-3.1Z"/><path d="M11 10v11m2-11v11"/>',
		'bone'           => '<path d="M17 10c.7-.7 1.69 0 2.5 0a2.5 2.5 0 1 0 0-5 .5.5 0 0 1-.5-.5 2.5 2.5 0 1 0-5 0c0 .81.7 1.8 0 2.5l-7 7c-.7.7-1.69 0-2.5 0a2.5 2.5 0 0 0 0 5c.28 0 .5.22.5.5a2.5 2.5 0 1 0 5 0c0-.81-.7-1.8 0-2.5Z"/>',
		'ear'            => '<path d="M6 8.5a6.5 6.5 0 1 1 13 0c0 6-6 6-6 10a3.5 3.5 0 1 1-7 0"/><path d="M15 8.5a2.5 2.5 0 0 0-5 0v1a2 2 0 1 1 0 4"/>',
		'heart-pulse'    => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/>',
		'heart'          => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
		'clipboard'      => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2m1 10 2 2 4-4"/>',
		'stethoscope'    => '<path d="M11 2v2M5 2v2M5 3H4a2 2 0 0 0-2 2v4a6 6 0 0 0 12 0V5a2 2 0 0 0-2-2h-1M8 15a6 6 0 0 0 12 0v-3"/><circle cx="20" cy="10" r="2"/>',
		'microscope'     => '<path d="M6 18h8M3 22h18m-7 0a7 7 0 1 0 0-14h-1m-4 6h2m-2-2a2 2 0 0 1-2-2V6h6v4a2 2 0 0 1-2 2Zm3-6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3"/>',
		'droplet'        => '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>',
		'pill'           => '<path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Zm-2-12 7 7"/>',
		// Social.
		'whatsapp'       => '<path d="M3 21l1.65-4.6A9 9 0 1 1 7.6 19.4Z"/><path d="M9 8.6c0 3.5 2.9 6.4 6.4 6.4l1.1-1.6-2.1-1-1 .8a5 5 0 0 1-2.6-2.6l.8-1-1-2.1Z"/>',
		'facebook'       => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'google_business' => '<path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 12h-9"/>',
		'instagram'      => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'youtube'        => '<path d="M2.5 17a24 24 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.6 49.6 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24 24 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.6 49.6 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
		'tiktok'         => '<path d="M15.5 3c.3 2.4 1.9 4 4.5 4.2v3.4c-1.7 0-3.2-.5-4.5-1.4V15a6 6 0 1 1-6-6v3.4a2.6 2.6 0 1 0 2.6 2.6V3z"/>',
		'linkedin'       => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/>',
	);
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name  Icon key.
 * @param int    $size  Pixel size.
 * @param string $class Extra class.
 */
function fuh_icon( $name, $size = 24, $class = '' ) {
	$paths = fuh_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'heart';
	}
	return sprintf(
		'<svg class="icon icon-%1$s %2$s" width="%3$d" height="%3$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $name ),
		esc_attr( $class ),
		(int) $size,
		$paths[ $name ] // Static markup defined above.
	);
}

/** Icons offered for services and trust indicators in the admin. */
function fuh_icon_choices() {
	return array(
		'venus'          => 'Women’s health',
		'baby'           => 'Child / baby',
		'scalpel'        => 'Surgery',
		'kidney'         => 'Urology / kidney',
		'bone'           => 'Orthopaedics',
		'ear'            => 'ENT',
		'heart-pulse'    => 'Emergency',
		'heart'          => 'Maternity / care',
		'clipboard'      => 'Check-up',
		'stethoscope'    => 'General medicine',
		'microscope'     => 'Laboratory',
		'droplet'        => 'Blood bank',
		'pill'           => 'Pharmacy',
		'hospital'       => 'Hospital',
		'bed'            => 'Beds',
		'award'          => 'Award',
		'shield-check'   => 'Licensed / safe',
		'calendar-check' => 'Appointment',
		'clock'          => 'Clock',
	);
}

/** Official logo mark (mother and baby). Shown beside the name text when no Customizer logo is set. */
function fuh_logo_mark( $size = 56 ) {
	$h = (int) $size;
	$w = (int) round( $size * 219 / 240 );
	return '<img class="logo-mark" src="' . esc_url( fuh_asset( 'images/logo-mark.webp' ) ) . '" width="' . $w . '" height="' . $h . '" alt="" decoding="async">';
}
