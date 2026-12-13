<?php
/** Theme setup and registrations. @package StoryPress */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function storypress_setup() {
	load_theme_textdomain( 'storypress', STORYPRESS_DIR . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 280, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-background', array( 'default-color' => 'fbfaf8' ) );
	register_nav_menus( array(
		'primary'            => esc_html__( 'Primary Menu', 'storypress' ),
		'footer'             => esc_html__( 'Footer Menu', 'storypress' ),
		'footer-legal'       => esc_html__( 'Footer legal menu', 'storypress' ),
	) );
	add_image_size( 'storypress-featured', 1440, 810, true );
	add_image_size( 'storypress-card', 760, 500, true );
	add_image_size( 'storypress-triv-card', 1100, 800, true );
	add_image_size( 'storypress-triv-portrait', 1100, 1350, true );
	add_image_size( 'storypress-triv-square', 1100, 1100, true );
	add_image_size( 'storypress-triv-thumb', 320, 240, true );
}
add_action( 'after_setup_theme', 'storypress_setup' );

function storypress_content_width() { $GLOBALS['content_width'] = apply_filters( 'storypress_content_width', 760 ); }
add_action( 'after_setup_theme', 'storypress_content_width', 0 );

function storypress_widgets_init() {
	$areas = array(
		'sidebar-1' => esc_html__( 'Sidebar', 'storypress' ),
		'footer-1'  => esc_html__( 'Footer Column One', 'storypress' ),
		'footer-2'  => esc_html__( 'Footer Column Two', 'storypress' ),
		'footer-3'  => esc_html__( 'Footer Column Three', 'storypress' ),
	);
	foreach ( $areas as $id => $name ) {
		register_sidebar( array( 'name' => $name, 'id' => $id, 'description' => esc_html__( 'Add widgets here.', 'storypress' ), 'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="widget-title">', 'after_title' => '</h2>' ) );
	}
}
add_action( 'widgets_init', 'storypress_widgets_init' );

function storypress_register_term_meta() {
	register_term_meta( 'category', 'storypress_category_image', array(
		'type'       => 'string',
		'single'     => true,
		'show_in_rest' => false,
		'sanitize_callback' => null,
	) );
}
add_action( 'init', 'storypress_register_term_meta' );

function storypress_category_image_picker( $value ) { ?>
	<div class="storypress-logo-picker" data-logo-block>
		<div class="storypress-logo-preview" data-logo-preview><?php if ( $value ) { if ( is_numeric( $value ) ) { echo wp_get_attachment_image( (int) $value, 'thumbnail' ); } else { echo '<img src="' . esc_url( $value ) . '" alt="">'; } } ?></div>
		<input type="hidden" name="storypress_category_image" value="<?php echo esc_attr( $value ); ?>" data-logo-input>
		<button type="button" class="button" data-select-logo><?php esc_html_e( 'Choose image', 'storypress' ); ?></button>
		<button type="button" class="button-link-delete" data-remove-logo <?php echo $value ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'storypress' ); ?></button>
	</div>
	<?php
}

function storypress_category_image_add_field( $taxonomy ) { ?>
	<div class="form-field term-storypress-image-wrap">
		<label for="storypress-category-image"><?php esc_html_e( 'Category image', 'storypress' ); ?></label>
		<?php storypress_category_image_picker( '' ); ?>
		<?php wp_nonce_field( 'storypress_category_image', 'storypress_category_image_nonce' ); ?>
		<p class="description"><?php esc_html_e( 'Shown on the category destination card on the homepage.', 'storypress' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'storypress_category_image_add_field' );

function storypress_category_image_edit_field( $term ) { ?>
	<tr class="form-field term-storypress-image-wrap">
		<th scope="row"><label for="storypress-category-image"><?php esc_html_e( 'Category image', 'storypress' ); ?></label></th>
		<td>
			<?php storypress_category_image_picker( get_term_meta( $term->term_id, 'storypress_category_image', true ) ); ?>
			<?php wp_nonce_field( 'storypress_category_image', 'storypress_category_image_nonce' ); ?>
			<p class="description"><?php esc_html_e( 'Shown on the category destination card on the homepage.', 'storypress' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'storypress_category_image_edit_field' );

function storypress_category_image_save( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( ! isset( $_POST['storypress_category_image'], $_POST['storypress_category_image_nonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['storypress_category_image_nonce'] ) ), 'storypress_category_image' ) ) {
		return;
	}
	$value = sanitize_text_field( wp_unslash( $_POST['storypress_category_image'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( is_numeric( $value ) ) {
		$value = absint( $value );
		if ( 0 < $value && ! wp_attachment_is_image( $value ) ) {
			$value = '';
		}
	} else {
		$value = esc_url_raw( $value );
	}
	update_term_meta( $term_id, 'storypress_category_image', $value );
}
add_action( 'created_category', 'storypress_category_image_save' );
add_action( 'edited_category', 'storypress_category_image_save' );

function storypress_admin_term_assets( $hook ) {
	if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) ) { return; }
	$screen = get_current_screen();
	if ( ! $screen || 'category' !== $screen->taxonomy ) { return; }
	wp_enqueue_media();
	wp_enqueue_style( 'storypress-options', STORYPRESS_URI . '/assets/css/admin-options.css', array(), storypress_asset_version( 'assets/css/admin-options.css' ) );
	wp_enqueue_script( 'storypress-options', STORYPRESS_URI . '/assets/js/admin-options.js', array( 'media-editor' ), storypress_asset_version( 'assets/js/admin-options.js' ), true );
}
add_action( 'admin_enqueue_scripts', 'storypress_admin_term_assets' );

/**
 * Author pages list 9 articles per page.
 */
function storypress_author_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_author() ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'storypress_author_posts_per_page' );

/**
 * Keep the static front page and posts page out of search results.
 *
 * WordPress searches every public post type by default, so the "Home" page
 * that renders the front page shows up as a duplicate listing whenever a
 * search term matches it. Those pages are navigation, not content, so drop
 * them from searches while keeping other pages (About, Contact, ...) findable.
 */
function storypress_exclude_front_page_from_search( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}
	$exclude = array_filter( array( absint( get_option( 'page_on_front' ) ), absint( get_option( 'page_for_posts' ) ) ) );
	if ( ! $exclude ) {
		return;
	}
	$already = (array) $query->get( 'post__not_in' );
	$query->set( 'post__not_in', array_values( array_unique( array_merge( $already, $exclude ) ) ) );
}
add_action( 'pre_get_posts', 'storypress_exclude_front_page_from_search' );

/**
 * Keep public author archives reachable.
 *
 * Some security plugins (for example Secure Login Guard) redirect every
 * author archive to the homepage from a template_redirect callback. That
 * hides the very bylines this theme links to, so unhook that single
 * callback before it runs. The guard keeps the theme working with or
 * without the plugin, and priority 0 ensures we run before the plugin's
 * priority 1 redirect.
 */
function storypress_allow_author_archives() {
	if ( class_exists( 'SLG_Authentication' ) && method_exists( 'SLG_Authentication', 'instance' ) ) {
		remove_action(
			'template_redirect',
			array( SLG_Authentication::instance(), 'block_author_enumeration' ),
			1
		);
	}
}
add_action( 'template_redirect', 'storypress_allow_author_archives', 0 );

/**
 * One-time browser cache reset for the author-page fix.
 *
 * The old author redirect was a 301, which browsers cache permanently.
 * Visiting any page with ?storypress-clear-cache=1 sends Clear-Site-Data
 * so the browser drops that cached redirect and re-fetches author pages.
 */
function storypress_maybe_clear_browser_cache() {
	if ( isset( $_GET['storypress-clear-cache'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		header( 'Clear-Site-Data: "cache"' );
	}
}
add_action( 'template_redirect', 'storypress_maybe_clear_browser_cache', 0 );

/**
 * Automatic browser cache reset when the theme version changes.
 *
 * Pages may be served from a page cache (LiteSpeed, Cloudflare), so this
 * runs in the browser: a tiny inline script compares the theme version in
 * the page with the one this browser last saw (localStorage). If they differ,
 * or the browser has never seen one, it calls an admin-ajax endpoint (never
 * page-cached) that answers with Clear-Site-Data: "cache". The browser then
 * drops its cached files and redirects (such as old 301s) once per version.
 */
function storypress_clear_cache_endpoint() {
	nocache_headers();
	header( 'Clear-Site-Data: "cache"' );
	status_header( 204 );
	exit;
}
add_action( 'wp_ajax_storypress_clear_cache', 'storypress_clear_cache_endpoint' );
add_action( 'wp_ajax_nopriv_storypress_clear_cache', 'storypress_clear_cache_endpoint' );

function storypress_version_check_script() {
	$version = wp_json_encode( storypress_cache_version() );
	$url     = wp_json_encode( admin_url( 'admin-ajax.php?action=storypress_clear_cache' ) );
	echo '<script>(function(){try{var k="storypress-version",v=' . $version . ';if(localStorage.getItem(k)===v){return;}fetch(' . $url . ',{cache:"no-store",credentials:"same-origin"}).then(function(r){if(r.ok){localStorage.setItem(k,v);}});}catch(e){}})();</script>' . "\n";
}
add_action( 'wp_footer', 'storypress_version_check_script', 99 );

/**
 * "Clear cache" button in Theme Settings > Performance.
 *
 * Purges the server page cache (LiteSpeed Cache, if active) and the object
 * cache, and changes the cache token so every visitor's browser clears its
 * cached files and redirects once on the next visit. The admin's own browser
 * is cleared straight away via Clear-Site-Data on this response.
 */
function storypress_purge_cache() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to clear the cache.', 'storypress' ), 403 );
	}
	check_admin_referer( 'storypress_purge_cache' );

	update_option( 'storypress_cache_token', time(), false );
	do_action( 'litespeed_purge_all' );
	wp_cache_flush();

	if ( is_ssl() ) {
		header( 'Clear-Site-Data: "cache"' );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=storypress-settings&storypress-cache-cleared=1#performance' ) );
	exit;
}
add_action( 'admin_post_storypress_purge_cache', 'storypress_purge_cache' );
