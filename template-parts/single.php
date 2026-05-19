<?php
/**
 * Professional Single Blog Post Template
 *
 * @package HelloElementorChild
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

while ( have_posts() ) :
	the_post();

	$category = get_the_category();
	$reading_time = max( 1, ceil( str_word_count( get_the_content() ) / 200 ) );
	$author_id = get_the_author_meta( 'ID' );
	?>

<main id="content" <?php post_class( 'site-main single-blog-main' ); ?>>

	<!-- Hero Section -->
	<header class="single-blog__hero">
		<div class="single-blog__hero-content">
			<?php if ( ! empty( $category ) ) : ?>
				<span class="single-blog__category">
					<a href="<?php echo esc_url( get_category_link( $category[0]->term_id ) ); ?>">
						<?php echo esc_html( $category[0]->name ); ?>
					</a>
				</span>
			<?php endif; ?>

			<?php the_title( '<h1 class="single-blog__title">', '</h1>' ); ?>

			<div class="single-blog__meta">
				<div class="single-blog__author">
					<?php echo get_avatar( $author_id, 48, '', '', array( 'class' => 'single-blog__avatar' ) ); ?>
					<div class="single-blog__author-info">
						<span class="single-blog__author-name">
							<?php the_author_posts_link(); ?>
						</span>
						<span class="single-blog__author-role">Author</span>
					</div>
				</div>
				<div class="single-blog__meta-divider"></div>
				<div class="single-blog__meta-details">
					<span class="single-blog__date">
						<i class="dashicons dashicons-calendar-alt"></i>
						<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					</span>
					<span class="single-blog__reading-time">
						<i class="dashicons dashicons-clock"></i>
						<?php
						/* translators: %d: reading time in minutes */
						echo esc_html( sprintf( _n( '%d min read', '%d min read', $reading_time, 'hello-elementor-child' ), $reading_time ) );
						?>
					</span>
				</div>
			</div>
		</div>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="single-blog__featured-image">
				<?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
			</div>
		<?php endif; ?>
	</header>

	<!-- Content Area -->
	<div class="single-blog__content-wrapper" style="margin-top: 30px;">
		<h1><?php echo get_the_title(); ?></h1>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="single-blog__featured-image">
				<?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
			</div>
		<?php endif; ?>
		<article class="single-blog__content">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</article>

		<!-- Tags -->
		<?php if ( has_tag() || has_category() ) : ?>
			<div class="single-blog__taxonomies">
				<?php if ( has_category() ) : ?>
					<div class="single-blog__taxonomy">
						<span class="single-blog__taxonomy-label">Categories:</span>
						<?php the_category( ', ' ); ?>
					</div>
				<?php endif; ?>
				<?php if ( has_tag() ) : ?>
					<div class="single-blog__taxonomy">
						<span class="single-blog__taxonomy-label">Tags:</span>
						<?php the_tags( '', ', ', '' ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<!-- Share Buttons -->
		<div class="single-blog__share">
			<span class="single-blog__share-label">Share this post:</span>
			<div class="single-blog__share-buttons">
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="single-blog__share-btn single-blog__share-btn--facebook">
					<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
				</a>
				<a href="https://twitter.com/intent/tweet?url=<?php echo esc_url( get_permalink() ); ?>&text=<?php echo esc_attr( get_the_title() ); ?>" target="_blank" rel="noopener noreferrer" class="single-blog__share-btn single-blog__share-btn--twitter">
					<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
				</a>
				<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="single-blog__share-btn single-blog__share-btn--linkedin">
					<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
				</a>
				<a href="mailto:?subject=<?php echo esc_attr( get_the_title() ); ?>&body=<?php echo esc_url( get_permalink() ); ?>" class="single-blog__share-btn single-blog__share-btn--email">
					<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
				</a>
			</div>
		</div>

		<!-- Author Bio -->
		<div class="single-blog__author-bio">
			<?php echo get_avatar( $author_id, 80, '', '', array( 'class' => 'single-blog__author-bio-avatar' ) ); ?>
			<div class="single-blog__author-bio-content">
				<h3 class="single-blog__author-bio-name">
					<?php the_author_meta( 'display_name' ); ?>
				</h3>
				<p class="single-blog__author-bio-text">
					<?php the_author_meta( 'description' ); ?>
				</p>
				<?php if ( count_user_posts( $author_id ) > 0 ) : ?>
					<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="single-blog__author-bio-link">
						View all posts by <?php the_author_meta( 'display_name' ); ?>
						<i class="dashicons dashicons-arrow-right-alt"></i>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<!-- Post Navigation -->
		<nav class="single-blog__navigation">
			<?php
			$prev_post = get_previous_post();
			$next_post = get_next_post();
			?>
			<?php if ( $prev_post ) : ?>
				<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="single-blog__nav-link single-blog__nav-link--prev">
					<span class="single-blog__nav-label">
						<i class="dashicons dashicons-arrow-left-alt"></i>
						Previous Post
					</span>
					<span class="single-blog__nav-title"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( $next_post ) : ?>
				<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="single-blog__nav-link single-blog__nav-link--next">
					<span class="single-blog__nav-label">
						Next Post
						<i class="dashicons dashicons-arrow-right-alt"></i>
					</span>
					<span class="single-blog__nav-title"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></span>
				</a>
			<?php endif; ?>
		</nav>
	</div>

	<?php comments_template(); ?>

</main>

<?php
endwhile;
