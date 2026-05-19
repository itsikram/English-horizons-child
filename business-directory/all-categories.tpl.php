<?php
/**
 * All Categories Template
 * English Horizons - Hierarchical business directory categories
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render category icon / image markup.
 *
 * @param WP_Term $term Category term.
 * @param string  $wrapper_class Modifier class for the icon wrapper.
 */
if ( ! function_exists( 'eh_all_categories_render_icon' ) ) :
function eh_all_categories_render_icon( $term, $wrapper_class = 'eh-category-icon-wrapper' ) {
	$category_image = get_term_meta( $term->term_id, 'wpbdp_category_image', true );
	$category_icon  = get_term_meta( $term->term_id, 'wpbdp_category_icon', true );
	?>
	<div class="<?php echo esc_attr( $wrapper_class ); ?>">
		<?php if ( $category_icon ) : ?>
			<span class="eh-category-icon" aria-hidden="true"><?php echo esc_html( $category_icon ); ?></span>
		<?php elseif ( $category_image ) : ?>
			<img src="<?php echo esc_url( $category_image ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" class="eh-category-image" loading="lazy">
		<?php else : ?>
			<svg class="eh-category-default-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M3 3h7v7H3z"></path>
				<path d="M14 3h7v7h-7z"></path>
				<path d="M14 14h7v7h-7z"></path>
				<path d="M3 14h7v7H3z"></path>
			</svg>
		<?php endif; ?>
	</div>
	<?php
}
endif;

if ( ! function_exists( 'eh_all_categories_render_count' ) ) :
/**
 * Print listing count label for a term.
 *
 * @param int $count Listing count.
 */
function eh_all_categories_render_count( $count ) {
	printf(
		/* translators: %d: number of listings */
		esc_html( _n( '%d website', '%d websites', (int) $count, 'hello-elementor-child' ) ),
		(int) $count
	);
}
endif;

if ( ! function_exists( 'eh_all_categories_sort_terms' ) ) :
/**
 * Sort terms: non-empty first (by name), empty categories last (by name).
 *
 * @param WP_Term[] $terms Category terms.
 * @return WP_Term[]
 */
function eh_all_categories_sort_terms( $terms ) {
	if ( ! is_array( $terms ) || empty( $terms ) ) {
		return $terms;
	}

	usort(
		$terms,
		function ( $a, $b ) {
			$a_empty = (int) $a->count === 0;
			$b_empty = (int) $b->count === 0;

			if ( $a_empty !== $b_empty ) {
				return $a_empty ? 1 : -1;
			}

			return strcasecmp( $a->name, $b->name );
		}
	);

	return $terms;
}
endif;

if ( ! function_exists( 'eh_all_categories_sort_parent_groups' ) ) :
/**
 * Sort parent sections: groups with listings first, fully empty groups last.
 *
 * @param WP_Term[] $parents Parent terms.
 * @return WP_Term[]
 */
function eh_all_categories_sort_parent_groups( $parents ) {
	if ( ! is_array( $parents ) || empty( $parents ) ) {
		return $parents;
	}

	$group_has_listings = array();

	foreach ( $parents as $parent ) {
		$has_listings = (int) $parent->count > 0;

		if ( ! $has_listings ) {
			$children = get_terms(
				array(
					'taxonomy'   => 'wpbdp_category',
					'parent'     => $parent->term_id,
					'hide_empty' => false,
					'fields'     => 'ids',
				)
			);

			if ( $children && ! is_wp_error( $children ) ) {
				foreach ( $children as $child_id ) {
					$child = get_term( (int) $child_id, 'wpbdp_category' );
					if ( $child && ! is_wp_error( $child ) && (int) $child->count > 0 ) {
						$has_listings = true;
						break;
					}
				}
			}
		}

		$group_has_listings[ $parent->term_id ] = $has_listings;
	}

	usort(
		$parents,
		function ( $a, $b ) use ( $group_has_listings ) {
			$a_empty = empty( $group_has_listings[ $a->term_id ] );
			$b_empty = empty( $group_has_listings[ $b->term_id ] );

			if ( $a_empty !== $b_empty ) {
				return $a_empty ? 1 : -1;
			}

			return strcasecmp( $a->name, $b->name );
		}
	);

	return $parents;
}
endif;

$parent_categories = get_terms(
	array(
		'taxonomy'   => 'wpbdp_category',
		'parent'     => 0,
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

if ( $parent_categories && ! is_wp_error( $parent_categories ) ) {
	$parent_categories = eh_all_categories_sort_parent_groups( $parent_categories );
}

$total_parents = ( $parent_categories && ! is_wp_error( $parent_categories ) ) ? count( $parent_categories ) : 0;
$total_children = 0;

if ( $total_parents ) {
	foreach ( $parent_categories as $parent_term ) {
		$child_terms = get_terms(
			array(
				'taxonomy'   => 'wpbdp_category',
				'parent'     => $parent_term->term_id,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
		if ( $child_terms && ! is_wp_error( $child_terms ) ) {
			$total_children += count( $child_terms );
		}
	}
}
?>

<div id="wpbdp-all-categories" class="wpbdp-all-categories-page businessdirectory wpbdp-page eh-categories-directory">

	<header class="eh-categories-header">
		<p class="eh-categories-eyebrow"><?php esc_html_e( 'Directory', 'hello-elementor-child' ); ?></p>
		<h1 class="eh-categories-title"><?php esc_html_e( 'Browse by Category', 'hello-elementor-child' ); ?></h1>
		<p class="eh-categories-subtitle"><?php esc_html_e( 'Explore main topics and their subcategories to find the right websites faster.', 'hello-elementor-child' ); ?></p>

		<?php if ( $total_parents ) : ?>
			<ul class="eh-categories-stats" aria-label="<?php esc_attr_e( 'Category overview', 'hello-elementor-child' ); ?>">
				<li>
					<span class="eh-categories-stats__value"><?php echo esc_html( (string) $total_parents ); ?></span>
					<span class="eh-categories-stats__label"><?php esc_html_e( 'Main categories', 'hello-elementor-child' ); ?></span>
				</li>
				<li>
					<span class="eh-categories-stats__value"><?php echo esc_html( (string) $total_children ); ?></span>
					<span class="eh-categories-stats__label"><?php esc_html_e( 'Subcategories', 'hello-elementor-child' ); ?></span>
				</li>
			</ul>
		<?php endif; ?>
	</header>

	<?php if ( $parent_categories && ! is_wp_error( $parent_categories ) ) : ?>

		<div class="eh-categories-directory__list">
			<?php
			foreach ( $parent_categories as $parent ) :
				$parent_link   = get_term_link( $parent );
				$parent_count  = (int) $parent->count;
				$child_categories = get_terms(
					array(
						'taxonomy'   => 'wpbdp_category',
						'parent'     => $parent->term_id,
						'hide_empty' => false,
						'orderby'    => 'name',
						'order'      => 'ASC',
					)
				);

				if ( $child_categories && ! is_wp_error( $child_categories ) ) {
					$child_categories = eh_all_categories_sort_terms( $child_categories );
				}

				$has_children  = $child_categories && ! is_wp_error( $child_categories ) && count( $child_categories ) > 0;
				$section_id    = 'eh-category-section-' . (int) $parent->term_id;
				?>
				<section class="eh-category-group" aria-labelledby="<?php echo esc_attr( $section_id ); ?>">
					<div class="eh-category-group__parent">
						<a href="<?php echo esc_url( $parent_link ); ?>" class="eh-category-group__parent-link">
							<?php eh_all_categories_render_icon( $parent, 'eh-category-icon-wrapper eh-category-icon-wrapper--parent' ); ?>

							<div class="eh-category-group__parent-body">
								<div class="eh-category-group__parent-top">
									<h2 id="<?php echo esc_attr( $section_id ); ?>" class="eh-category-group__parent-title">
										<?php echo esc_html( $parent->name ); ?>
									</h2>
									<?php if ( $has_children ) : ?>
										<span class="eh-category-group__badge">
											<?php
											printf(
												/* translators: %d: number of subcategories */
												esc_html( _n( '%d subcategory', '%d subcategories', count( $child_categories ), 'hello-elementor-child' ) ),
												count( $child_categories )
											);
											?>
										</span>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $parent->description ) ) : ?>
									<p class="eh-category-group__parent-desc"><?php echo esc_html( wp_trim_words( $parent->description, 22 ) ); ?></p>
								<?php endif; ?>

								<div class="eh-category-group__parent-meta">
									<span class="eh-category-count"><?php eh_all_categories_render_count( $parent_count ); ?></span>
									<span class="eh-category-group__view-all">
										<?php esc_html_e( 'View category', 'hello-elementor-child' ); ?>
										<span class="eh-category-arrow" aria-hidden="true">→</span>
									</span>
								</div>
							</div>
						</a>
					</div>

					<?php if ( $has_children ) : ?>
						<div class="eh-category-group__children">
							<p class="eh-category-group__children-label"><?php esc_html_e( 'Subcategories', 'hello-elementor-child' ); ?></p>
							<ul class="eh-category-group__children-grid">
								<?php foreach ( $child_categories as $child ) :
									$child_link  = get_term_link( $child );
									$child_count = (int) $child->count;
									?>
									<li class="eh-category-card eh-category-card--child">
										<a href="<?php echo esc_url( $child_link ); ?>" class="eh-category-card-link eh-category-card-link--child">
											<?php eh_all_categories_render_icon( $child, 'eh-category-icon-wrapper eh-category-icon-wrapper--child' ); ?>

											<div class="eh-category-content">
												<h3 class="eh-category-name"><?php echo esc_html( $child->name ); ?></h3>

												<?php if ( ! empty( $child->description ) ) : ?>
													<p class="eh-category-description"><?php echo esc_html( wp_trim_words( $child->description, 12 ) ); ?></p>
												<?php endif; ?>

												<div class="eh-category-meta">
													<span class="eh-category-count"><?php eh_all_categories_render_count( $child_count ); ?></span>
													<span class="eh-category-arrow" aria-hidden="true">→</span>
												</div>
											</div>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php else : ?>
						<p class="eh-category-group__empty-note">
							<?php esc_html_e( 'No subcategories yet — browse listings in this category using the link above.', 'hello-elementor-child' ); ?>
						</p>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>

	<?php else : ?>
		<div class="eh-no-categories">
			<p><?php esc_html_e( 'No categories found.', 'hello-elementor-child' ); ?></p>
		</div>
	<?php endif; ?>

</div>
