<?php
/**
 * StoryPress bootstrap.
 *
 * @package StoryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Theme version: the ONE place it lives is the "Version:" line in style.css.
 * Bump it after every change; every theme CSS/JS URL carries it as ?ver=,
 * so browsers download fresh files instead of using their cached copies.
 */
define( 'STORYPRESS_VERSION', (string) wp_get_theme( get_template() )->get( 'Version' ) );
define( 'STORYPRESS_DIR', get_template_directory() );
define( 'STORYPRESS_URI', get_template_directory_uri() );

/**
 * Cache-busting version for a theme asset.
 *
 * Returns the cache version plus the file's last-modified time, so a URL
 * changes when the theme version is bumped, when Clear cache is pressed in
 * Theme Settings, AND whenever the file itself is edited (handy during development, even if a bump is forgotten).
 *
 * @param string $relative_path Path inside the theme, e.g. 'assets/css/main.css'.
 * @return string
 */
function storypress_asset_version( $relative_path ) {
	$file = STORYPRESS_DIR . '/' . ltrim( $relative_path, '/' );
	$time = file_exists( $file ) ? filemtime( $file ) : false;
	return $time ? storypress_cache_version() . '.' . $time : storypress_cache_version();
}

/**
 * Theme version plus the "Clear cache" token from Theme Settings.
 *
 * Changes when the theme version is bumped or when an admin presses
 * Clear cache, so browsers re-download files and reset their cache.
 *
 * @return string
 */
function storypress_cache_version() {
	$token = absint( get_option( 'storypress_cache_token', 0 ) );
	return $token ? STORYPRESS_VERSION . '-' . $token : STORYPRESS_VERSION;
}

require STORYPRESS_DIR . '/inc/setup.php';
require STORYPRESS_DIR . '/inc/enqueue.php';
require STORYPRESS_DIR . '/inc/template-tags.php';
require STORYPRESS_DIR . '/inc/options/register.php';
require STORYPRESS_DIR . '/inc/options/helpers.php';
require STORYPRESS_DIR . '/inc/options/page.php';
require STORYPRESS_DIR . '/inc/features.php';
require STORYPRESS_DIR . '/inc/seo.php';
require STORYPRESS_DIR . '/inc/demo-content.php';

function storypress_home_feed_version_bump() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! in_array( get_post_type(), array( 'post', 'page' ), true ) ) {
		return;
	}
	update_option( 'storypress_home_feed_version', (int) get_option( 'storypress_home_feed_version', 1 ) + 1 );
}
add_action( 'save_post', 'storypress_home_feed_version_bump' );
