<?php
/**
 * Dynamic author profile page. Reached via /author/{username}/ — no page
 * needs to be created; the bio and details come straight from the user's
 * profile in the admin panel (Users → Profile).
 *
 * Layout: a full-width profile header (avatar, name, bio, topics,
 * links) followed by the author's articles in the regular blog feed.
 *
 * @package StoryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$storypress_author = get_queried_object();
if ( ! ( $storypress_author instanceof WP_User ) ) {
	get_template_part( 'template-parts/content/content', 'none' );
	get_footer();
	return;
}

$storypress_author_id = (int) $storypress_author->ID;
$storypress_profile   = storypress_get_author_profile( $storypress_author_id );
$storypress_name      = $storypress_profile['name'];
?>
<section class="author-hero" aria-labelledby="author-hero-title">
	<div class="container">
		<div class="author-hero__card">
			<div class="author-hero__media">
				<?php echo get_avatar( $storypress_author_id, 200, '', $storypress_name, array( 'class' => 'author-hero__avatar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="author-hero__body">
				<p class="eyebrow"><?php esc_html_e( 'Author', 'storypress' ); ?></p>
				<h1 id="author-hero-title" class="author-hero__name"><?php echo esc_html( $storypress_name ); ?></h1>

				<?php if ( $storypress_profile['bio'] ) : ?>
					<div class="author-hero__bio"><?php echo wp_kses_post( wpautop( esc_html( $storypress_profile['bio'] ) ) ); ?></div>
				<?php else : ?>
					<p class="author-hero__bio author-hero__bio--empty"><?php echo esc_html( sprintf( __( '%s writes for this site.', 'storypress' ), $storypress_name ) ); ?></p>
				<?php endif; ?>

				<?php if ( $storypress_profile['topics'] ) : ?>
					<div class="author-hero__topics">
						<span class="author-hero__label"><?php esc_html_e( 'Writes about', 'storypress' ); ?></span>
						<ul>
							<?php foreach ( $storypress_profile['topics'] as $storypress_topic ) : ?>
								<li><a href="<?php echo esc_url( get_term_link( $storypress_topic ) ); ?>"><?php echo esc_html( $storypress_topic->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( $storypress_profile['website'] || $storypress_profile['social'] ) : ?>
					<div class="author-hero__links">
						<?php if ( $storypress_profile['website'] ) : ?>
							<a class="button author-hero__website" href="<?php echo esc_url( $storypress_profile['website'] ); ?>" target="_blank" rel="noopener noreferrer me"><?php esc_html_e( 'Visit website', 'storypress' ); ?><span aria-hidden="true">&nearr;</span></a>
						<?php endif; ?>
						<?php foreach ( $storypress_profile['social'] as $storypress_social ) : ?>
							<a class="author-hero__social" href="<?php echo esc_url( $storypress_social['url'] ); ?>" target="_blank" rel="noopener noreferrer me" aria-label="<?php echo esc_attr( $storypress_social['label'] ); ?>">
								<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="<?php echo esc_attr( $storypress_social['icon'] ); ?>"/></svg>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>

<div class="container archive-layout author-archive <?php echo esc_attr( storypress_blog_wrapper_classes() ); ?>">
	<section class="post-feed" aria-labelledby="author-feed-title">
		<header class="archive-header author-archive__header">
			<p class="eyebrow"><?php esc_html_e( 'Latest writing', 'storypress' ); ?></p>
			<h2 id="author-feed-title"><?php echo esc_html( sprintf( __( 'Articles by %s', 'storypress' ), $storypress_name ) ); ?></h2>
			<?php if ( have_posts() ) : ?>
				<p class="archive-description"><?php echo esc_html( sprintf( _n( '%1$s article, newest first.', '%1$s articles, newest first.', $storypress_profile['post_count'], 'storypress' ), number_format_i18n( $storypress_profile['post_count'] ) ) ); ?></p>
			<?php endif; ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
			<?php endwhile; ?>
		<?php else : ?>
			<div class="author-archive__empty">
				<p><?php echo esc_html( sprintf( __( '%s hasn’t published any articles yet.', 'storypress' ), $storypress_name ) ); ?></p>
				<a class="button" href="<?php echo esc_url( storypress_posts_page_url() ); ?>"><?php esc_html_e( 'Browse all articles', 'storypress' ); ?></a>
			</div>
		<?php endif; ?>
	</section>
	<?php get_sidebar(); ?>
	<?php storypress_archive_pagination(); ?>
</div>
<?php
get_footer();
