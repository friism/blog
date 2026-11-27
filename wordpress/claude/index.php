<?php
// One template for everything: post lists, single posts, pages, search results and 404s.
get_header();

if ( is_search() ) {
	echo '<h1>Search results for “' . esc_html( get_search_query() ) . '”</h1>';
}

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		echo '<article id="post-' . get_the_ID() . '">';
		if ( is_singular() ) {
			the_title( '<h1>', '</h1>' );
		} else {
			the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
		}
		if ( 'post' === get_post_type() ) {
			echo '<p class="m"><time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time></p>';
		}
		if ( is_search() ) {
			the_excerpt();
		} else {
			the_content( 'Continue reading &rarr;' );
		}
		wp_link_pages();
		claude_meta();
		echo '</article>';
		if ( is_single() && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	}
	if ( ! is_singular() ) {
		$nav = array_filter( array( get_next_posts_link( 'Older posts' ), get_previous_posts_link( 'Newer posts' ) ) );
		if ( $nav ) {
			echo '<p class="nav">' . implode( ' · ', $nav ) . '</p>';
		}
	}
} else {
	echo is_404() ? '<h1>That page can’t be found</h1>' : '<p>Nothing found.</p>';
	get_search_form();
}

get_footer();
