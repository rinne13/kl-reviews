<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class KLRV_Templates {

	public static function maybe_use_plugin_templates( $template ) {
		if ( is_post_type_archive( 'krl_review' ) ) {
			$theme_template = locate_template( 'archive-krl_review.php' );
			if ( $theme_template ) return $theme_template;

			// Подключаем наши стили
			wp_enqueue_style( 'krl-reviews', KLRV_URL . 'assets/css/reviews.css', [], '1.0.0' );
			return KLRV_PATH . 'templates/archive-krl_review.php';
		}

		if ( is_singular( 'krl_review' ) ) {
			$theme_template = locate_template( 'single-krl_review.php' );
			if ( $theme_template ) return $theme_template;

			wp_enqueue_style( 'krl-reviews', KLRV_URL . 'assets/css/reviews.css', [], '1.0.0' );
			return KLRV_PATH . 'templates/single-krl_review.php';
		}

		return $template;
	}
}
