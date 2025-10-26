<?php
/**
 * Архив всех отзывов (/palautteet)
 * Если теме не хватает обёрток, можно адаптировать под свой theme wrapper.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<main id="primary" class="site-main krl-archive">
	<header class="page-header" style="margin:2rem 0 1rem;">
		<h1 class="page-title"><?php esc_html_e( 'Kaikki palautteet', 'koiranloma-reviews' ); ?></h1>
	</header>

	<div class="krl-reviews__list">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class('krl-review'); ?>>
					<h2 class="krl-review__name"><?php echo esc_html( get_the_title() ); ?></h2>
					<div class="krl-review__content">
						<?php
						$content = apply_filters('the_content', get_the_content());
						echo wp_kses_post( $content );
						?>
					</div>
				</article>
			<?php endwhile; ?>

			<nav class="navigation posts-navigation" role="navigation" style="margin-top:1.5rem;">
				<div class="nav-links">
					<div class="nav-previous"><?php next_posts_link( __( 'Vanhemmat', 'koiranloma-reviews' ) ); ?></div>
					<div class="nav-next"><?php previous_posts_link( __( 'Uudemmat', 'koiranloma-reviews' ) ); ?></div>
				</div>
			</nav>

		<?php else : ?>
			<div class="krl-reviews__empty"><?php esc_html_e( 'Ei vielä arvioita.', 'koiranloma-reviews' ); ?></div>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
