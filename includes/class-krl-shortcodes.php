<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class KLRV_Shortcodes {

	public static function register() {
		add_shortcode( 'krl_reviews', [ __CLASS__, 'render_reviews' ] );
	}

	public static function render_reviews( $atts = [] ) {
		$atts = shortcode_atts( [
			'count'     => 5,
			'link_text' => __( 'Kaikki palautteet →', 'koiranloma-reviews' ),
			'title'     => '', // необязательно, можно задать заголовок секции
		], $atts, 'krl_reviews' );

		// Подключаем стили именно здесь, когда шорткод реально используется
		wp_enqueue_style( 'krl-reviews', KLRV_URL . 'assets/css/reviews.css', [], '1.0.0' );

		$q = new WP_Query( [
			'post_type'      => 'krl_review',
			'posts_per_page' => intval( $atts['count'] ),
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		] );

		$archive_url = get_post_type_archive_link( 'krl_review' );

		ob_start();
		?>
		<section class="krl-reviews">
			<div class="krl-reviews__head">
				<?php if ( ! empty( $atts['title'] ) ) : ?>
					<h2 class="krl-reviews__title"><?php echo esc_html( $atts['title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( $archive_url ) : ?>
					<a class="krl-reviews__all" href="<?php echo esc_url( $archive_url ); ?>">
						<?php echo esc_html( $atts['link_text'] ); ?>
					</a>
				<?php endif; ?>
			</div>

			<div class="krl-reviews__list">
				<?php if ( $q->have_posts() ) : ?>
					<?php while ( $q->have_posts() ) : $q->the_post(); ?>
						<article class="krl-review">
							<header class="krl-review__header">
								<h3 class="krl-review__name"><?php echo esc_html( get_the_title() ); ?></h3>
							</header>
							<div class="krl-review__content">
								<?php
								// Админ пишет текст — можно показать как the_content с базовой очисткой.
								$content = apply_filters( 'the_content', get_the_content() );
								echo wp_kses_post( $content );
								?>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<div class="krl-reviews__empty"><?php _e( 'Ei vielä arvioita.', 'koiranloma-reviews' ); ?></div>
				<?php endif; ?>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}
}
