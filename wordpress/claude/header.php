<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="<?php echo get_stylesheet_directory_uri(); ?>/favicon.ico">
<style><?php readfile( __DIR__ . '/style.css' ); ?></style>
<?php wp_head(); ?>
</head>
<body>
<header>
<?php $t = is_singular() ? 'div' : 'h1'; ?>
<<?php echo $t; ?> class="t"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></<?php echo $t; ?>>
<p><a href="/michael-friis">About</a></p>
</header>
<main>
