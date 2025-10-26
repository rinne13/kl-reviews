<?php
/**
 * Plugin Name: Koiranloma Reviews
 * Description: Простые отзывы: админ добавляет вручную (имя = Заголовок, текст = Контент). На фронте — шорткод для последних отзывов и архив /palautteet для всех.
 * Version: 1.0.0
 * Author: Varja & Sora
 * Text Domain: koiranloma-reviews
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'KLRV_PATH', plugin_dir_path( __FILE__ ) );
define( 'KLRV_URL',  plugin_dir_url( __FILE__ ) );

add_action( 'plugins_loaded', function () {
	// загрузка переводов (если появятся .mo)
	load_plugin_textdomain( 'koiranloma-reviews', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );

// Подключаем классы
require_once KLRV_PATH . 'includes/class-krl-reviews-cpt.php';
require_once KLRV_PATH . 'includes/class-krl-shortcodes.php';
require_once KLRV_PATH . 'includes/class-krl-templates.php';

// Регистрируем CPT на init
add_action( 'init', [ 'KLRV_Reviews_CPT', 'register' ] );

// Регистрируем шорткоды
add_action( 'init', [ 'KLRV_Shortcodes', 'register' ] );

// Шаблоны архива/одиночной записи из плагина (если в теме нет своих)
add_filter( 'template_include', [ 'KLRV_Templates', 'maybe_use_plugin_templates' ] );

// Стили (лениво — только когда нужно)
add_action( 'wp_enqueue_scripts', function () {
	// По умолчанию не грузим, подключим при выводе шорткода/шаблона.
}, 1 );
