<?php

add_theme_support( 'post-thumbnails' );
add_theme_support( 'title-tag' );
add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ) );
add_theme_support( 'responsive-embeds' );

// Keep <head> small: the theme's CSS is inlined by header.php, so drop WordPress's block,
// classic-theme and global styles, and the generator/RSD/shortlink/REST/oEmbed links.
// Block styles can be enqueued up front or while posts render, so check both before head and footer print.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
function claude_dequeue_core_styles() {
	foreach ( wp_styles()->queue as $h ) {
		if ( preg_match( '/^(wp-block-|core-block-supports|classic-theme-styles|global-styles)/', $h ) ) {
			wp_dequeue_style( $h );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'claude_dequeue_core_styles', 100 );
add_action( 'wp_print_footer_scripts', 'claude_dequeue_core_styles', 1 );
foreach ( array( 'wp_generator', 'rsd_link', 'wp_shortlink_wp_head', 'rest_output_link_wp_head', 'wp_oembed_add_discovery_links' ) as $f ) {
	remove_action( 'wp_head', $f );
}
remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 4 );

// No emoji script or styles.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );
add_filter( 'tiny_mce_plugins', function ( $p ) { return array_diff( (array) $p, array( 'wpemoji' ) ); } );

// Open Graph and Twitter card tags (same values as the friism theme).
add_action( 'wp_head', function () {
	$desc = is_singular() ? wp_strip_all_tags( get_the_excerpt(), true ) : get_bloginfo( 'description' );
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">';
	}
	if ( ! is_singular() ) {
		return;
	}
	$title = esc_attr( get_the_title() );
	echo '<meta property="fb:admins" content="337600016"><meta property="fb:app_id" content="620660554979626">'
		. '<meta property="og:title" content="' . $title . '"><meta property="og:type" content="article">'
		. '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">'
		. '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">'
		. '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:site" content="@friism">'
		. '<meta name="twitter:creator" content="@friism"><meta name="twitter:title" content="' . $title . '">';
	if ( has_post_thumbnail() ) {
		$img = esc_url( get_the_post_thumbnail_url( null, 'large' ) );
		echo '<meta property="og:image" content="' . $img . '"><meta name="twitter:image" content="' . $img . '">';
	}
	echo "\n";
}, 5 );

// Categories (only when the blog uses more than one), tags and edit link under a post.
function claude_meta() {
	$out = array();
	if ( 'post' === get_post_type() ) {
		$cats = get_transient( 'claude_cat_count' );
		if ( false === $cats ) {
			$cats = count( get_categories( array( 'fields' => 'ids', 'number' => 2 ) ) );
			set_transient( 'claude_cat_count', $cats );
		}
		if ( $cats > 1 ) {
			$out[] = 'Posted in ' . get_the_category_list( ', ' );
		}
		if ( $tags = get_the_tag_list( '', ', ' ) ) {
			$out[] = 'Tagged ' . $tags;
		}
	}
	if ( $edit = get_edit_post_link() ) {
		$out[] = '<a href="' . esc_url( $edit ) . '">Edit</a>';
	}
	if ( $out ) {
		echo '<p class="m">' . implode( ' · ', $out ) . '</p>';
	}
}
add_action( 'save_post', function () { delete_transient( 'claude_cat_count' ); } );
add_action( 'edit_category', function () { delete_transient( 'claude_cat_count' ); } );

function claude_comment( $comment, $args, $depth ) { ?>
<article id="comment-<?php comment_ID(); ?>" <?php comment_class(); ?>>
<p class="m"><?php echo get_avatar( $comment, $args['avatar_size'] ); ?> <?php comment_author_link(); ?> · <a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>"><time datetime="<?php comment_time( 'c' ); ?>"><?php echo get_comment_date(); ?></time></a><?php edit_comment_link( 'Edit', ' · ' ); ?></p>
<?php comment_text(); ?>
<?php if ( '0' == $comment->comment_approved ) : ?><p class="m">Your comment is awaiting moderation.</p><?php endif; ?>
<?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'before' => '<p class="m">', 'after' => '</p>' ) ) ); ?>
<?php }

function claude_comment_end() {
	echo '</article>';
}

// Load the reply script so "Reply" moves the form under the comment instead of reloading the page.
add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );
