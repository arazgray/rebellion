<?php
get_header();
$wide = is_page_template( 'page-wide.php' ) || is_attachment();
?>
<div class="shell layout<?php echo $wide ? ' layout-wide' : ''; ?>">
	<main id="main" class="posts" tabindex="-1">
		<?php if ( is_archive() ) : ?>
			<header class="listing-header">
				<?php the_archive_title( '<h1>', '</h1>' ); ?>
				<?php the_archive_description(); ?>
			</header>
		<?php elseif ( is_search() ) : ?>
			<h1>
				<?php
				/* translators: %s: The visitor's search term. */
				printf( esc_html__( 'Search results for: %s', 'rebellion' ), '<bdi>' . esc_html( get_search_query( false ) ) . '</bdi>' );
				?>
			</h1>
		<?php elseif ( is_home() && ! is_front_page() ) : ?>
			<h1><?php single_post_title(); ?></h1>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'item' ); ?>>
					<?php $title = get_the_title() ?: __( 'Untitled', 'rebellion' ); ?>
					<?php if ( is_singular() ) : ?>
						<h1 class="entry-title" dir="auto"><?php echo esc_html( $title ); ?></h1>
					<?php else : ?>
						<h2 class="entry-title" dir="auto"><a href="<?php the_permalink(); ?>"><?php echo esc_html( $title ); ?></a></h2>
					<?php endif; ?>
					<div class="entry-content<?php echo is_home() || is_singular( 'post' ) ? ' drop-cap' : ''; ?>" dir="auto">
						<?php
						if ( is_attachment() && wp_attachment_is_image() ) {
							echo wp_get_attachment_image( get_the_ID(), 'large' );
						}
						if ( is_search() ) {
							the_excerpt();
						} else {
							the_content( esc_html__( 'Read full article', 'rebellion' ) );
							wp_link_pages();
						}
						?>
					</div>
					<?php if ( 'post' === get_post_type() && ! is_search() ) : ?>
						<div class="entry-meta">
							<span><?php the_author_posts_link(); ?></span><br>
							<a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></a>
							<?php $location = get_post_meta( get_the_ID(), 'Location', true ); ?>
							<?php if ( is_string( $location ) && '' !== $location ) : ?>
								<span dir="auto">· <?php echo esc_html( $location ); ?></span>
							<?php endif; ?>
							<?php if ( is_singular() ) : ?>
								<div><?php the_category( ', ' ); ?><?php the_tags( ' · ' ); ?></div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( has_post_thumbnail() && ! post_password_required() && ! is_search() ) : ?>
						<figure class="featured">
							<?php if ( is_singular() ) : ?>
								<?php the_post_thumbnail( 'large' ); ?>
							<?php else : ?>
								<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $title ); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
							<?php endif; ?>
							<?php if ( get_the_post_thumbnail_caption() ) : ?>
								<figcaption dir="auto"><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endif; ?>
					<?php edit_post_link(); ?>
				</article>
				<?php if ( is_singular() ) : ?>
					<?php if ( is_attachment() ) : ?>
						<nav class="image-nav" aria-label="<?php esc_attr_e( 'Image navigation', 'rebellion' ); ?>">
							<?php previous_image_link( false, esc_html__( 'Previous image', 'rebellion' ) ); ?>
							<?php next_image_link( false, esc_html__( 'Next image', 'rebellion' ) ); ?>
						</nav>
					<?php endif; ?>
					<?php if ( comments_open() || get_comments_number() ) : ?>
						<?php comments_template(); ?>
					<?php endif; ?>
				<?php endif; ?>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php if ( ! is_search() ) : ?>
				<h1><?php is_404() ? esc_html_e( 'Page not found', 'rebellion' ) : esc_html_e( 'Nothing here yet', 'rebellion' ); ?></h1>
			<?php endif; ?>
			<p><?php esc_html_e( 'Try searching for something else.', 'rebellion' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</main>
	<?php if ( ! $wide ) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
