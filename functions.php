<?php
/**
 * Club Blank — functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // no direct access
}

/**
 * Theme setup
 */
function club_blank_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Главное меню', 'club-blank' ),
	) );
}
add_action( 'after_setup_theme', 'club_blank_setup' );

/**
 * Enqueue styles and scripts
 */
function club_blank_assets() {
	wp_enqueue_style( 'club-blank-style', get_stylesheet_uri(), array(), '1.0' );
	wp_enqueue_script( 'club-blank-menu', get_template_directory_uri() . '/js/menu.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'club_blank_assets' );

/**
 * Widget areas — повторяют блоки "Контактная информация" и "Ярлыки" с premtrans.ru
 */
function club_blank_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Боковая колонка', 'club-blank' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Блок контактной информации и другие виджеты сайдбара.', 'club-blank' ),
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Подвал — ярлыки', 'club-blank' ),
		'id'            => 'footer-tags',
		'description'   => __( 'Облако тегов и ссылки в подвале сайта.', 'club-blank' ),
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'club_blank_widgets_init' );

/**
 * Выводит название сайта с переносом строки по каждому слову —
 * "Ярославский Теннисный Клуб" → 3 строки в .site-title
 */
function club_blank_title_lines() {
	$name = esc_html( get_bloginfo( 'name' ) );
	return implode( '<br>', explode( ' ', $name ) );
}

/**
 * Fallback-меню: если в Admin → Внешний вид → Меню ничего не назначено
 * на расположение "Главное меню", выводится структура как на premtrans.ru:
 * Главная / Новости / Календарь / Цены / О нас (+подменю) / Медиа
 */
function club_blank_fallback_menu() {
	$home = esc_url( home_url( '/' ) );
	?>
	<ul id="primary-menu" class="primary-menu">
		<li><a href="<?php echo $home; ?>">Главная</a></li>
		<li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">Новости</a></li>
		<li><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>">Календарь</a></li>
		<li><a href="<?php echo esc_url( home_url( '/prices/' ) ); ?>">Цены</a></li>
		<li class="menu-item-has-children">
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">О нас</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( home_url( '/about/contacts/' ) ); ?>">Контакты</a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/management/' ) ); ?>">Руководство</a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/members/' ) ); ?>">Члены клуба</a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/docs/' ) ); ?>">Документы</a></li>
			</ul>
		</li>
		<li><a href="<?php echo esc_url( home_url( '/media/' ) ); ?>">Медиа</a></li>
	</ul>
	<?php
}
