<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class('krl-review'); ?> style="margin:2rem 0;">
			<h1 class="krl-review__name"><?php echo esc_html( get_the_title() ); ?></h1>
			<div class="krl-review__content">
				<?php
				$content = apply_filters('the_content', get_the_content());
				echo wp_kses_post( $content );
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
