<?php
/**
 * Custom Archive Template with 3-Column Grid Layout
 *
 * @package HelloElementorChild
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main id="content" class="site-main posts-grid-main">

	<?php if ( apply_filters( 'hello_elementor_page_title', true ) ) : ?>
		<div class="page-header">
			<?php
			if ( is_home() ) {
				echo '<h1 class="entry-title">' . esc_html__( 'Blog', 'hello-elementor-child' ) . '</h1>';
			} else {
				the_archive_title( '<h1 class="entry-title">', '</h1>' );
			}
			the_archive_description( '<p class="archive-description">', '</p>' );
			?>
		</div>
	<?php endif; ?>

	<div class="posts-grid-container">
		<?php
		while ( have_posts() ) {
			the_post();
			$post_link = get_permalink();
			$category = get_the_category();
			$reading_time = max( 1, ceil( str_word_count( get_the_content() ) / 200 ) );
			?>
			<article class="post-card">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-card__image">
						<a href="<?php echo esc_url( $post_link ); ?>">
							<?php the_post_thumbnail( 'medium_large', array( 'alt' => get_the_title() ) ); ?>
						</a>
						<?php if ( ! empty( $category ) ) : ?>
							<span class="post-card__category">
								<?php echo esc_html( $category[0]->name ); ?>
							</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="post-card__content">
					<h2 class="post-card__title">
						<a href="<?php echo esc_url( $post_link ); ?>">
							<?php echo wp_kses_post( get_the_title() ); ?>
						</a>
					</h2>

					<div class="post-card__excerpt">
						<?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
					</div>

					<div class="post-card__meta">
						<span class="post-card__date">
							<i class="dashicons dashicons-calendar-alt"></i>
							<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
						</span>
						<span class="post-card__reading-time">
							<i class="dashicons dashicons-clock"></i>
							<?php
							/* translators: %d: reading time in minutes */
							echo esc_html( sprintf( _n( '%d min read', '%d min read', $reading_time, 'hello-elementor-child' ), $reading_time ) );
							?>
						</span>
					</div>
				</div>
			</article>
		<?php } ?>
	</div>

	<?php
	global $wp_query;
	if ( $wp_query->max_num_pages > 1 ) :
		?>
		<nav class="pagination posts-grid-pagination">
			<div class="nav-previous"><?php
				$prev_arrow = is_rtl() ? '&rarr;' : '&larr;';
				/* translators: %s: HTML entity for arrow character. */
				previous_posts_link( sprintf( esc_html__( '%s Previous', 'hello-elementor' ), sprintf( '<span class="meta-nav">%s</span>', $prev_arrow ) ) );
			?></div>
			<div class="nav-next"><?php
				$next_arrow = is_rtl() ? '&larr;' : '&rarr;';
				/* translators: %s: HTML entity for arrow character. */
				next_posts_link( sprintf( esc_html__( 'Next %s', 'hello-elementor' ), sprintf( '<span class="meta-nav">%s</span>', $next_arrow ) ) );
			?></div>
		</nav>
	<?php endif; ?>

</main>
