<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
<div class="container site-header-inner">
<div class="site-branding">
<img class="site-logo" src="<?php echo esc_url( get_template_directory_uri() . '/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
<div class="site-title-block">
<?php if ( is_front_page() ) : ?>
<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo club_blank_title_lines(); ?></a></h1>
<?php else : ?>
<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo club_blank_title_lines(); ?></a></p>
<?php endif; ?>
<?php $description = get_bloginfo( 'description', 'display' ); ?>
<?php if ( $description ) : ?>
<p class="site-description"><?php echo $description; ?></p>
<?php endif; ?>
</div>
</div>
<div class="site-header-spacer"></div>
<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Главное меню', 'club-blank' ); ?>">
<?php
wp_nav_menu( array(
'theme_location' => 'primary',
'menu_id'        => 'primary-menu',
'container'      => false,
'items_wrap'     => '<ul id="%1$s" class="primary-menu">%3$s</ul>',
'fallback_cb'    => 'club_blank_fallback_menu',
                ) );
?>
</nav>
</div>
</header>
